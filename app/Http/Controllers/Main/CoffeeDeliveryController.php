<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use App\Models\User;
use App\Models\Main\CoffeeDelivery;
use App\Models\Main\CoffeePlot;
use App\Models\Main\UserDealershipService;
use App\Models\Settings\CoffeeSpecies;
use App\Models\Settings\CoffeeForm;

class CoffeeDeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return CoffeeDelivery::with(['user','coffeeForm'])->orderBy('created_at', 'desc')->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'user_id' => 'required|string',
            'farmer_id' => 'required|string',
            // 'plot_id' => 'required|string',
            // 'cooperative_society_id' => 'required|string',
            // 'collection_centre_id' => 'required|string',
            'delivery_date' => 'required|date|before_or_equal:today',
            // 'quantity' => 'required|numeric',
            'deliveries' => 'nullable|string',
        ]);

        $mCurrentUser = auth()->user();

        // items
        $items = json_decode($fields['deliveries'],true);
        if (!empty($items) && is_array($items)){
            foreach($items as $key => $value){
                // WithSoftDelete
                $nextNumber = CoffeeDelivery::withTrashed()->count()+1;
                $mDeliveryNumber = 'DLV-'.date('Y').'-'.$nextNumber;
                $mItem = CoffeeDelivery::create([
                    'delivery_number' => $mDeliveryNumber,
                    'user_id' => $fields['user_id'],
                    'farmer_id' => $fields['farmer_id'],
                    'plot_id' => $value['plot_id'],
                    'coffee_form_id' => CoffeeForm::where('name', $value['coffee_form'])->first()->id,
                    'delivery_date' => $fields['delivery_date'],
                    'quantity' => $value['quantity'],
                    'recorded_by' => $mCurrentUser->id
                ]);
            }
        }

        $response = [
            'status' => 'success',
            'message' => 'Delivery captured successfully',
        ];
        return response($response, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return CoffeeDelivery::with('user','farmer','coffeeForm','plot','lot')->find($id);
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

        $item = CoffeeDelivery::where('id', $id)->update([
            'id' => $fields['id'],
            'name' => $fields['name'],
            'type_id' => $fields['type_id'],
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Delivery updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = CoffeeDelivery::find($id);
        $item->delete();

        $response = [
            'message' => 'Delivery removed successfully',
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
        $items = CoffeeDelivery::with(['user'])->when($mCurrentUser->role?->type_id != 1, fn($q) =>
                $q->where('user_id', $mCurrentUser->id)
            )->where(function($query) use($term){
            $query->where('delivery_number','LIKE','%'.$term.'%');
            $query->orWhere('harvest_date','LIKE','%'.$term.'%');
            $query->orWhere('harvest_season','LIKE','%'.$term.'%');
            $query->orWhere('number_of_bags','LIKE','%'.$term.'%');
            $query->orWhere('quantity','LIKE','%'.$term.'%');
            $query->orWhere('price_per_kg','LIKE','%'.$term.'%');
            $query->orWhereHas('user', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('alias', 'LIKE', '%' . $term . '%');
                });
            });
        })->get();

        $response = [
            'status' => 'success',
            'message' => 'Deliveries search complete',
            'data' => $items
        ];

        return response($response, 200);
    }

    /**
     * unpaginatedItems
     */
    public function unpaginatedItems()
    {
        $coffee_plots = CoffeePlot::with(['coffeeSpecies'])->orderBy('id', 'asc')->get();
        $coffee_species = CoffeeSpecies::orderBy('id', 'asc')->get();
        $coffee_forms = CoffeeForm::where('id','!=',5)->orderBy('id', 'asc')->get();

        $mCurrentUser=auth()->user();
        $mDealersIDs=UserDealershipService::where('status_id', 1)->pluck('user_id');
        $growers = User::where('role_id', 34)->when($mCurrentUser->role_id==1, function($query) {
            $mGrowersIDs = UserDealershipService::where('status_id', 2)->where('category_id', 2)->pluck('user_id');
            $query->whereIn('id', $mGrowersIDs);
        })->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $mGrowersIDs = UserDealershipService::where('status_id', 2)->where('category_id', 2)->pluck('user_id');
            $query->whereIn('id', $mGrowersIDs)->where('id', $mCurrentUser->id);
        })->orderBy('name', 'asc')->get();

        $users = User::where('role_id',20)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser) {
            $query->where('id', $mCurrentUser->id);
        })->orderBy('name', 'asc')->get();//Factories
        // $growers = User::orderBy('name', 'asc')->get();

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'users' => $users,
                // 'growers' => $growers,
                'coffee_plots' => $coffee_plots,
                'coffee_species' => $coffee_species,
                'coffee_forms' => $coffee_forms,
            ]
        ];
        return response($response, 200);
    }


    /**
     * filterFarmers
     */
    public function filterFarmers($id)
    {
        return User::where('factory_id', $id)->orderBy('name', 'asc')->get();
    }

    /**
     * filterFarmerPlots
     */
    public function filterFarmerPlots($farmer_id)
    {
        return CoffeePlot::where('farmer_id', $farmer_id)->orderBy('size', 'asc')->get();
    }

}
