<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            UserSeeder::class,
            UserStatusSeeder::class,
            RoleSeeder::class,
            RoleTypeSeeder::class,
            CommitteeSeeder::class,
            CountrySeeder::class,
            RegionSeeder::class,
            CountySeeder::class,
            SubCountySeeder::class,
            WardSeeder::class,
            LegalStatusSeeder::class,
            GrowerTypeSeeder::class,
            DealershipCategorySeeder::class,
            DealerRegistrationStatusSeeder::class,
            UserDealershipServiceSeeder::class,
            PaymentStatusSeeder::class,
            MovementPermitStatusSeeder::class,
            MovementPermitTypeSeeder::class,
            CoffeeFormSeeder::class,
            CoffeeSpeciesSeeder::class,
            PlotRiskLevelSeeder::class,
            ServiceSeeder::class,
            TariffSeeder::class,
            IssuingBodySeeder::class,
            LicenseTypeSeeder::class,
            LicenseCategorySeeder::class,
            LicenseStatusSeeder::class,
            FarmerSeeder::class,
            CoffeePlotSeeder::class,
            TraceabilityStageSeeder::class,
            TraceabilityStatusSeeder::class,
            CoffeeBatchStatusSeeder::class,
            CoffeeProcessingMethodSeeder::class,
            CoffeeProcessingMethodTypeSeeder::class,
            MillingTypeSeeder::class,
            CoffeeMillingClassSeeder::class,
            CoffeeTradingMethodSeeder::class,
            CoffeeMarketDestinationSeeder::class,
            CoffeeHarvestSeasonSeeder::class,
        ]);

    }
}
