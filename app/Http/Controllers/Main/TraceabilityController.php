<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Main\Traceability;
use App\Models\Main\CoffeeDelivery;
use App\Models\Main\CoffeeBatch;
use App\Models\Main\MovementPermit;
use App\Models\Main\UserDealershipService;
use App\Models\Settings\ParchmentType;
use App\Models\Settings\MillingType;
use App\Models\Others\TraceabilityStage;
use App\Models\Others\CoffeeProcessingType;
use App\Models\Others\CoffeeProcessingSubType;
use App\Models\Others\CoffeeHarvestSeason;
use App\Models\Others\CoffeeMillingClass;
use App\Models\Others\CoffeeTradingMethod;
use App\Models\Others\CoffeeMarketDestination;
use Log;


class TraceabilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mCurrentUser = auth()->user();
        $mCurrentUser?->load('role');
        return Traceability::with(['grower','factory','stage','miller','warehouse','buyer','status','coffeeSpecies','coffeeForm'])->when($mCurrentUser->role?->type_id!=1, fn($q) =>
          $q->where('grower_id', $mCurrentUser->id)->orWhere('factory_id', $mCurrentUser->id)->orWhere('miller_id', $mCurrentUser->id)->orWhere('warehouse_id', $mCurrentUser->id)->orWhere('buyer_id', $mCurrentUser->id)
        )->orderBy('traceability_mark', 'desc')->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'grower_id' => 'required|string',
            'factory_id' => 'required|string',
            'aggregation_type_id' => 'required|integer',
            'coffee_species_id' => 'required|integer',
            'coffee_form_id' => 'required|integer',
            'deliveries' => 'nullable|required_if:aggregation_type_id,1|array',
            'deliveries.*' => 'required|array',
            'batches' => 'nullable|required_if:aggregation_type_id,2|array',
            'batches.*' => 'required|array',
            'input_weight' => 'required|numeric',
        ]);
        // return $request->all();
        $nextNumber = CoffeeBatch::withTrashed()->count()+1;
        $mBatchNumber = 'BTH-'.date('Y').'-'.$nextNumber;
        $item = CoffeeBatch::create([
            // 'operation_id' => $item->id,
            'grower_id' => $fields['grower_id'],
            'factory_id' => $fields['factory_id'],
            'batch_number' => $mBatchNumber,
            'coffee_species_id' => $fields['coffee_species_id'],
            'coffee_form_id' => $fields['coffee_form_id'],
            'input_weight' => $fields['input_weight'],
            'stage_id' => 1,
        ]);

        $mAggregationTypeId = $fields['aggregation_type_id'];
        if($mAggregationTypeId==1){
            $mDeliveries = $fields['deliveries'];
            // return $mDeliveries;
            if(!empty($mDeliveries) && is_array($mDeliveries)){
                foreach($mDeliveries as $mDelivery){
                    CoffeeDelivery::where('id', $mDelivery['id'])->update([
                        'batch_id' => $item->id,
                        'status_id' => 2,
                    ]);
                    // // Patchment_and_mbuni_skips_processing_moves_straight_to_milling
                    // $mCoffeeFormId = $mDelivery['coffee_form_id'];
                }
            }
        }else{//Aggregation
            // $nextNumber = Traceability::withTrashed()->count()+1;
            // $mTraceabilityNumber = date('Y').'-'.$nextNumber;
            // $mTraceabilityMark = 'NCIS-'.date('Y').'-'.sprintf('%06d', $nextNumber);
            $mTraceabilityMark = strtoupper(Str::ulid());
            $mItem = Traceability::create([
                // 'traceability_number' => $mTraceabilityNumber,
                'traceability_mark' => $mTraceabilityMark,
                'grower_id' => $fields['grower_id'],
                'factory_id' => $fields['factory_id'],
                'coffee_species_id' => $fields['coffee_species_id'],
                'coffee_form_id' => $fields['coffee_form_id'],
            ]);
            // Update
            $item->update([
                'traceability_id' => $mItem->id,
            ]);
            // Children
            $mBatches = $fields['batches'];
            if(!empty($mBatches) && is_array($mBatches)){
                foreach($mBatches as $mBatch){
                    CoffeeBatch::where('id', $mBatch['id'])->update([
                        'parent_batch_id' => $item->id,
                        'status_id' => 2,//UpdateOnExecution
                    ]);
                }
            }

        }

        $response = [
            'status' => 'success',
            'message' => 'Aggregation completed successfully',
            'data' => null
        ];
        return response($response, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Traceability::with([
            'grower',
            'stage',
            'status',
            'coffeeSpecies',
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

        $item = Traceability::where('id', $id)->update([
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
        $item = Traceability::find($id);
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
        $items = Traceability::with(['grower','factory','stage','miller','warehouse','buyer','status','coffeeSpecies','coffeeForm'])->when($mCurrentUser->role?->type_id!=1, fn($q) =>
          $q->where('grower_id', $mCurrentUser->id)->orWhere('factory_id', $mCurrentUser->id)->orWhere('miller_id', $mCurrentUser->id)->orWhere('warehouse_id', $mCurrentUser->id)->orWhere('buyer_id', $mCurrentUser->id)
        )->where(function($query) use($term){
            $query->where('traceability_mark','LIKE','%'.$term.'%');
            $query->orWhere('operation_number','LIKE','%'.$term.'%');
            $query->orWhere('weight','LIKE','%'.$term.'%');
            $query->orWhereHas('grower', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('factory', function($q) use ($term) {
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
            $query->orWhereHas('miller', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('warehouse', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('buyer', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('coffeeSpecies', function($q) use ($term) {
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
        $mGrowersIDs = UserDealershipService::where('category_id',2)->where('status_id', 2)->pluck('user_id');//Grower
        $mMillerDealersIDs = UserDealershipService::whereIn('category_id',[3,4])->where('status_id', 2)->pluck('user_id');//Grower/Commercial Miller
        $mWarehouseDealersIDs = UserDealershipService::whereIn('category_id',[5])->where('status_id', 2)->pluck('user_id');//Warehouse
        $mBuyersDealersIDs = UserDealershipService::whereIn('category_id',[8])->where('status_id', 2)->pluck('user_id');//Warehouse

        $growers = User::where('role_id', 10)->when($mCurrentUser->role_id==1, function($query) use($mGrowersIDs){
            $query->whereIn('id', $mGrowersIDs);
        })->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('id', $mCurrentUser->id);
        })->orderBy('name', 'asc')->get();
        $coffee_harvest_seasons = CoffeeHarvestSeason::orderBy('id','asc')->get();

        $coffee_millers = User::whereIn('id', $mMillerDealersIDs)->orderBy('name', 'asc')->get();
        $warehouses = User::whereIn('id', $mWarehouseDealersIDs)->orderBy('name', 'asc')->get();
        $processing_methods = CoffeeProcessingType::orderBy('id', 'asc')->get();
        $processing_types = CoffeeProcessingSubType::orderBy('id', 'asc')->get();
        $coffee_milling_types = MillingType::orderBy('id', 'asc')->get();
        // $movement_permits = MovementPermit::orderBy('id', 'asc')->get();
        $mill_movement_permits = MovementPermit::with('issuingBody')->where('issuing_body_id', 2)->where('used',false)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
        // $mill_movement_permits = MovementPermit::with('issuingBody')->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('user_id', $mCurrentUser->id);
        })->where('type_id',4)->where('status_id', 5)->orderBy('created_at', 'desc')->get();//CountyApproved
        $warehouse_movement_permits = MovementPermit::with('issuingBody')->where('issuing_body_id', 2)->where('used',false)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('user_id', $mCurrentUser->id);
        })->where('type_id',5)->where('status_id', 5)->orderBy('created_at', 'desc')->get();//CountyApproved
        $trading_movement_permits = MovementPermit::with('issuingBody')->where('issuing_body_id', 1)->where('used',false)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('user_id', $mCurrentUser->id);
        })->whereIn('type_id', [1, 2, 3])->where('status_id', 5)->orderBy('created_at', 'desc')->get();//CBKApproved
        $coffee_trading_methods = CoffeeTradingMethod::orderBy('name','asc')->get();
        $coffee_milling_classes = CoffeeMillingClass::orderBy('created_at','asc')->get();
        $buyers = User::whereIn('id', $mBuyersDealersIDs)->orderBy('name', 'asc')->get();

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'growers' => $growers,
                'coffee_harvest_seasons' => $coffee_harvest_seasons,
                'coffee_millers' => $coffee_millers,
                'processing_methods' => $processing_methods,
                'processing_types' => $processing_types,
                'coffee_milling_types' => $coffee_milling_types,
                'warehouses' => $warehouses,
                'buyers' => $buyers,
                'mill_movement_permits' => $mill_movement_permits,
                'warehouse_movement_permits' => $warehouse_movement_permits,
                'trading_movement_permits' => $trading_movement_permits,
                'coffee_trading_methods' => $coffee_trading_methods,
                'coffee_milling_classes' => $coffee_milling_classes,
            ]
        ];
        return response($response, 200);
    }


    /**
     * filterFactoriesItem
     */
    public function filterFactoriesItem(string $grower_id)
    {
        $factories = User::where('role_id', 11)->where('grower_id', $grower_id)->orderBy('name','asc')->get();
        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'factories' => $factories,
            ]
        ];
        return response($response, 200);
    }

    /**
     * filterDeliveriesAndBatchesItem
     */
    public function filterDeliveriesAndBatchesItem(Request $request)
    {
        $fields = $request->validate([
            'factory_id' => 'required|string',
            'aggregation_type_id' => 'required|integer'
        ]);

        $mCurrentUser = auth()->user();
        $factoryId = $fields['factory_id'];
        $aggregationTypeId = $fields['aggregation_type_id'];

        $coffee_deliveries = null;
        $coffee_batches = null;
        if($aggregationTypeId==1){
            $coffee_deliveries = CoffeeDelivery::with(['coffeeForm','coffeeSpecies'])->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser){
                $query->where('grower_id', $mCurrentUser->id);
            })->where('factory_id', $factoryId)->where('batch_id', null)->orderBy('created_at', 'desc')->get();
        }else{//Aggregation
            $coffee_batches = CoffeeBatch::with('coffeeForm','coffeeSpecies')->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser){
                $query->where('grower_id', $mCurrentUser->id);
            })->where('stage_id', 1)->where('status_id', 1)->where('parent_batch_id', null)->orderBy('created_at', 'desc')->get();
        }

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'coffee_deliveries' => $coffee_deliveries,
                'coffee_batches' => $coffee_batches,
            ]
        ];
        return response($response, 200);
    }
    /**
     * filterCoffeeMarketDestinationsItem
     */
    public function filterCoffeeMarketDestinationsItem(string $trading_method_id)
    {
        return CoffeeMarketDestination::where('trading_method_id', $trading_method_id)->orderBy('name','asc')->get();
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
        $item = Traceability::with([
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


}
