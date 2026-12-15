<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Main\Farmer;
use App\Models\Settings\Role;
use App\Models\Others\UserStatus;
use App\Models\Others\Country;
use App\Models\Others\Region;
use App\Models\Others\County;
use App\Models\Others\SubCounty;
use App\Models\Others\Ward;
use App\Models\Others\LegalStatus;
// Notifications
use Illuminate\Support\Facades\Mail;
use App\Mail\AlertMail;
// import
use App\Imports\ImportRegisteredFarmer;
use Maatwebsite\Excel\Facades\Excel;
// use Maatwebsite\Excel\Excel;
// import
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class FarmerController extends Controller implements HasMiddleware
{

    /**
     * middleware
     */
    public static function middleware(): array
    {
        return [
            'adminonly',
        ];
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Farmer::with(['county','subCounty','ward'])->orderBy('name', 'asc')->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:farmers',
            'role_id' => 'required|integer',
        ]);

        $item = Farmer::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'role_id' => $fields['role_id'],
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Farmer created successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Farmer::with(['grower','growerType','county','subCounty','ward'])->find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $fields = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|unique:farmers,email,'.$id,
            'role_id' => 'required|integer',
        ]);

        $item = Farmer::where('id', $id)->update([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'role_id' => $fields['role_id'],
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Farmer updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Farmer::find($id);
        $item->delete();

        $response = [
            'message' => 'Farmer removed successfully',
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

        $term = $fields['search_term'];
        $items = Farmer::with(['county','subCounty','ward','grower','growerType'])->where(function($query) use($term){
            $query->where('name','LIKE','%'.$term.'%');
            $query->orWhere('id_number','LIKE','%'.$term.'%');
            $query->orWhere('society_name','LIKE','%'.$term.'%');
            $query->orWhere('factory_name','LIKE','%'.$term.'%');
            $query->orWhereHas('grower', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    // $q->orWhere('alias', 'LIKE', '%' . $term . '%');
                });
            });
            $query->orWhereHas('growerType', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    // $q->orWhere('alias', 'LIKE', '%' . $term . '%');
                });
            });
        })->get();

        $response = [
            'status' => 'success',
            'message' => 'Users search complete',
            'data' => $items
        ];

        return response($response, 200);
    }

    /**
     * unpaginatedItems
     */
    public function unpaginatedItems()
    {
        $countries = Country::orderBy('id', 'asc')->get();
        $regions = Region::orderBy('id', 'asc')->get();
        $counties = County::orderBy('id', 'asc')->get();
        $sub_counties = SubCounty::orderBy('id', 'asc')->get();
        $wards = Ward::orderBy('id', 'asc')->get();

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'countries' => $countries,
                'counties' => $counties,
                'regions' => $regions,
                'sub_counties' => $sub_counties,
                'wards' => $wards,
            ]
        ];
        return response($response, 200);
    }


    /**
     * importFarmerItems
     */
    public function importFarmerItems(Request $request)
    {

        $fields = $request->validate([
            'attachment' => 'required|mimes:xlsx,csv,xls'
        ]);

        // // import
        $file = $request['attachment'];
        // // Excel::import(new ImportRegisteredFarmer, $file);
        // $file = $request->file('attachment');
        // Excel::import(new ImportRegisteredFarmer(), $file);

        // $response = [
        //     'status' => 'success',
        //     'message' => 'Registered farmers imported successfully',
        // ];
        // return response($response, 201);

        $path = $file->store('imports', 'local');
        Excel::queueImport(new ImportRegisteredFarmer(), $path, 'local')->allOnQueue('imports');
        // Excel::import(new ImportRegisteredFarmer(), $path, 'local', \Maatwebsite\Excel\Excel::XLSX )->allOnQueue('imports');

        $response = [
            'status' => 'success',
            'message' => 'Farmer data has been queued successfully for import',
            'data' => null
        ];
        return response($response, 201);
    }

}
