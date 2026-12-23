<?php

namespace App\Http\Controllers\Others;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Main\Traceability;
use App\Models\Main\CoffeeDelivery;
use App\Models\Main\CoffeeBatch;
use App\Models\Main\MovementPermit;
use App\Models\Main\UserDealershipService;
use App\Models\Settings\ParchmentType;
use App\Models\Settings\MillingType;
use App\Models\Others\TraceabilityStage;
use App\Models\Others\County;
use App\Models\Others\CoffeeTradingMethod;
use App\Models\Others\CoffeeProcessingType;
use App\Models\Others\CoffeeProcessingSubType;
use App\Models\Others\CoffeeHarvestSeason;
use App\Models\Others\CoffeeMillingClass;
use Log;

class ProcessTraceabilitySController extends Controller
{

    /**
     * aggregationItem
     */
    public function aggregationItem(Request $request, string $id)
    {
        $fields = $request->validate([
            'harvest_season_id' => 'required|integer',
        ]);

        $item = Traceability::with('batch')->find($id);
        // return $item;
        $mBatch = $item->batch;
        if($mBatch){
            CoffeeBatch::where('id', $mBatch->id)->update([
                'harvest_season_id' => $fields['harvest_season_id'],
                'status_id' => 2,
            ]);
        }
        $item->stage_id=$item->stage_id+1;//Milling
        $item->status_id=$item->status_id+1;
        $item->save();

        $response = [
            'status' => 'success',
            'message' => 'Aggregation details updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }


    /**
     * processingItem
     */
    public function processingItem(Request $request, string $id)
    {
        $fields = $request->validate([
            'processing_method_id' => 'required|integer',
            'processing_type_id' => 'required|integer',
            'parchment_1' => 'nullable|required_unless:processing_type_id,2|integer',
            'parchment_2' => 'nullable|required_unless:processing_type_id,2|integer',
            'parchment_3' => 'nullable|required_unless:processing_type_id,2|integer',
            'parchment_light' => 'nullable|required_unless:processing_type_id,2|integer',
            'naturals' => 'nullable|required_if:processing_type_id,2|integer',
            'mbuni' => 'nullable|required_unless:processing_type_id,2|integer',
            'estate_cured' => 'nullable|required_unless:processing_type_id,2|integer',
            'total_processed_coffee' => 'required|integer',
            'moisture_content' => 'required|numeric|min:8|max:12.5',
            'fermentation_start_date' => 'nullable|required_unless:processing_type_id,2|date',
            'fermentation_end_date' => 'nullable|required_unless:processing_type_id,2|date|after_or_equal:fermentation_start_date',
            'drying_start_at' => 'required|date|after_or_equal:fermentation_end_date',
            'drying_end_at' => 'required|date|after_or_equal:drying_start_at',
        ]);

        $item = Traceability::with('batch')->find($id);
        // return $item;
        $mBatch = $item->batch;
        if($mBatch){
            CoffeeBatch::where('id', $mBatch->id)->update([
                'processing_method_id' => $fields['processing_method_id'],
                'processing_type_id' => $fields['processing_type_id'],
                'parchment_1' => $fields['parchment_1'],
                'parchment_2' => $fields['parchment_2'],
                'parchment_3' => $fields['parchment_3'],
                'parchment_light' => $fields['parchment_light'],
                'naturals' => $fields['naturals'],
                'mbuni' => $fields['mbuni'],
                'estate_cured' => $fields['estate_cured'],
                'total_processed_coffee' => $fields['total_processed_coffee'],
                'moisture_content' => $fields['moisture_content'],
                'fermentation_start_date' => $fields['fermentation_start_date'],
                'fermentation_end_date' => $fields['fermentation_end_date'],
                'drying_start_at' => $fields['drying_start_at'],
                'drying_end_at' => $fields['drying_end_at'],
                'status_id' => 2,
            ]);
        }
        $item->stage_id=$item->stage_id+1;//Milling
        $item->status_id=$item->status_id+1;
        $item->save();

        $response = [
            'status' => 'success',
            'message' => 'Processing details updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }


    /**
     * millingSchedulingItem
     */
    public function millingSchedulingItem(Request $request, string $id)
    {
        $fields = $request->validate([
            'miller_id' => 'required|string',
            'mill_movement_permit_id' => 'required|string',
        ]);

        // return $request->all();
        $item = Traceability::with('batch')->find($id);
            $mItem = CoffeeBatch::find($item->batch->id);
            $mItem->update([
                'miller_id' => $fields['miller_id'],
                'mill_movement_permit_id' => $fields['mill_movement_permit_id'],
            ]);
        // update
        // $item->stage_id=$item->stage_id+1;//Milling
        $item->status_id=$item->status_id+1;
        $item->save();

        // Also
        MovementPermit::where('id', $fields['mill_movement_permit_id'])->update([
            'used' => true,
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Scheduled for milling successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * millingItem
     */
    public function millingItem(Request $request, string $id)
    {
        $fields = $request->validate([
            'milling_type_id' => 'required|integer',
            'miller_id' => 'required|string',
            // 'outturn_number' => 'required|string',
            'batches' => 'nullable|required_if:milling_type_id,2|string', // Expecting a JSON string for bulk milling
            'batches.*' => 'required|array',
            // 'bulk_outturn_number' => 'nullable|string',
            'bulk_milling_consent' => 'nullable|required_if:milling_type_id,2|file|mimes:pdf|max:40960',
            // Grades
            'AA_total_weight' => 'required|numeric',
            'AB_total_weight' => 'required|numeric',
            'PB_total_weight' => 'required|numeric',
            'MH_total_weight' => 'required|numeric',
            'ML_total_weight' => 'required|numeric',
            'NH_total_weight' => 'required|numeric',
            'NL_total_weight' => 'required|numeric',
            'RH_total_weight' => 'required|numeric',
            'total_weight_milled' => 'required|numeric',
            // PercentagesOfTotal
            'AA_percentage_of_total' => 'required|numeric',
            'AB_percentage_of_total' => 'required|numeric',
            'PB_percentage_of_total' => 'required|numeric',
            'MH_percentage_of_total' => 'required|numeric',
            'ML_percentage_of_total' => 'required|numeric',
            'NH_percentage_of_total' => 'required|numeric',
            'NL_percentage_of_total' => 'required|numeric',
            'RH_percentage_of_total' => 'required|numeric',
            'total_percentage_of_total_milled' => 'required|numeric',
            // Bags
            'AA_bags' => 'required|integer',
            'AB_bags' => 'required|integer',
            'PB_bags' => 'required|integer',
            'MH_bags' => 'required|integer',
            'ML_bags' => 'required|integer',
            'NH_bags' => 'required|integer',
            'NL_bags' => 'required|integer',
            'RH_bags' => 'required|integer',
            'total_bags_milled' => 'required|integer',
            // Pockets
            'AA_pockets' => 'required|integer',
            'AB_pockets' => 'required|integer',
            'PB_pockets' => 'required|integer',
            'MH_pockets' => 'required|integer',
            'ML_pockets' => 'required|integer',
            'NH_pockets' => 'required|integer',
            'NL_pockets' => 'required|integer',
            'RH_pockets' => 'required|integer',
            'total_pockets_milled' => 'required|integer',
            // Classes
            'AA_class_id' => 'required|integer',
            'AB_class_id' => 'required|integer',
            'PB_class_id' => 'required|integer',
            'MH_class_id' => 'required|integer',
            'ML_class_id' => 'required|integer',
            'NH_class_id' => 'required|integer',
            'NL_class_id' => 'required|integer',
            'RH_class_id' => 'required|integer',
            // Others
            'milled_at' => 'required|date',
        ]);

        // return $request->all();
        $item = Traceability::with('batch')->find($id);
        $mBatch = $item->batch;
        // OuturnNumber
        $mDate=Carbon::parse($item->created_at);
        $mCoffeeYear=$mDate->format('y');
        $mMillMovementPermit=MovementPermit::find($mBatch->mill_movement_permit_id);
        $mCountyOfOrigin=County::whereKey($mMillMovementPermit->county_id)->value('abbreviation');
        $mWeekOfDelivery=$mDate->format('W');
        $mMillingCode=$mDate->format('W');
        $mSerialByBand=$mDate->format('W');
        $mGrowerCode=$mDate->format('W');
        $mFactoryCode=$mDate->format('W');
        $mOutTurnNumber=$mCoffeeYear.'('.$mCountyOfOrigin.')-'.$mWeekOfDelivery.$mMillingCode.$mSerialByBand.'-'.$mGrowerCode.$mFactoryCode;

        $mMillingTypeId = $fields['milling_type_id'];
        if($mMillingTypeId==2){//BulkMilling
            $path_uploads = config('app.paths.file_upload');
            $mBulkMillingConsent=null;
            if($request->hasFile('bulk_milling_consent')){
                $mBulkMillingConsent = time().uniqid().'.'.$request->bulk_milling_consent->extension();
                $request->bulk_milling_consent->storeAs($path_uploads, $mBulkMillingConsent, 'public');
            }
            // $mBatches = $fields['batches'];
            $mBatches = json_decode($fields['batches'],true);
            if(!empty($mBatches) && is_array($mBatches)){
                foreach($mBatches as $mBatch){
                        $mItem = CoffeeBatch::find($mBatch['id']);
                        // DeleteOld
                        $path_downloads = config('app.paths.file_download');
                        $file_url = public_path($path_downloads.$mItem->bulk_milling_consent);
                        if(File::exists($file_url)){File::delete($file_url);
                        // Update
                        $mBulkOutTurnNumber = 'My-Bulk-Outturn-No';
                        $mItem->update([
                            'milling_type_id' => $fields['milling_type_id'],
                            'outturn_number' => $mOutTurnNumber,
                            'bulk_outturn_number' => $mBulkOutTurnNumber,
                            'bulk_milling_consent' => $mBulkMillingConsent,
                            'milled_at' => $fields['milled_at'],
                            // Grades
                            'AA_total_weight' => $fields['AA_total_weight'],
                            'AB_total_weight' => $fields['AB_total_weight'],
                            'PB_total_weight' => $fields['PB_total_weight'],
                            'MH_total_weight' => $fields['MH_total_weight'],
                            'ML_total_weight' => $fields['ML_total_weight'],
                            'NH_total_weight' => $fields['NH_total_weight'],
                            'NL_total_weight' => $fields['NL_total_weight'],
                            'RH_total_weight' => $fields['RH_total_weight'],
                            'total_weight_milled' => $fields['total_weight_milled'],
                            // PercentagesOfTotal
                            'AA_percentage_of_total' => $fields['AA_percentage_of_total'],
                            'AB_percentage_of_total' => $fields['AB_percentage_of_total'],
                            'PB_percentage_of_total' => $fields['PB_percentage_of_total'],
                            'MH_percentage_of_total' => $fields['MH_percentage_of_total'],
                            'ML_percentage_of_total' => $fields['ML_percentage_of_total'],
                            'NH_percentage_of_total' => $fields['NH_percentage_of_total'],
                            'NL_percentage_of_total' => $fields['NL_percentage_of_total'],
                            'RH_percentage_of_total' => $fields['RH_percentage_of_total'],
                            'total_percentage_of_total_milled' => $fields['total_percentage_of_total_milled'],
                            // Bags
                            'AA_bags' => $fields['AA_bags'],
                            'AB_bags' => $fields['AB_bags'],
                            'PB_bags' => $fields['PB_bags'],
                            'MH_bags' => $fields['MH_bags'],
                            'ML_bags' => $fields['ML_bags'],
                            'NH_bags' => $fields['NH_bags'],
                            'NL_bags' => $fields['NL_bags'],
                            'RH_bags' => $fields['RH_bags'],
                            'total_bags_milled' => $fields['total_bags_milled'],
                            // Pockets
                            'AA_pockets' => $fields['AA_pockets'],
                            'AB_pockets' => $fields['AB_pockets'],
                            'PB_pockets' => $fields['PB_pockets'],
                            'MH_pockets' => $fields['MH_pockets'],
                            'ML_pockets' => $fields['ML_pockets'],
                            'NH_pockets' => $fields['NH_pockets'],
                            'NL_pockets' => $fields['NL_pockets'],
                            'RH_pockets' => $fields['RH_pockets'],
                            'total_pockets_milled' => $fields['total_pockets_milled'],
                            // Classes
                            'AA_class_id' => $fields['AA_class_id'],
                            'AB_class_id' => $fields['AB_class_id'],
                            'PB_class_id' => $fields['PB_class_id'],
                            'MH_class_id' => $fields['MH_class_id'],
                            'ML_class_id' => $fields['ML_class_id'],
                            'NH_class_id' => $fields['NH_class_id'],
                            'NL_class_id' => $fields['NL_class_id'],
                            'RH_class_id' => $fields['RH_class_id'],
                            // Others
                            'bulked_milled' =>true,
                            'status_id' => 2,
                        ]);
                    }
                }
            }
        }else{//SingleMilling
            // return $item;
            $mBatch = $item->batch;
            if($mBatch){
                CoffeeBatch::where('id', $mBatch->id)->update([
                    'milling_type_id' => $fields['milling_type_id'],
                    'outturn_number' => $mOutTurnNumber,
                    'milled_at' => $fields['milled_at'],
                    // Grades
                    'AA_total_weight' => $fields['AA_total_weight'],
                    'AB_total_weight' => $fields['AB_total_weight'],
                    'PB_total_weight' => $fields['PB_total_weight'],
                    'MH_total_weight' => $fields['MH_total_weight'],
                    'ML_total_weight' => $fields['ML_total_weight'],
                    'NH_total_weight' => $fields['NH_total_weight'],
                    'NL_total_weight' => $fields['NL_total_weight'],
                    'RH_total_weight' => $fields['RH_total_weight'],
                    'total_weight_milled' => $fields['total_weight_milled'],
                    // PercentagesOfTotal
                    'AA_percentage_of_total' => $fields['AA_percentage_of_total'],
                    'AB_percentage_of_total' => $fields['AB_percentage_of_total'],
                    'PB_percentage_of_total' => $fields['PB_percentage_of_total'],
                    'MH_percentage_of_total' => $fields['MH_percentage_of_total'],
                    'ML_percentage_of_total' => $fields['ML_percentage_of_total'],
                    'NH_percentage_of_total' => $fields['NH_percentage_of_total'],
                    'NL_percentage_of_total' => $fields['NL_percentage_of_total'],
                    'RH_percentage_of_total' => $fields['RH_percentage_of_total'],
                    'total_percentage_of_total_milled' => $fields['total_percentage_of_total_milled'],
                    // Bags
                    'AA_bags' => $fields['AA_bags'],
                    'AB_bags' => $fields['AB_bags'],
                    'PB_bags' => $fields['PB_bags'],
                    'MH_bags' => $fields['MH_bags'],
                    'ML_bags' => $fields['ML_bags'],
                    'NH_bags' => $fields['NH_bags'],
                    'NL_bags' => $fields['NL_bags'],
                    'RH_bags' => $fields['RH_bags'],
                    'total_bags_milled' => $fields['total_bags_milled'],
                    // Pockets
                    'AA_pockets' => $fields['AA_pockets'],
                    'AB_pockets' => $fields['AB_pockets'],
                    'PB_pockets' => $fields['PB_pockets'],
                    'MH_pockets' => $fields['MH_pockets'],
                    'ML_pockets' => $fields['ML_pockets'],
                    'NH_pockets' => $fields['NH_pockets'],
                    'NL_pockets' => $fields['NL_pockets'],
                    'RH_pockets' => $fields['RH_pockets'],
                    'total_pockets_milled' => $fields['total_pockets_milled'],
                    // Classes
                    'AA_class_id' => $fields['AA_class_id'],
                    'AB_class_id' => $fields['AB_class_id'],
                    'PB_class_id' => $fields['PB_class_id'],
                    'MH_class_id' => $fields['MH_class_id'],
                    'ML_class_id' => $fields['ML_class_id'],
                    'NH_class_id' => $fields['NH_class_id'],
                    'NL_class_id' => $fields['NL_class_id'],
                    'RH_class_id' => $fields['RH_class_id'],
                    // Others
                    'bulked_milled' =>false,
                    'status_id' => 2,
                ]);
            }
        }

        // update
        $item->update([
            'outturn_number' => $mOutTurnNumber,
            // 'bulk_outturn_number' => $fields['bulk_outturn_number'],
            'stage_id' => $item->stage_id+1,
            'status_id' => $item->status_id+1,
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Milling details updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * warehousingSchedulingItem
     */
    public function warehousingSchedulingItem(Request $request, string $id)
    {
        $fields = $request->validate([
            'warehouse_id' => 'required|string',
            'warehouse_movement_permit_id' => 'required|string',
        ]);

        // return $request->all();
        $item = Traceability::with('batch')->find($id);
            $mItem = CoffeeBatch::find($item->batch->id);
            $mItem->update([
                'warehouse_id' => $fields['warehouse_id'],
                'warehouse_movement_permit_id' => $fields['warehouse_movement_permit_id'],
            ]);
        // update
        // $item->stage_id=$item->stage_id+1;//Warehousing
        $item->status_id=$item->status_id+1;
        $item->save();
        // Also
        MovementPermit::where('id', $fields['warehouse_movement_permit_id'])->update([
            'used' => true,
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Scheduled for warehousing successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * warehousingItem
     */
    public function warehousingItem(Request $request, string $id)
    {
        $fields = $request->validate([
            'moisture_content' => 'nullable|numeric|min:8|max:12.5',
            'warehouse_charges' => 'required|numeric',
            'warehoused_at' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $item = Traceability::with('batch')->find($id);
            // return $item;
            $mBatch = $item->batch;
            if($mBatch){
                CoffeeBatch::where('id', $mBatch->id)->update([
                    'moisture_content' => $fields['moisture_content'],
                    'warehouse_charges' => $fields['warehouse_charges'],
                    'warehoused_at' => $fields['warehoused_at'],
                    'remarks' => $fields['remarks'],
                    'status_id' => 2, //Executed
                ]);
            }
        // update
        // $item->stage_id=$item->stage_id+1;//Warehousing
        $item->status_id=$item->status_id+1;
        $item->save();

        $response = [
            'status' => 'success',
            'message' => 'Warehousing details updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }



    /**
     * dispatchingItem
     */
    public function dispatchingItem(Request $request, string $id)
    {
        $fields = $request->validate([
            'trading_method_id' => 'required|integer',
            'market_destination_id' => 'required|integer',
            'buyer_id' => 'nullable|string',
            'trading_movement_permit_id' => 'required|string',
            'dispatched_at' => 'required|date',
        ]);

        $item = Traceability::with('batch')->find($id);
            // return $item;
            $mBatch = $item->batch;
            if($mBatch){
                CoffeeBatch::where('id', $mBatch->id)->update([
                    'trading_method_id' => $fields['trading_method_id'],
                    'market_destination_id' => $fields['market_destination_id'],
                    'buyer_id' => $fields['buyer_id'],
                    'trading_movement_permit_id' => $fields['trading_movement_permit_id'],
                    'dispatched_at' => $fields['dispatched_at'],
                    'status_id' => 2,//UpdateOnExecution
                ]);
            }
        $item->stage_id=$item->stage_id+1;//Dispatch
        $item->status_id=$item->status_id+1;
        $item->save();
        // Also
        MovementPermit::where('id', $fields['trading_movement_permit_id'])->update([
            'used' => true,
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Dispatching details updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }




    /**
     * filterBatchesAndDeliveries
     */
    public function filterBatchesAndDeliveriesItem(Request $request)
    {
        $fields = $request->validate([
            'dealer_id' => 'required|string',
            'stage_id' => 'required|integer',
        ]);
        $mCurrentUser = auth()->user();
        $dealer_id = $fields['dealer_id'];
        $stage_id = $fields['stage_id'];

        $factories = User::where('role_id', 11)->where('grower_id', $dealer_id)->orderBy('name','asc')->get();
        $coffee_deliveries = null;
        $coffee_batches = null;
        if($stage_id==1){//Aggregation
            $coffee_deliveries = CoffeeDelivery::with(['coffeeForm','factory'])->where('grower_id', $dealer_id)->where('batch_id', null)->orderBy('created_at', 'desc')->get();
        }else{//Milling/Warehouse/Dispatch
            $coffee_batches = CoffeeBatch::with(['coffeeForm','grower'])->where('stage_id', $stage_id-1)->where('parent_batch_id', null)
            ->when($stage_id-1!=3, function($query) use($dealer_id){//!Milling
                $query->where('grower_id', $dealer_id);
            })->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser){
                $query->where('grower_id', $mCurrentUser->id);
            })->orderBy('created_at', 'desc')->get();
        }

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'coffee_deliveries' => $coffee_deliveries,
                'coffee_batches' => $coffee_batches,
                'factories' => $factories,
            ]
        ];
        return response($response, 200);
    }

    /**
     * filterCoffeeProcessingMethodTypes
     */
    public function filterCoffeeProcessingMethodTypesItem(string $id)
    {
        return CoffeeProcessingSubType::where('type_id', $id)->orderBy('name','asc')->get();
    }

    /**
     * filterBulkingMillingBatchesItem
     */
    public function filterBulkingMillingBatchesItem(Request $request, string $id)
    {
        $fields = $request->validate([
            'miller_id' => 'required|string',
        ]);
        $mMillerId=$fields['miller_id'];

        $item = Traceability::with(['batch'])->find($id);
        // return $item;
        $mBatch = $item->batch;
        $coffee_batches = null;
        if($mBatch){
            $coffee_batches = CoffeeBatch::with('grower')->where('miller_id', $mMillerId)->where('stage_id', $mBatch->stage_id)->where('status_id', 1)->get();
        }
        if(!$coffee_batches || $coffee_batches->isEmpty() || $coffee_batches->count() <= 1){
            $response = [
                'status' => 'failed',
                'message' => 'No enough or eligible batches found',
                'data' => $item
            ];
            return response($response, 200);
        }
        return $coffee_batches;
    }


}
