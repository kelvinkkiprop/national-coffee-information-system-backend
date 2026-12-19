<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use PDF;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Main\CoffeeDelivery;
use App\Models\Main\CoffeePlot;
use App\Models\Main\CoffeeBatch;
use App\Models\Main\CoffeeOperation;
use App\Models\Main\UserDealershipService;
use App\Models\Main\Farmer;
use App\Models\Others\CoffeeOperationStage;
use App\Models\Settings\CoffeeSpecies;
use App\Models\Settings\CoffeeForm;
use Log;

class CoffeeDeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mCurrentUser = auth()->user();
        $mCurrentUser?->load('role');
        return CoffeeDelivery::with(['grower','factory','farmer','coffeeSpecies','coffeeForm'])->when($mCurrentUser->role?->type_id != 1, fn($q) =>
          $q->where('grower_id', $mCurrentUser->id)->orWhere('factory_id', $mCurrentUser->id)
        )->orderBy('created_at', 'desc')->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'grower_id' => 'required|string',
            'factory_id' => 'required|string',
            'farmer_id' => 'required|string',
            // 'delivery_date' => 'required|date|before_or_equal:today',
            'delivery_date' => 'required|date|before_or_equal:now',
            'deliveries' => 'nullable|string',
        ]);

        $mCurrentUser = auth()->user();
        // items
        $items = json_decode($fields['deliveries'],true);
        if(!empty($items) && is_array($items)){
            foreach($items as $key => $value){
                // WithSoftDelete
                $nextNumber = CoffeeDelivery::withTrashed()->count()+1;
                $mDeliveryNumber = 'DLV-'.date('Y').'-'.$nextNumber;
                $mItem = CoffeeDelivery::create([
                    'delivery_number' => $mDeliveryNumber,
                    'grower_id' => $fields['grower_id'],
                    'factory_id' => $fields['factory_id'],
                    'farmer_id' => $fields['farmer_id'],
                    'plot_id' => $value['plot_id'],
                    'coffee_species_id' => CoffeeSpecies::where('name', $value['coffee_species'])->first()->id,
                    'coffee_form_id' => CoffeeForm::where('name', $value['coffee_form'])->first()->id,
                    'delivery_date' => $fields['delivery_date'],
                    'weight' => $value['weight'],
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
        return CoffeeDelivery::with('grower','factory','farmer', 'coffeeForm','plot','recordedBy')->find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $fields = $request->validate([
            'grower_id' => 'required|string',
            'factory_id' => 'required|string',
            'farmer_id' => 'required|string',
            'plot_id' => 'required|string',
            'coffee_species_id' => 'required|integer',
            'coffee_form_id' => 'required|integer',
            'weight' => 'required|numeric',
            // 'delivery_date' => 'required|date',
            'delivery_date' => 'required|date|before_or_equal:now',
        ]);

        $item = CoffeeDelivery::where('id', $id)->update([
            'grower_id' => $fields['grower_id'],
            'factory_id' => $fields['factory_id'],
            'farmer_id' => $fields['farmer_id'],
            'plot_id' => $fields['plot_id'],
            'coffee_species_id' => $fields['coffee_species_id'],
            'coffee_form_id' => $fields['coffee_form_id'],
            'weight' => $fields['weight'],
            'delivery_date' => $fields['delivery_date'],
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
        $items = CoffeeDelivery::with(['grower','factory','farmer','coffeeSpecies','coffeeForm'])->when($mCurrentUser->role?->type_id != 1, fn($q) =>
                $q->where('grower_id', $mCurrentUser->id)->orWhere('factory_id', $mCurrentUser->id)
            )->where(function($query) use($term){
            $query->where('delivery_number','LIKE','%'.$term.'%');
            $query->orWhere('delivery_date','LIKE','%'.$term.'%');
            $query->orWhere('weight','LIKE','%'.$term.'%');
            $query->orWhereHas('grower', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                    $q->orWhere('id_number', 'LIKE', '%' . $term . '%');
                    $q->orWhere('phone_number', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('factory', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                    $q->orWhere('id_number', 'LIKE', '%' . $term . '%');
                    $q->orWhere('phone_number', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('farmer', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                    $q->orWhere('id_number', 'LIKE', '%' . $term . '%');
                    $q->orWhere('phone_number', 'LIKE', '%' . $term . '%');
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
        $mCurrentUser=auth()->user();
        // $coffee_plots = CoffeePlot::with(['coffeeSpecies'])->orderBy('id', 'asc')->get();
        $coffee_species = CoffeeSpecies::orderBy('id', 'asc')->get();
        $coffee_forms = CoffeeForm::where('id','<',4)->orderBy('id', 'asc')->get();
        $mGrowersIDs = UserDealershipService::where('category_id', 2)->where('status_id', 2)->pluck('user_id');
        $growers = User::where('role_id', 10)->whereIn('id', $mGrowersIDs)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser){
            $query->where('id', $mCurrentUser->id);
        })->orderBy('name', 'asc')->get();
        $factories = User::where('role_id', 11)->where('status_id', 2)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser){
            $query->where('id', $mCurrentUser->id);
        })->orderBy('name', 'asc')->get();

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                // 'coffee_plots' => $coffee_plots,
                'growers' => $growers,
                'factories' => $factories,
                'coffee_species' => $coffee_species,
                'coffee_forms' => $coffee_forms,
            ]
        ];
        return response($response, 200);
    }

    /**
     * filterFactories
     */
    public function filterFactories($id)
    {
        $mCurrentUser=auth()->user();
        $factories = User::where('role_id', 11)->where('grower_id', $id)->where('status_id', 2)->when($mCurrentUser->role_id!=1, function($query) use($mCurrentUser){
            $query->where('id', $mCurrentUser->id);
        })->orderBy('name', 'asc')->get();
        return $factories;
    }

    /**
     * filterFarmers
     */
    public function filterFarmers($id)
    {
        // return Farmer::where('grower_id', $id)->orderBy('name', 'asc')->get();
        return Farmer::where('factory_id', $id)->orderBy('name', 'asc')->get();
    }

    /**
     * filterFarmerPlots
     */
    public function filterFarmerPlots($farmer_id)
    {
        return CoffeePlot::where('farmer_id', $farmer_id)->orderBy('size', 'asc')->get();
    }



    /**
     * generateReceiptPdf
     */
    public function generateReceiptPdf($id)
    {
        $item = CoffeeDelivery::with('grower','factory','farmer', 'coffeeForm','plot','recordedBy')->find($id);
        // return $item;
        // return view('prints.receipts.coffee-delivery-pdf')->with('item', $item);

        $verificationUrl = url(config('app.asset_url').'/api/verify-permit/' . $item->id);
        $qrCode = base64_encode(QrCode::format('svg')->size(150)->margin(1)->generate($verificationUrl));
        $datePrinted = Carbon::now();
        $data = [
            'title' => $item->delivery_number,
            'item' => $item,
            'qr_code' => $qrCode,
            'date_printed' => $datePrinted,
        ];
        $dompdf = PDF::loadView('prints.receipts.coffee-delivery-pdf', $data)->setPaper('a4', 'potrait');
        $name = preg_replace('/[^A-Za-z0-9_-]/','-',$item->delivery_number).'-RECEIPT';

        $dompdf->output();
        $dom_pdf = $dompdf->getDomPDF();
        return $dompdf->download($name.'.pdf');
    }

}
