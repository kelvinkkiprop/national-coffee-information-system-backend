<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Main\CoffeePlot;
use App\Models\Main\UserDealershipService;
use App\Models\Settings\CoffeeSpecies;
use App\Models\Others\County;
use App\Models\Others\Country;

class CoffeePlotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return CoffeePlot::with(['farmer','coffeeSpecies','riskLevel'])->orderBy('created_at', 'desc')->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'farmer_id' => 'required|string',
            'size' => 'required|numeric',
            'soil_profile' => 'nullable|string',
            'coffee_species_id' => 'required|integer',
            'cooperative_society_id' => 'nullable|string',
            'country_id' => 'required|integer',
            'county_id' => 'required|integer',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'geo_json_geometry' => 'nullable|string',
        ]);

        $item = CoffeePlot::create([
            'farmer_id' => $fields['farmer_id'],
            'size' => $fields['size'],
            'soil_profile' => $fields['soil_profile'],
            'coffee_species_id' => $fields['coffee_species_id'],
            'cooperative_society_id' => $fields['cooperative_society_id'],
            'country_id' => $fields['country_id'],
            'county_id' => $fields['county_id'],
            'latitude' => $fields['latitude'],
            'longitude' => $fields['longitude'],
            'greater_than_4ha' => $fields['size']>4 ? true : false,
            'geo_json_geometry' => $fields['geo_json_geometry'],
            // 'geo_json_geometry' => json_encode($fields['geo_json_geometry']),
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Plot created successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return CoffeePlot::with(['farmer','riskLevel'])->find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $fields = $request->validate([
            'farmer_id' => 'required|string',
            'size' => 'required|numeric',
            'soil_profile' => 'nullable|string',
            'coffee_species_id' => 'required|integer',
            'cooperative_society_id' => 'nullable|string',
            'country_id' => 'required|integer',
            'county_id' => 'required|integer',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'geo_json_geometry' => 'nullable|string',
        ]);

        $item = CoffeePlot::where('id', $id)->update([
            'farmer_id' => $fields['farmer_id'],
            'size' => $fields['size'],
            'soil_profile' => $fields['soil_profile'],
            'coffee_species_id' => $fields['coffee_species_id'],
            'cooperative_society_id' => $fields['cooperative_society_id'],
            'country_id' => $fields['country_id'],
            'county_id' => $fields['county_id'],
            'latitude' => $fields['latitude'],
            'longitude' => $fields['longitude'],
            'greater_than_4ha' => $fields['size']>4 ? true : false,
            'geo_json_geometry' => $fields['geo_json_geometry'],
            // 'geo_json_geometry' => json_encode($fields['geo_json_geometry']),
        ]);

        $response = [
            'status' => 'success',
            'message' => 'Plot updated successfully',
            'data' => $item
        ];
        return response($response, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = CoffeePlot::find($id);
        $item->delete();

        $response = [
            'message' => 'Plot removed successfully',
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
        $items = CoffeePlot::with(['farmer','coffeeSpecies','riskLevel'])->when($mCurrentUser->role?->type_id != 1, fn($q) =>
                $q->where('user_id', $mCurrentUser->id)
            )->where(function($query) use($term){
            $query->where('size','LIKE','%'.$term.'%');
            $query->orWhere('tree_count','LIKE','%'.$term.'%');
            $query->orWhere('object_id','LIKE','%'.$term.'%');
            $query->orWhereHas('farmer', function($q) use ($term) {
                $q->where(function($q) use ($term) {
                    $q->where('name', 'LIKE', '%' . $term . '%');
                    $q->orWhere('email', 'LIKE', '%' . $term . '%');
                });
            });
        })->get();

        $response = [
            'status' => 'success',
            'message' => 'Plots search complete',
            'data' => $items
        ];

        return response($response, 200);
    }

    /**
     * unpaginatedItems
     */
    public function unpaginatedItems()
    {
        // $coffee_plots = CoffeePlot::orderBy('id', 'asc')->limit(2)->get();
        $coffee_plots = CoffeePlot::with(['farmer','riskLevel','coffeeSpecies'])->get();
        $users = User::orderBy('name', 'asc')->get();
        $coffee_species = CoffeeSpecies::orderBy('id', 'asc')->get();
        $counties = County::orderBy('id', 'asc')->get();
        $countries = Country::where('id',110)->orderBy('id', 'asc')->get();//Kenya
        $cooperative_societies = User::whereIn('id', function ($query) {
            $query->select('user_id')->from('user_dealership_services')->where('category_id', 13);
        })->orderBy('name', 'asc')->get();

        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => [
                'coffee_plots' => $coffee_plots,
                'users' => $users,
                'coffee_species' => $coffee_species,
                'counties' => $counties,
                'cooperative_societies' => $cooperative_societies,
                'countries' => $countries,
            ]
        ];
        return response($response, 200);
    }





    /**
     * syncGisCoffeePlotItems
     */
    public function syncGisCoffeePlotItems(Request $request)
    {
        $fields = $request->validate([
            'category_id' => 'required|integer',
            'data_source_id' => 'required|integer',
        ]);
        $mCategoryId = $fields['category_id'];
        $mDataSourceId = $fields['data_source_id'];

        $mToken = $this->authGIS();
        if(!$mToken){
            $response = [
                'status' => 'failed',
                'message' => 'Failed to generate token',
            ];
            return response($response, 200);
        }
        // $response = [
        //     'status' => 'failed',
        //     'message' => 'Token generated successfully!',
        //     'data' => $mToken,
        // ];
        // return response($response, 201);

        // TODO
        // CoffeePlot::truncate();
        // CoffeePlot::where('data_source_id', $mDataSourceId)->where('greater_than_4ha',$mCategoryId)->delete();
        $base_url = config('app.ARC_GIS.base_url');
        $url=null;
        $batchSize = 2000;
        $lastObjectId = 0;
        if($mDataSourceId==1){//GPS Surveys
            if($mCategoryId==1){//GreaterThan4ha
                $url=$base_url."/server/rest/services/Kenya_Coffee_Geospatial_Data_Map/MapServer/4/query"; //LessThan4H
            }else{//LessThan4ha
                $url=$base_url."/server/rest/services/Kenya_Coffee_Geospatial_Data_Map/MapServer/5/query"; //GreaterThan4H
            }
        }elseif($mDataSourceId==2){//Remote Sensing
            if($mCategoryId==1){
                $url=$base_url."/server/rest/services/Kenya_Coffee_Geospatial_Data_Map/MapServer/9/query"; //Geodatabase
            }else{//LessThan4ha
                $url=$base_url."/server/rest/services/Kenya_Coffee_Geospatial_Data_Map/MapServer/10/query"; //Centroids
            }
        }else{
            $response = [
                'status' => 'failed',
                'message' => 'Unknown data source',
            ];
            return response($response, 201);
        }

        // // Get
        // $response = Http::withOptions([
        //     'verify' => false,
        // ])->accept('application/json')->get($url, [
        //     'where'    => 'OBJECTID>0',
        //     'f'        => 'json',
        //     'outFields'=> '*',
        //     'resultRecordCount' => $batchSize,
        //     'token'    => $mToken,
        //     'orderByFields' => 'OBJECTID ASC',
        // ]);
        // // return $response;
        // $mData = $response->json();
        // $mFeatures=$mData['features'];


        // PaginationLoop
        $mAllFeatures = [];
        do {
            $params = [
                'where' => "OBJECTID > {$lastObjectId}",
                'outFields' => '*',
                'returnGeometry' => 'true',
                'f' => 'json',
                'token' => $mToken,
                'resultRecordCount' => $batchSize,
                'orderByFields' => 'OBJECTID ASC',
            ];
            $response = Http::timeout(300)->retry(3, 2000)->get($url, $params);
            $response->throw();
            $data = $response->json();
            // Check ArcGIS errors
            if(isset($data['error'])){
                throw new \Exception($data['error']['message'] ?? 'ArcGIS API request failed');
            }
            $features = $data['features'] ?? [];
            if (empty($features)) {
                break;
            }
            foreach ($features as $feature) {
                $mAllFeatures[] = $feature;
                $objectId = $feature['attributes']['OBJECTID'] ?? null;
                if ($objectId !== null) {
                    $lastObjectId = max($lastObjectId, (int) $objectId);
                }
            }
            Log::info('Coffee GIS import progress', [
                'total_fetched' => count($mAllFeatures),
                'last_object_id' => $lastObjectId,
                'exceeded_transfer_limit' => $data['exceededTransferLimit'] ?? false,
            ]);
            // Stop if the server confirms that there are no more records.
            if (empty($data['exceededTransferLimit']) && count($features) < $batchSize) {
                break;
            }
        } while (true);
        // All features retrieved
        // return $mAllFeatures;

        $mRows=[];
        $mRandomPassword = Hash::make('NCIS@123');
        foreach($mAllFeatures as $mFeature) {
            $mAttributes = $mFeature['attributes'];
            // $mGeometry   = $mFeature['geometry'];
            // return $mGeometry['rings'][0];
            // $mRings = $mGeometry['rings'][0];
            $mGeometry = $mFeature['geometry'] ?? null;
            // Skip if geometry is missing or null
            if(empty($mGeometry)) {
                continue;
            }

            $objectId = $mAttributes['OBJECTID'];
            $mGeoJsonGeometry = null;
            if(isset($mGeometry['rings'])) {
                // Polygon
                $mGeoJsonGeometry = [
                    'type' => 'Polygon',
                    'coordinates' => $mGeometry['rings'],
                ];
            }elseif(isset($mGeometry['x'], $mGeometry['y'])) {
                // Point
                $mGeoJsonGeometry = [
                    'type' => 'Point',
                    'coordinates' => [
                        $mGeometry['x'],
                        $mGeometry['y'],
                    ],
                ];
            }else{
                // Unsupported_geometry
                continue;
            }

            $mRows[] = [
                // Common
                'object_id' => $mAttributes['OBJECTID'],
                'farm_id' => $mAttributes['fid'],
                'data_source_id' => $mDataSourceId,
                'risk_level_id' => $mAttributes['risk_score'] ?? 1,
                'geo_json_geometry' => json_encode($mGeoJsonGeometry),
                // 'latitude' => $mAttributes['latitude'] ?? null,
                // 'longitude' => $mAttributes['longitude'] ?? null,
                //Other
                'farmer_id' => $mAttributes['uuid'] ?? null,
                'size' => $mAttributes['area_ha'] ??  null,
                'tree_count' => $mAttributes['TreeCount'] ??  null,
                'county_name' => $mDataSourceId==1 ? ($mAttributes['County'] ?? null) : ($mAttributes['county'] ?? null),
                'sub_county_name' => $mAttributes['Subcounty'] ?? null,
                'ward_name' => $mAttributes['Ward'] ?? null,
                'grower_type' => $mDataSourceId==1 ? ($mAttributes['GrowerType'] ?? null) : ($mAttributes['grower_typ'] ?? null),
                'farmer_name' => $mDataSourceId==1 ? ($mAttributes['FarmerName'] ?? null) : ($mAttributes['grower_nam'] ?? null),
                'farmer_id_number' => $mAttributes['FarmerIdNumber'] ?? null,
                'farmer_phone_number' => $mAttributes['FarmerPhoneNumber'] ?? null,
                'farmer_gender' => $mAttributes['FarmerGender'] ?? null,
                'society_name' => $mDataSourceId==1 ? ($mAttributes['SocietyName'] ?? null) : ($mAttributes['near_soc'] ?? null),
                'factory_name' => $mAttributes['Factory'] ?? null,
                'grower_code' => $mDataSourceId==1 ? ($mAttributes['GrowerCode'] ?? null) : ($mAttributes['grower_cod'] ?? null),

                'estate_name' => $mAttributes['EstateName'] ?? null,
                'estate_code' => $mAttributes['EstateCode'] ?? null,
            ];
        }

        if(!empty($mRows)){
            foreach($mRows as $mRow){
                // Farmer
                $mFarmer=null;
                if($mDataSourceId==1){//GPS_Surveys
                    // $mEmail=$mRow['farmer_id'].'@email.com';
                    // $mEmail=$mRow['farmer_id_number'].'@email.com';
                    // Check_if_ID_number_is_taken
                    $mIdNumber = trim($mRow['farmer_id_number'] ?? '');
                    $mDuplicateIdNumber = !empty($mIdNumber) && User::where('id_number', $mIdNumber)->where('id', '!=', $mRow['farmer_id'])->exists();
                    $mEmailPrefix = (empty($mIdNumber) || $mDuplicateIdNumber) ? $mRow['farmer_id'] : $mIdNumber;
                    $mEmail = $mEmailPrefix.'@email.com';
                    $mDuplicateEmail = User::where('email', $mEmail)->where('id', '!=', $mRow['farmer_id'])->exists();
                    if($mDuplicateEmail) {
                        $mEmail = $mRow['farmer_id'].'@email.com';
                    }
                    $mFarmer = User::updateOrCreate([
                        'id' => $mRow['farmer_id'],
                        // 'id_number' => $mRow['farmer_id_number'],
                        // 'email' => $mEmail,
                    ],[
                        'id' => $mRow['farmer_id'],
                        'id_number' => $mRow['farmer_id_number'],
                        'name' => $mRow['farmer_name'],
                        'phone' => $mRow['farmer_phone_number'],
                        'gender_id' => $mRow['farmer_gender']==='Male' ? 1 : 2,
                        'email' => $mEmail,
                        'role_id' => 11,
                        'password' => $mRandomPassword,

                        // Also
                        'country_id' => 110, //Kenya
                        'county_name' => $mRow['county_name'],
                        'sub_county_name' => $mRow['sub_county_name'],
                        'ward_name' => $mRow['ward_name'],
                        'grower_type_id' => $mRow['grower_type']==='Society' ? 1 : 2,
                        'society_name' => $mRow['society_name'],
                        'factory_name' => $mRow['factory_name'],
                        'grower_code' => $mRow['grower_code'],
                        'estate_name' => $mRow['estate_name'],
                        'estate_code' => $mRow['estate_code'],
                    ]);
                }else{//Remote_Sensing
                    $mEmail=$mRow['farmer_name'].'@email.com';
                    $mFarmer = User::updateOrCreate([
                        'email' => $mEmail,
                    ],[
                        'name' => $mRow['farmer_name'],
                        'email' => $mEmail,
                        'role_id' => 11,
                        'password' => $mRandomPassword,

                        // Also
                        'country_id' => 110, //Kenya
                        'county_name' => $mRow['county_name'],
                        'sub_county_name' => $mRow['sub_county_name'],
                        'ward_name' => $mRow['ward_name'],
                        'grower_type_id' => $mRow['grower_type']==='Society' ? 1 : 2,
                        'society_name' => $mRow['society_name'],
                        'factory' => $mRow['factory'],
                        'grower_code' => $mRow['grower_code'],
                        'estate_name' => $mRow['estate_name'],
                        'estate_code' => $mRow['estate_code'],
                    ]);
                }

                if($mFarmer!=null){
                    // Plot
                    $item = CoffeePlot::updateOrCreate([
                        // 'farmer_id' => $mRow['farmer_id'],
                        'farmer_id' => $mFarmer->id,
                        'data_source_id' => $mRow['data_source_id'],
                        'object_id' => $mRow['object_id'],
                    ],[
                        'farm_id' => $mRow['farm_id'],
                        'size' => $mRow['size'],
                        'tree_count' => $mRow['tree_count'],
                        'risk_level_id' => $mRow['risk_level_id'],
                        'geo_json_geometry' => $mRow['geo_json_geometry'],
                    ]);
                }
            }
        }

        $response = [
            'status' => 'success',
            'message' => count($mRows).' plots synchronized successfully',
        ];
        return response($response, 201);

    }


    /**
     * authGIS
     */
    public function authGIS()
    {
        // Shared
        $base_url = config('app.ARC_GIS.base_url');
        $username = config('app.ARC_GIS.username');
        $password = config('app.ARC_GIS.password');
        $url = $base_url."/portal/sharing/rest/generateToken";

        $response = Http::withOptions([
            'verify' => false, //OnDevOnly
        ])
        ->withHeaders([
            'Content-Type' => 'application/ecmascript',
        ])
        ->asForm() // still sends body as x-www-form-urlencoded
        ->acceptJson()
        ->post($url, [
            'username'   => $username,
            'password'   => $password,
            'client'     => 'referer',
            'f'          => 'json',
            'expiration' => 60,
            'referer'    => $base_url,
        ]);

        $mData = $response->json();
        $mToken = $mData['token'];
        return $mToken;
    }

}
