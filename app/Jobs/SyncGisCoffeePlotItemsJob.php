<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
// Add
use App\Models\Main\Farmer;
use App\Models\Main\CoffeePlot;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;


class SyncGisCoffeePlotItemsJob implements ShouldQueue
{
    use Queueable, Dispatchable, InteractsWithQueue, SerializesModels;

    // variables
    public int $timeout = 300;
    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $mUrl,
        public string $mToken,
        public int $mCategoryId,
        public int $mDataSourceId,
        public int $mLastObjectId = 0
    )
    {
        // Add
        $this->onQueue('gis-import');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
       $mBatchSize = 2000;
        // Fetch only the next batch.
        $mResponse = Http::timeout(180)->retry(3, 2000)->get($this->mUrl, [
                'where' => "OBJECTID > {$this->mLastObjectId}",
                'outFields' => '*',
                'returnGeometry' => 'true',
                'f' => 'json',
                'token' => $this->mToken,
                'resultRecordCount' => $mBatchSize,
                'orderByFields' => 'OBJECTID ASC',
            ]);
        $mResponse->throw();
        $data = $mResponse->json();
        if (isset($data['error'])) {
            throw new \Exception(
                $data['error']['message'] ?? 'ArcGIS API request failed'
            );
        }

        $mFeatures = $data['features'] ?? [];
        if (empty($mFeatures)) {
            Log::info('Coffee GIS import completed', [
                'data_source_id' => $this->mDataSourceId,
                'category_id' => $this->mCategoryId,
                'last_object_id' => $this->mLastObjectId,
            ]);
            return;
        }

        $mLastObjectId = $this->mLastObjectId;
        $mProcessed = 0;
        $mSkipped = 0;
        foreach ($mFeatures as $feature) {
            $mAttributes = $feature['attributes'] ?? [];
            $mGeometry = $feature['geometry'] ?? null;
            $mObjectId = $mAttributes['OBJECTID'] ?? null;
            if($mObjectId !== null) {
                $mLastObjectId = max($mLastObjectId, (int)$mObjectId);
            }
            // Skip missing geometry.
            if (empty($mGeometry)) {
                $mSkipped++;
                continue;
            }

            // Convert ArcGIS geometry to GeoJSON.
            $mGeoJsonGeometry = null;
            if(isset($mGeometry['rings'])) {
                $mGeoJsonGeometry = [
                    'type' => 'Polygon',
                    'coordinates' => $mGeometry['rings'],
                ];
            }elseif(isset($mGeometry['x'], $mGeometry['y'])) {
                $mGeoJsonGeometry = [
                    'type' => 'Point',
                    'coordinates' => [
                        $mGeometry['x'],
                        $mGeometry['y'],
                    ],
                ];
            }else{
                $mSkipped++;
                continue;
            }

            // Map attributes.
            $mRow = [
                'uuid' => $mAttributes['uuid'] ?? null,
                'object_id' => $mObjectId,
                'source_fid' => $mAttributes['source_fid'] ?? null,
                'data_source_id' => $this->mDataSourceId,
                'risk_level_id' => $mAttributes['risk_score'] ?? 5,
                'geo_json_geometry' => json_encode($mGeoJsonGeometry),
                'latitude' => $mAttributes['latitude'] ?? null,
                'longitude' => $mAttributes['longitude'] ?? null,
                // Profile
                'farmer_uuid' => $mAttributes['farmer_uuid'] ?? null,
                'size' => $mAttributes['area_ha'] ?? null,
                'tree_count' => $mAttributes['TreeCount'] ?? null,
                'county_name' => $this->mDataSourceId == 1 ? ($mAttributes['County'] ?? null) : ($mAttributes['county'] ?? null),
                'sub_county_name' => $mAttributes['Subcounty'] ?? null,
                'ward_name' => $mAttributes['Ward'] ?? null,
                'grower_type' => $this->mDataSourceId == 1 ? ($mAttributes['GrowerType'] ?? null) : ($mAttributes['grower_typ'] ?? null),
                'name' => $this->mDataSourceId == 1 ? ($mAttributes['FarmerName'] ?? $mAttributes['respondent_name'] ?? null) : ($mAttributes['grower_nam'] ?? null),
                'id_number' => $mAttributes['FarmerIdNumber'] ?? null,
                'phone_number' => $mAttributes['FarmerPhoneNumber'] ?? null,
                'gender' => $mAttributes['FarmerGender'] ?? null,
                'society_name' => $this->mDataSourceId == 1 ? ($mAttributes['SocietyName'] ?? null) : ($mAttributes['near_soc'] ?? null),
                'factory_name' => $mAttributes['Factory'] ?? null,
                'grower_code' => $this->mDataSourceId == 1 ? ($mAttributes['GrowerCode'] ?? null) : ($mAttributes['grower_cod'] ?? null),
                'estate_name' => $mAttributes['EstateName'] ?? null,
                'estate_code' => $mAttributes['EstateCode'] ?? null,
                // Others
                'kobo_uuid' => $mAttributes['kobo_uuid'] ?? null,
                'plot_uuid' => $mAttributes['plot_uuid'] ?? null,
                'uuid_original' => $mAttributes['uuid_original'] ?? null,
            ];
            // Skip invalid plot records.
            if(empty($mRow['uuid']) || empty($mRow['object_id'])) {
                $mSkipped++;
                continue;
            }

            // Farmer synchronization.
            $mFarmer = null;
            if($this->mDataSourceId == 1 && !empty($mRow['farmer_uuid']) && !empty($mRow['name'])){
                $mFarmer = Farmer::updateOrCreate([
                    'id' => $mRow['farmer_uuid'],
                ], [
                    'id' => $mRow['farmer_uuid'],
                    'name' => Str::title($mRow['name']),
                    'id_number' => $mRow['id_number'],
                    'phone_number' => $mRow['phone_number'],
                    'gender_id' => $mRow['gender'] == 'Male' ? 1 : 2,
                    // Also
                    'country_id' => 110,
                    'county_name' => $mRow['county_name'],
                    'sub_county_name' => $mRow['sub_county_name'],
                    'ward_name' => $mRow['ward_name'],
                    'grower_type_id' => $mRow['grower_type'] == 'Society' ? 1 : 2,
                    'society_name' => $mRow['society_name'],
                    'factory_name' => $mRow['factory_name'],
                    'grower_code' => $mRow['grower_code'],
                    'estate_name' => $mRow['estate_name'],
                    'estate_code' => $mRow['estate_code'],
                ]);
            }else{
                // Remote Sensing farmer synchronization.
                if (empty($mRow['name'])) {
                    $mSkipped++;
                    continue;
                }
                $mFarmer = Farmer::updateOrCreate([
                    'name' => $mRow['name'],
                ], [
                    'name' => $mRow['name'],
                    'country_id' => 110,
                    'county_name' => $mRow['county_name'],
                    'sub_county_name' => $mRow['sub_county_name'],
                    'ward_name' => $mRow['ward_name'],
                    'grower_type_id' => $mRow['grower_type'] == 'Society' ? 1 : 2,
                    'society_name' => $mRow['society_name'],
                    'factory_name' => $mRow['factory_name'],
                    'grower_code' => $mRow['grower_code'],
                    'estate_name' => $mRow['estate_name'],
                    'estate_code' => $mRow['estate_code'],
                ]);
            }

            // CoffeePlotSynchronization.
            if($mFarmer !== null) {
                CoffeePlot::updateOrCreate([
                    'id' => $mRow['uuid'],
                ], [
                    'farmer_id' => $mFarmer->id,
                    'data_source_id' => $mRow['data_source_id'],
                    'object_id' => $mRow['object_id'],
                    'size' => $mRow['size'],
                    'tree_count' => $mRow['tree_count'],
                    'risk_level_id' => $mRow['risk_level_id'],
                    'geo_json_geometry' => $mRow['geo_json_geometry'],
                ]);
                $mProcessed++;
            }
        }

        // Logs
        Log::info('Coffee GIS import progress', [
            'data_source_id' => $this->mDataSourceId,
            'category_id' => $this->mCategoryId,
            'batch_fetched' => count($mFeatures),
            'batch_processed' => $mProcessed,
            'batch_skipped' => $mSkipped,
            'last_object_id' => $mLastObjectId,
            'exceeded_transfer_limit' => $data['exceededTransferLimit'] ?? false,
        ]);

        // Queue the next batch.
        if($mLastObjectId > $this->mLastObjectId) {
            self::dispatch(
                $this->mUrl,
                $this->mToken,
                $this->mCategoryId,
                $this->mDataSourceId,
                $mLastObjectId
            )->onQueue('gis-import');
        }
    }

    /**
     * failed
     */
    public function failed(Throwable $exception): void
    {
        Log::error('Coffee GIS import failed', [
            'data_source_id' => $this->mDataSourceId,
            'category_id' => $this->mCategoryId,
            'last_object_id' => $this->mLastObjectId,
            'error' => $exception->getMessage(),
        ]);
    }
}
