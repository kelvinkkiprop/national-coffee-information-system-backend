<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use App\Models\User;
use App\Models\Main\CoffeeOperation;
use App\Models\Main\CoffeeDelivery;
use App\Models\Main\CoffeeBatch;
use App\Models\Main\Permit;
use App\Models\Main\Factory;
use App\Models\Main\UserDealershipService;
use App\Models\Others\CoffeeOperationStage;
// use App\Models\Others\CoffeeOperationPhase;
use App\Models\Others\CoffeeProcessingType;
use App\Models\Others\CoffeeProcessingSubType;
use App\Models\Settings\ParchmentType;
use App\Models\Settings\MillingGrade;
use App\Models\Settings\MillingType;
use Log;

class CoffeeOperationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // return CoffeeOperation::with(['user','stage','batch','batch.parentBatches.deliveries.plot'])->orderBy('created_at', 'desc')->paginate(10);
        return CoffeeOperation::with(['user','stage','batch', 'batch.parentBatches.deliveries.plot','coffeeForm'])->orderBy('created_at', 'desc')->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            // Common
            'user_id' => 'required|string',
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
            'factory_id' => 'nullable|string',
            // 'processing_method_id' => 'nullable|integer',
            // 'processing_type_id' => 'nullable|integer',
            // 'parchment_type_id' => 'nullable|integer',
            // Milling
            'miller_id' => 'nullable|string',
            // Warehouse
            'warehouse_id' => 'nullable|string',
            // 'outturn_number' => 'nullable|string',
            // 'booking_slip_number' => 'nullable|string',
            // 'movement_permit_id' => 'nullable|string',
        ]);
        // return $request->all();

        // $mCurrentUser = auth()->user();
        $mStage = CoffeeOperationStage::find($fields['stage_id']);
        $nextNumber = CoffeeOperation::withTrashed()->count()+1;
        $mTransactionNumber = $mStage->abbreviation.'-'.date('Y').'-'.$nextNumber;
        $mTraceabilityMark = 'NCIS-'.date('Y').'-'.sprintf('%06d', $nextNumber);
        $item = CoffeeOperation::create([
            'transaction_number' => $mTransactionNumber,
            'traceability_mark' => $mTraceabilityMark,
            'user_id' => $fields['user_id'],
            'stage_id' => $fields['stage_id'],
            'coffee_form_id' => $fields['coffee_form_id'],
        ]);

        $nextNumber = CoffeeBatch::withTrashed()->count()+1;
        $mBatchNumber = $mStage->abbreviation.'-'.date('Y').'-'.$nextNumber;
        $mItem = CoffeeBatch::create([
            'operation_id' => $item->id,
            'user_id' => $fields['user_id'],
            'batch_number' => $mBatchNumber,
            'stage_id' => $mStage->id,
            'coffee_form_id' => $fields['coffee_form_id'],
            'input_weight' => $fields['input_weight'],
            // Processing
            'factory_id' => $fields['factory_id'],
            // 'moisture_content' => $fields['moisture_content'],
            // 'processing_method_id' => $fields['processing_method_id'],
            // 'processing_type_id' => $fields['processing_type_id'],
            // 'parchment_type_id' => $fields['parchment_type_id'],
            // Milling
            'miller_id' => $fields['miller_id'],
            // 'milling_grade_id' => $fields['milling_grade_id'],
            // 'outturn_number' => $fields['outturn_number'],
            // Warehouse
            'warehouse_id' => $fields['warehouse_id'],
            // 'booking_slip_number' => $fields['booking_slip_number'],
            // 'movement_permit_id' => $fields['movement_permit_id'],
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
                        'status_id' => 2,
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
                    $mTransactionNumber = $mStage->abbreviation.'-'.date('Y').'-'.$currentNumber;
                    $mTraceabilityMark = 'NCIS-'.date('Y').'-'.sprintf('%06d', $currentNumber);
                    // Update
                    $item->update([
                        'transaction_number' => $mTransactionNumber,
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
                $mProcessingTypeId = $fields['processing_type_id'];
                // Log::alert($mProcessingTypeId);
                // Log::alert($item);
                $item->update([
                    'coffee_form_id' => $mProcessingTypeId==2 ?  4 : 2,//Naturals/Patchment
                ]);
                $mItem->update([
                    'coffee_form_id' => $mProcessingTypeId==2 ?  4 : 2,//Naturals/Patchment
                ]);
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
            'user',
            'stage',
            'batch',
            'batch.coffeeForm',
            'batch.deliveries.plot',
            'batch.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.parentBatches.deliveries.plot'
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
        $items = CoffeeOperation::with(['user','stage','batch.parentBatches.deliveries.plot'])->when($mCurrentUser->role?->type_id != 1, fn($q) =>
                $q->where('user_id', $mCurrentUser->id)
            )->where(function($query) use($term){
            $query->where('traceability_mark','LIKE','%'.$term.'%');
            $query->orWhere('transaction_number','LIKE','%'.$term.'%');
            $query->orWhere('weight','LIKE','%'.$term.'%');
            $query->orWhereHas('user', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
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
            'message' => 'Transactions search complete',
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

        $dealers = User::where('role_id', 10)->when($mCurrentUser->role_id==1, function($query) use($mDealersIDs){
            $query->whereIn('id', $mDealersIDs);
        })->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('id', $mCurrentUser->id);
        })->orderBy('name', 'asc')->get();
        $coffee_millers = User::whereIn('id', $mMillerDealersIDs)->orderBy('name', 'asc')->get();
        $operation_stages = CoffeeOperationStage::where('status_id',1)->orderBy('id', 'asc')->get();
        $processing_methods = CoffeeProcessingType::orderBy('id', 'asc')->get();
        $milling_types = MillingType::orderBy('id', 'asc')->get();
        $warehouses = User::orderBy('id', 'asc')->get();
        $movement_permits = Permit::orderBy('id', 'asc')->get();

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'dealers' => $dealers,
                'coffee_millers' => $coffee_millers,
                'operation_stages' => $operation_stages,
                'processing_methods' => $processing_methods,
                'milling_types' => $milling_types,
                'warehouses' => $warehouses,
                'movement_permits' => $movement_permits,
            ]
        ];
        return response($response, 200);
    }


    /**
     * filterBatchesAndDeliveries
     */
    public function filterBatchesAndDeliveries(Request $request)
    {
        $fields = $request->validate([
            'dealer_id' => 'required|string',
            'stage_id' => 'required|integer',
        ]);
        $mCurrentUser = auth()->user();
        $dealer_id = $fields['dealer_id'];
        $stage_id = $fields['stage_id'];

        // $operation_phases = CoffeeOperationPhase::where('stage_id', $stage_id)->orderBy('name','asc')->get();
        $factories = Factory::where('grower_id', $dealer_id)->orderBy('name','asc')->get();
        $coffee_deliveries = null;
        $coffee_batches = null;
        if($stage_id==1){//Aggregation
            // $coffee_deliveries = CoffeeDelivery::with(['coffeeForm'])->where('batch_id', null)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            //     $query->where('user_id', $dealer_id);
            // })->orderBy('created_at', 'desc')->get()
            $coffee_deliveries = CoffeeDelivery::with(['coffeeForm'])->where('user_id', $dealer_id)->where('batch_id', null)->orderBy('created_at', 'desc')->get();

            // $coffee_deliveries = CoffeeDelivery::orderBy('created_at', 'desc')->get();
            // }elseif($stage_id==2){//Milling
            //     // $coffee_batches = CoffeeBatch::where('parent_batch_id', null)->where('stage_id', 1)->orderBy('created_at', 'desc')->get();
            //     $coffee_batches = CoffeeBatch::where('stage_id', 1)->orderBy('created_at', 'desc')->get();
            // }elseif($stage_id==3){//Export
            //     // $coffee_batches = CoffeeBatch::where('operation_id', null)->where('stage_id', 2)->orderBy('created_at', 'desc')->get();
            //     $coffee_batches = CoffeeBatch::where('stage_id', 2)->orderBy('created_at', 'desc')->get();
            // }
        }else{//Milling/Bulking
            $coffee_batches = CoffeeBatch::with('coffeeForm')->where('stage_id', $stage_id-2)->orderBy('created_at', 'desc')->get();
            // // $coffee_batches = CoffeeBatch::with('coffeeForm')->where('stage_id', $stage_id-1)->where('status_id',1)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            // $coffee_batches = CoffeeBatch::with('coffeeForm')->where('stage_id', $stage_id-1)->where('status_id',1)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            //     $query->where('user_id', $mCurrentUser->id);
            // })->orderBy('created_at', 'desc')->get();
        }

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                // 'operation_phases' => $operation_phases,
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
    public function filterCoffeeProcessingMethodTypes(string $id)
    {
        return CoffeeProcessingSubType::where('type_id', $id)->orderBy('name','asc')->get();
    }


    /**
     * traceItem
     */
    public function traceItem(Request $request)
    {
        $fields = $request->validate([
            'traceability_mark' => 'required|string',
        ]);

        $mMark=$fields['traceability_mark'];
        $item = CoffeeOperation::with([
            'stage',
            'batch.deliveries.plot',
            'batch.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.deliveries.plot',
            'batch.parentBatches.parentBatches.parentBatches.deliveries.plot'
        ])->where('traceability_mark', $mMark)->first();
        if(!$item){
            $response = [
                'status' => 'failed',
                'message' => 'Incorrect traceability mark or no records found',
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
            'processed_at' => 'nullable|date',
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
                'processed_at' => $fields['processed_at'],
            ]);
            // Update 
            $item->stage_id = $item->stage_id+1;
            $item->save();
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
            // 'miller_id' => 'required|string',
            'milling_type_id' => 'required|integer',
            'outturn_number' => 'required|string',
            'bulk_outturn_number' => 'nullable|string',
            'milled_at' => 'required|date',
            // Grades
            'AA_weight' => 'required|numeric',
            'AB_weight' => 'required|numeric',
            'MH_weight' => 'required|numeric',
            'ML_weight' => 'required|numeric',
            'NH_weight' => 'required|numeric',
            'NL_weight' => 'required|numeric',
            'RH_weight' => 'required|numeric',
            'total_milled_weight' => 'required|numeric',
            'AA_bags' => 'required|integer',
            'AB_bags' => 'required|integer',
            'MH_bags' => 'required|integer',
            'ML_bags' => 'required|integer',
            'NH_bags' => 'required|integer',
            'NL_bags' => 'required|integer',
            'RH_bags' => 'required|integer',
            'total_milled_bags' => 'required|integer',
            'AA_pockets' => 'required|integer',
            'AB_pockets' => 'required|integer',
            'MH_pockets' => 'required|integer',
            'ML_pockets' => 'required|integer',
            'NH_pockets' => 'required|integer',
            'NL_pockets' => 'required|integer',
            'RH_pockets' => 'required|integer',
            'total_milled_pockets' => 'required|integer',
            'AA_total' => 'required|numeric',
            'AB_total' => 'required|numeric',
            'MH_total' => 'required|numeric',
            'ML_total' => 'required|numeric',
            'NH_total' => 'required|numeric',
            'NL_total' => 'required|numeric',
            'RH_total' => 'required|numeric',
            'grade_total_milled' => 'required|numeric',
            'AA_percentage_of_total' => 'required|numeric',
            'AB_percentage_of_total' => 'required|numeric',
            'MH_percentage_of_total' => 'required|numeric',
            'ML_percentage_of_total' => 'required|numeric',
            'NH_percentage_of_total' => 'required|numeric',
            'NL_percentage_of_total' => 'required|numeric',
            'RH_percentage_of_total' => 'required|numeric',
            'grade_percentage_of_total_milled' => 'required|numeric',
            'AA_class' => 'required|string',
            'AB_class' => 'required|string',
            'MH_class' => 'required|string',
            'ML_class' => 'required|string',
            'NH_class' => 'required|string',
            'NL_class' => 'required|string',
            'RH_class' => 'required|string',
        ]);

        $item = CoffeeOperation::with('batch')->find($id);
        // return $item;
        $mBatch = $item->batch;
        if($mBatch){
            CoffeeBatch::where('id', $mBatch->id)->update([
                'milling_type_id' => $fields['milling_type_id'],
                'outturn_number' => $fields['outturn_number'],
                'bulk_outturn_number' => $fields['bulk_outturn_number'],
                'milled_at' => $fields['milled_at'],                
                // Grades
                'AA_weight' => $fields['AA_weight'],
                'AB_weight' => $fields['AB_weight'],
                'MH_weight' => $fields['MH_weight'],
                'ML_weight' => $fields['ML_weight'],
                'NH_weight' => $fields['NH_weight'],
                'NL_weight' => $fields['NL_weight'],
                'RH_weight' => $fields['RH_weight'],
                'total_milled_weight' => $fields['total_milled_weight'],
                'AA_bags' => $fields['AA_bags'],
                'AB_bags' => $fields['AB_bags'],
                'MH_bags' => $fields['MH_bags'],
                'ML_bags' => $fields['ML_bags'],
                'NH_bags' => $fields['NH_bags'],
                'NL_bags' => $fields['NL_bags'],
                'RH_bags' => $fields['RH_bags'],
                'total_milled_bags' => $fields['total_milled_bags'],
                'AA_pockets' => $fields['AA_pockets'],
                'AB_pockets' => $fields['AB_pockets'],
                'MH_pockets' => $fields['MH_pockets'],
                'ML_pockets' => $fields['ML_pockets'],
                'NH_pockets' => $fields['NH_pockets'],
                'NL_pockets' => $fields['NL_pockets'],
                'RH_pockets' => $fields['RH_pockets'],
                'total_milled_pockets' => $fields['total_milled_pockets'],
                'AA_total' => $fields['AA_total'],
                'AB_total' => $fields['AB_total'],
                'MH_total' => $fields['MH_total'],
                'ML_total' => $fields['ML_total'],
                'NH_total' => $fields['NH_total'],
                'NL_total' => $fields['NL_total'],
                'RH_total' => $fields['RH_total'],
                'grade_total_milled' => $fields['grade_total_milled'],
                'AA_percentage_of_total' => $fields['AA_percentage_of_total'],
                'AB_percentage_of_total' => $fields['AB_percentage_of_total'],
                'MH_percentage_of_total' => $fields['MH_percentage_of_total'],
                'ML_percentage_of_total' => $fields['ML_percentage_of_total'],
                'NH_percentage_of_total' => $fields['NH_percentage_of_total'],
                'NL_percentage_of_total' => $fields['NL_percentage_of_total'],
                'RH_percentage_of_total' => $fields['RH_percentage_of_total'],
                'grade_percentage_of_total_milled' => $fields['grade_percentage_of_total_milled'],
                'AA_class' => $fields['AA_class'],
                'AB_class' => $fields['AB_class'],
                'MH_class' => $fields['MH_class'],
                'ML_class' => $fields['ML_class'],
                'NH_class' => $fields['NH_class'],
                'NL_class' => $fields['NL_class'],
                'RH_class' => $fields['RH_class'],
            ]);
            // Update 
            $item->stage_id = $item->stage_id+1;
            $item->save();
        }

        $response = [
            'status' => 'success',
            'message' => 'Processing details updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

}
