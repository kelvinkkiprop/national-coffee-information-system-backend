<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Models\Main\CoffeeOperation;
use App\Models\Main\CoffeeDelivery;
use App\Models\Main\CoffeeBatch;
use App\Models\Main\MovementPermit;
use App\Models\Main\UserDealershipService;
use App\Models\Settings\ParchmentType;
use App\Models\Settings\MillingType;
use App\Models\Others\CoffeeOperationStage;
use App\Models\Others\CoffeeTradingMethod;
use App\Models\Others\CoffeeProcessingType;
use App\Models\Others\CoffeeProcessingSubType;
use App\Models\Others\CoffeeHarvestSeason;
use App\Models\Others\CoffeeMillingClass;
use Log;

class CoffeeOperationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mCurrentUser = auth()->user();
        $mCurrentUser?->load('role');
        return CoffeeOperation::with(['grower','factory','stage','batch.status', 'batch.parentBatches.deliveries.plot','coffeeForm'])->when($mCurrentUser->role?->type_id != 1, fn($q) =>
          $q->where('grower_id', $mCurrentUser->id)->orWhere('factory_id', $mCurrentUser->id)
        )->orderBy('created_at', 'desc')->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            // Common
            'grower_id' => 'required|string',
            // 'factory_id' => 'required|string',
            'stage_id' => 'required|integer',
            // Aggregation
            'coffee_form_id' => 'required|integer',
            'deliveries' => 'nullable|required_if:stage_id,1|array',
            'deliveries.*' => 'required|array',
            'batches' => 'nullable|required_if:stage_id,2,3|array',
            'batches.*' => 'required|array',
            'input_weight' => 'required|numeric',
            'moisture_content' => 'nullable|numeric',
            // Processing
            'factory_id' => 'nullable|required_if:stage_id,2|string',
            // Milling
            'miller_id' => 'nullable|required_if:stage_id,3|string',
            'mill_movement_permit_id' => 'nullable|required_if:stage_id,3|string',
            // Warehouse
            'warehouse_id' => 'nullable|required_if:stage_id,4|string',
            'warehouse_movement_permit_id' => 'nullable|required_if:stage_id,4|string',
            // Dispatching
            'trading_method_id' => 'nullable|required_if:stage_id,5|integer',
            'buyer_id' => 'nullable|required_if:stage_id,5|string',
            'trading_movement_permit_id' => 'nullable|required_if:stage_id,5|string',
        ]);
        // return $request->all();

        // $mCurrentUser = auth()->user();
        $mStage = CoffeeOperationStage::find($fields['stage_id']);
        $nextNumber = CoffeeOperation::withTrashed()->count()+1;
        $mOperationNumber = $mStage->abbreviation.'-'.date('Y').'-'.$nextNumber;
        $mTraceabilityMark = 'NCIS-'.date('Y').'-'.sprintf('%06d', $nextNumber);
        $item = CoffeeOperation::create([
            'operation_number' => $mOperationNumber,
            'traceability_mark' => $mTraceabilityMark,
            'grower_id' => $fields['grower_id'],
            'factory_id' => $fields['factory_id'],
            'stage_id' => $fields['stage_id'],
            'coffee_form_id' => $fields['coffee_form_id'],
        ]);

        $nextNumber = CoffeeBatch::withTrashed()->count()+1;
        $mBatchNumber = $mStage->abbreviation.'-'.date('Y').'-'.$nextNumber;
        $mItem = CoffeeBatch::create([
            'operation_id' => $item->id,
            'grower_id' => $fields['grower_id'],
            // 'factory_id' => $fields['factory_id'],
            'batch_number' => $mBatchNumber,
            'stage_id' => $mStage->id,
            'coffee_form_id' => $fields['coffee_form_id'],
            'input_weight' => $fields['input_weight'],
            // Processing
            'factory_id' => $fields['factory_id'],
            // Milling
            'miller_id' => $fields['miller_id'],
            'mill_movement_permit_id' => $fields['mill_movement_permit_id'],
            // Warehouse
            'warehouse_id' => $fields['warehouse_id'],
            'warehouse_movement_permit_id' => $fields['warehouse_movement_permit_id'],
            // Dispatching
            'trading_method_id' => $fields['trading_method_id'],
            'buyer_id' => $fields['buyer_id'],
            'trading_movement_permit_id' => $fields['trading_movement_permit_id'],
        ]);

        if($mStage->id==1){//Aggregation
            $mDeliveries = $fields['deliveries'];
            // return $mDeliveries;
            if(!empty($mDeliveries) && is_array($mDeliveries)){
                foreach($mDeliveries as $mDelivery){
                    CoffeeDelivery::where('id', $mDelivery['id'])->update([
                        'batch_id' => $mItem->id,
                        'status_id' => 2,
                    ]);
                    // // Patchment_and_mbuni_skips_processing_moves_straight_to_milling
                    // $mCoffeeFormId = $mDelivery['coffee_form_id'];
                }
            }
        }else{//Processing/Milling/Warehousing
            // UpdateChildren
            $mBatches = $fields['batches'];
            if(!empty($mBatches) && is_array($mBatches)){
                foreach($mBatches as $mBatch){
                    CoffeeBatch::where('id', $mBatch['id'])->update([
                        'parent_batch_id' => $mItem->id,
                        // 'status_id' => 2,//UpdateOnExecution
                    ]);
                }
            }
        }

        // CoffeeFormChangesFields i.e., From Cherry to GreenCoffee
        switch($item->stage_id) {
            case 1://Aggregation
                $mCoffeeFormId = $fields['coffee_form_id'];
                // Patchment/mbuni_skips_processing_moves_straight_to_milling
                if($mCoffeeFormId!=null && ($mCoffeeFormId==2 || $mCoffeeFormId==3)){
                    $mStage = CoffeeOperationStage::find($mStage->id+1);//Processing
                    $currentNumber = CoffeeOperation::withTrashed()->count();
                    $mOperationNumber = $mStage->abbreviation.'-'.date('Y').'-'.$currentNumber;
                    $mTraceabilityMark = 'NCIS-'.date('Y').'-'.sprintf('%06d', $currentNumber);
                    // Update
                    $item->update([
                        'operation_number' => $mOperationNumber,
                        'traceability_mark' => $mTraceabilityMark,
                        'stage_id' => $mStage->id,
                        'coffee_form_id' => $mCoffeeFormId,
                    ]);
                    $currentNumber = CoffeeBatch::withTrashed()->count();
                    $mBatchNumber = $mStage->abbreviation.'-'.date('Y').'-'.$currentNumber;
                    $mItem->update([
                        'batch_number' => $mBatchNumber,
                        'stage_id' => $mStage->id,
                    ]);
                }
                break;
            case 2://Processing
                // AdjustForm
                // $mProcessingTypeId = $fields['processing_type_id'];
                // // Log::alert($mProcessingTypeId);
                // // Log::alert($item);
                // $item->update([
                //     'coffee_form_id' => $mProcessingTypeId==2 ?  4 : 2,//Naturals/Patchment
                // ]);
                // $mItem->update([
                //     'coffee_form_id' => $mProcessingTypeId==2 ?  4 : 2,//Naturals/Patchment
                // ]);
                break;
            case 3://Milling
                $item->update([
                    // 'coffee_form_id' => $mProcessingTypeId==2 ?  4 : 2,//Naturals/Patchment
                ]);
                $mItem->update([
                    // 'coffee_form_id' => $mProcessingTypeId==2 ?  4 : 2,//Naturals/Patchment
                ]);
                break;
            default:
        }

        $response = [
            'status' => 'success',
            'message' => 'Operation completed successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return CoffeeOperation::with([
            'grower',
            'stage',
            'batch.movementPermit',
            'batch.coffeeForm',
            'batch.deliveries.plot',
            'batch.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.parentBatches.parentBatches.deliveries.plot'
        ])->find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $fields = $request->validate([
            'id' => 'required|integer',
            'name' => 'required|string|unique:CoffeePlots,name,'.$id,
            'type_id' => 'required|integer',
        ]);

        $item = CoffeeOperation::where('id', $id)->update([
            'id' => $fields['id'],
            'name' => $fields['name'],
            'type_id' => $fields['type_id'],
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Operation updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = CoffeeOperation::find($id);
        $item->delete();

        $response = [
            'message' => 'Operation removed successfully',
            'data' => $item
        ];
        return response($response, 200);
    }



    /**
     * searchItems
     */
    public function searchItems(Request $request)
    {
        $fields = $request->validate([
            'search_term' => 'required|string'
        ]);

        $mCurrentUser = auth()->user();
        $mCurrentUser->loadMissing('role');

        $term = $fields['search_term'];
        $items = CoffeeOperation::with(['grower','factory','stage','batch.parentBatches.deliveries.plot'])->when($mCurrentUser->role?->type_id != 1, fn($q) =>
                $q->where('grower_id', $mCurrentUser->id)->orWhere('factory_id', $mCurrentUser->id)
            )->where(function($query) use($term){
            $query->where('traceability_mark','LIKE','%'.$term.'%');
            $query->orWhere('operation_number','LIKE','%'.$term.'%');
            $query->orWhere('weight','LIKE','%'.$term.'%');
            $query->orWhereHas('grower', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                    $q->orWhere('phone_number', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('factory', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                    $q->orWhere('phone_number', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('stage', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('alias', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('coffeeForm', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('alias', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('batch', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('batch_number', 'LIKE', '%' . $term . '%');
                    $q->orWhere('weight', 'LIKE', '%' . $term . '%');
                    $q->orWhere('moisture_content', 'LIKE', '%' . $term . '%');
                });
            });
        })->get();

        $response = [
            'status' => 'success',
            'message' => 'Operations search complete',
            'data' => $items
        ];

        return response($response, 200);
    }

    /**
     * unpaginatedItems
     */
    public function unpaginatedItems()
    {
        $mCurrentUser = auth()->user();
        $mDealersIDs = UserDealershipService::where('status_id', 2)->pluck('user_id');//Grower
        $mMillerDealersIDs = UserDealershipService::whereIn('category_id',[3,4])->where('status_id', 2)->pluck('user_id');//Grower/Commercial Miller
        $mWarehouseDealersIDs = UserDealershipService::whereIn('category_id',[5])->where('status_id', 2)->pluck('user_id');//Warehouse
        $mBuyersDealersIDs = UserDealershipService::whereIn('category_id',[8])->where('status_id', 2)->pluck('user_id');//Warehouse

        $operation_stages = CoffeeOperationStage::orderBy('id', 'asc')->get();
        $dealers = User::where('role_id', 10)->when($mCurrentUser->role_id==1, function($query) use($mDealersIDs){
            $query->whereIn('id', $mDealersIDs);
        })->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('id', $mCurrentUser->id);
        })->orderBy('name', 'asc')->get();
        $coffee_millers = User::whereIn('id', $mMillerDealersIDs)->orderBy('name', 'asc')->get();
        $warehouses = User::whereIn('id', $mWarehouseDealersIDs)->orderBy('name', 'asc')->get();
        $processing_methods = CoffeeProcessingType::orderBy('id', 'asc')->get();
        $processing_types = CoffeeProcessingSubType::orderBy('id', 'asc')->get();
        $coffee_milling_types = MillingType::orderBy('id', 'asc')->get();
        // $movement_permits = MovementPermit::orderBy('id', 'asc')->get();
        $mill_movement_permits = MovementPermit::with('issuingBody')->where('issuing_body_id', 2)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('user_id', $mCurrentUser->id);
        })->where('type_id',4)->where('status_id', 5)->orderBy('created_at', 'desc')->get();//CountyApproved
        $warehouse_movement_permits = MovementPermit::with('issuingBody')->where('issuing_body_id', 2)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('user_id', $mCurrentUser->id);
        })->where('type_id',5)->where('status_id', 5)->orderBy('created_at', 'desc')->get();//CountyApproved
        $trading_movement_permits = MovementPermit::with('issuingBody')->where('issuing_body_id', 1)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('user_id', $mCurrentUser->id);
        })->whereIn('type_id', [1, 2, 3])->where('status_id', 5)->orderBy('created_at', 'desc')->get();//CBKApproved
        $coffee_trading_methods = CoffeeTradingMethod::orderBy('name','asc')->get();
        $coffee_harvest_seasons = CoffeeHarvestSeason::orderBy('id','asc')->get();
        $coffee_milling_classes = CoffeeMillingClass::orderBy('created_at','asc')->get();
        $buyers = User::whereIn('id', $mBuyersDealersIDs)->orderBy('name', 'asc')->get();

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'dealers' => $dealers,
                'coffee_millers' => $coffee_millers,
                'operation_stages' => $operation_stages,
                'processing_methods' => $processing_methods,
                'processing_types' => $processing_types,
                'coffee_milling_types' => $coffee_milling_types,
                'warehouses' => $warehouses,
                'buyers' => $buyers,
                'mill_movement_permits' => $mill_movement_permits,
                'warehouse_movement_permits' => $warehouse_movement_permits,
                'trading_movement_permits' => $trading_movement_permits,
                'coffee_trading_methods' => $coffee_trading_methods,
                'coffee_harvest_seasons' => $coffee_harvest_seasons,
                'coffee_milling_classes' => $coffee_milling_classes,
            ]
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

        $item = CoffeeOperation::with(['batch'])->find($id);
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


    /**
     * traceItem
     */
    public function traceItem(Request $request)
    {
        $fields = $request->validate([
            'traceability_mark_or_outturn_number' => 'required|string',
        ]);

        $mTraceabilityMarkOrOutturnNumber=$fields['traceability_mark_or_outturn_number'];
        $item = CoffeeOperation::with([
            'stage',
            'batch.deliveries.plot',
            'batch.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.parentBatches.parentBatches.deliveries.plot',
        ])->where('traceability_mark', $mTraceabilityMarkOrOutturnNumber)->orWhere('outturn_number', $mTraceabilityMarkOrOutturnNumber)
        ->orWhere('bulk_outturn_number', $mTraceabilityMarkOrOutturnNumber)->first();
        if(!$item){
            $response = [
                'status' => 'failed',
                'message' => 'Incorrect traceability mark, outturn number or no records found',
                'data' => null
            ];
            return response($response, 200);
        }

        $response = [
            'status' => 'success',
            'message' => 'Record retrieved successfully',
            'data' => $item,
        ];
        return response($response, 200);
    }



    /**
     * aggregationItem
     */
    public function aggregationItem(Request $request, string $id)
    {
        $fields = $request->validate([
            'harvest_season_id' => 'required|integer',
        ]);

        $item = CoffeeOperation::with('batch')->find($id);
        // return $item;
        $mBatch = $item->batch;
        if($mBatch){
            CoffeeBatch::where('id', $mBatch->id)->update([
                'harvest_season_id' => $fields['harvest_season_id'],
                'status_id' => 2,
            ]);
        }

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
            'parchment_1' => 'nullable|integer',
            'parchment_2' => 'nullable|integer',
            'parchment_3' => 'nullable|integer',
            'parchment_light' => 'nullable|integer',
            'naturals' => 'nullable|integer',
            'mbuni' => 'nullable|integer',
            'clean_coffee' => 'nullable|integer',
            'total_processed_coffee' => 'nullable|integer',
            'moisture_content' => 'nullable|numeric|min:8|max:12.5',
            'fermentation_start_date' => 'required|date',
            'fermentation_end_date' => 'nullable|date',
            'drying_start_at' => 'nullable|date',
            'drying_end_at' => 'nullable|date',
        ]);

        $item = CoffeeOperation::with('batch')->find($id);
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
                'clean_coffee' => $fields['clean_coffee'],
                'total_processed_coffee' => $fields['total_processed_coffee'],
                'moisture_content' => $fields['moisture_content'],
                'fermentation_start_date' => $fields['fermentation_start_date'],
                'fermentation_end_date' => $fields['fermentation_end_date'],
                'drying_start_at' => $fields['drying_start_at'],
                'drying_end_at' => $fields['drying_end_at'],
                'status_id' => 2,
            ]);
        }

        $response = [
            'status' => 'success',
            'message' => 'Processing details updated successfully',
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
            'outturn_number' => 'required|string',
            'batches' => 'nullable|required_if:milling_type_id,2|string', // Expecting a JSON string for bulk milling
            'batches.*' => 'required|array',
            'bulk_outturn_number' => 'nullable|string',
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
        $item = CoffeeOperation::with('batch')->find($id);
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
                        $mItem->update([
                            'milling_type_id' => $fields['milling_type_id'],
                            'outturn_number' => $fields['outturn_number'],
                            'bulk_outturn_number' => $fields['bulk_outturn_number'],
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
                    'outturn_number' => $fields['outturn_number'],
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
            'outturn_number' => $fields['outturn_number'],
            'bulk_outturn_number' => $fields['bulk_outturn_number'],
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Milling details updated successfully',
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

        $item = CoffeeOperation::with('batch')->find($id);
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
            'dispatched_at' => 'required|date',
        ]);

        $item = CoffeeOperation::with('batch')->find($id);
        // return $item;
        $mBatch = $item->batch;
        if($mBatch){
            CoffeeBatch::where('id', $mBatch->id)->update([
                'dispatched_at' => $fields['dispatched_at'],
                'status_id' => 2,//UpdateOnExecution
            ]);
        }

        $response = [
            'status' => 'success',
            'message' => 'Dispatching details updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

}
