<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coffee_batches', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->uuid('grower_id')->nullable();
            // $table->uuid('factory_id')->nullable();
            $table->unsignedInteger('stage_id')->nullable();
            $table->string('batch_number')->nullable();
            // $table->uuid('operation_id')->nullable();
            $table->uuid('traceability_id')->nullable();
            $table->uuid('parent_batch_id')->nullable();
            $table->unsignedInteger('coffee_species_id')->nullable();
            $table->unsignedInteger('coffee_form_id')->nullable();
            $table->decimal('input_weight')->nullable();
            $table->decimal('output_weight')->nullable();
            // Aggregation
            $table->unsignedInteger('harvest_season_id')->nullable();
            // Processing
            $table->uuid('factory_id')->nullable();
            $table->unsignedInteger('processing_method_id')->nullable();
            $table->unsignedInteger('processing_type_id')->nullable();
            $table->unsignedInteger('parchment_1')->nullable();
            $table->unsignedInteger('parchment_2')->nullable();
            $table->unsignedInteger('parchment_3')->nullable();
            $table->unsignedInteger('parchment_light')->nullable();
            $table->unsignedInteger('naturals')->nullable();
            $table->unsignedInteger('mbuni')->nullable();
            $table->unsignedInteger('estate_cured')->nullable();
            $table->unsignedInteger('total_processed_coffee')->nullable();
            $table->decimal('moisture_content')->nullable();
            $table->dateTime('fermentation_start_date')->nullable();
            $table->dateTime('fermentation_end_date')->nullable();
            $table->dateTime('drying_start_at')->nullable();
            $table->dateTime('drying_end_at')->nullable();
            // Milling
            $table->uuid('miller_id')->nullable();
            $table->unsignedInteger('milling_type_id')->nullable();
            $table->uuid('mill_movement_permit_id')->nullable();
            $table->string('outturn_number')->nullable();
            $table->string('bulk_outturn_number')->nullable();
            $table->string('bulk_milling_consent')->nullable();

            $table->dateTime('milled_at')->nullable();
            $table->boolean('bulked_milled')->nullable()->default(false);
            // Arabica
            $table->decimal('AA_total_weight')->nullable();
            $table->decimal('AB_total_weight')->nullable();
            $table->decimal('PB_total_weight')->nullable();
            $table->decimal('C_total_weight')->nullable();
            $table->decimal('E_total_weight')->nullable();
            $table->decimal('TT_total_weight')->nullable();
            $table->decimal('T_total_weight')->nullable();
            $table->decimal('MH_total_weight')->nullable();
            $table->decimal('ML_total_weight')->nullable();
            $table->decimal('total_arabica_weight_milled')->nullable();
            $table->decimal('AA_percentage_of_total')->nullable();
            $table->decimal('AB_percentage_of_total')->nullable();
            $table->decimal('PB_percentage_of_total')->nullable();
            $table->decimal('C_percentage_of_total')->nullable();
            $table->decimal('E_percentage_of_total')->nullable();
            $table->decimal('TT_percentage_of_total')->nullable();
            $table->decimal('T_percentage_of_total')->nullable();
            $table->decimal('MH_percentage_of_total')->nullable();
            $table->decimal('ML_percentage_of_total')->nullable();
            $table->decimal('total_arabica_percentage_of_total_milled')->nullable();
            $table->unsignedInteger('AA_bags')->nullable();
            $table->unsignedInteger('AB_bags')->nullable();
            $table->unsignedInteger('PB_bags')->nullable();
            $table->unsignedInteger('C_bags')->nullable();
            $table->unsignedInteger('E_bags')->nullable();
            $table->unsignedInteger('TT_bags')->nullable();
            $table->unsignedInteger('T_bags')->nullable();
            $table->unsignedInteger('MH_bags')->nullable();
            $table->unsignedInteger('ML_bags')->nullable();
            $table->unsignedInteger('total_arabica_bags_milled')->nullable();
            $table->unsignedInteger('AA_pockets')->nullable();
            $table->unsignedInteger('AB_pockets')->nullable();
            $table->unsignedInteger('PB_pockets')->nullable();
            $table->unsignedInteger('C_pockets')->nullable();
            $table->unsignedInteger('E_pockets')->nullable();
            $table->unsignedInteger('TT_pockets')->nullable();
            $table->unsignedInteger('T_pockets')->nullable();
            $table->unsignedInteger('MH_pockets')->nullable();
            $table->unsignedInteger('ML_pockets')->nullable();
            $table->unsignedInteger('total_arabica_pockets_milled')->nullable();
            $table->unsignedInteger('AA_class_id')->nullable();
            $table->unsignedInteger('AB_class_id')->nullable();
            $table->unsignedInteger('PB_class_id')->nullable();
            $table->unsignedInteger('C_class_id')->nullable();
            $table->unsignedInteger('E_class_id')->nullable();
            $table->unsignedInteger('TT_class_id')->nullable();
            $table->unsignedInteger('T_class_id')->nullable();
            $table->unsignedInteger('MH_class_id')->nullable();
            $table->unsignedInteger('ML_class_id')->nullable();
            // Robusta
            $table->decimal('RH_total_weight')->nullable();
            $table->decimal('RL_total_weight')->nullable();
            $table->decimal('UG1_total_weight')->nullable();
            $table->decimal('UG2_total_weight')->nullable();
            $table->decimal('UG3_total_weight')->nullable();
            $table->decimal('Screen14_total_weight')->nullable();
            $table->decimal('Screen16_total_weight')->nullable();
            $table->decimal('Screen18_total_weight')->nullable();
            $table->decimal('total_robusta_weight_milled')->nullable();
            $table->decimal('RH_percentage_of_total')->nullable();
            $table->decimal('RL_percentage_of_total')->nullable();
            $table->decimal('UG1_percentage_of_total')->nullable();
            $table->decimal('UG2_percentage_of_total')->nullable();
            $table->decimal('UG3_percentage_of_total')->nullable();
            $table->decimal('Screen14_percentage_of_total')->nullable();
            $table->decimal('Screen16_percentage_of_total')->nullable();
            $table->decimal('Screen18_percentage_of_total')->nullable();
            $table->decimal('total_robusta_percentage_of_total_milled')->nullable();
            $table->decimal('RH_bags')->nullable();
            $table->decimal('RL_bags')->nullable();
            $table->decimal('UG1_bags')->nullable();
            $table->decimal('UG2_bags')->nullable();
            $table->decimal('UG3_bags')->nullable();
            $table->decimal('Screen14_bags')->nullable();
            $table->decimal('Screen16_bags')->nullable();
            $table->decimal('Screen18_bags')->nullable();
            $table->unsignedInteger('total_robusta_bags_milled')->nullable();
            $table->decimal('RH_pockets')->nullable();
            $table->decimal('RL_pockets')->nullable();
            $table->decimal('UG1_pockets')->nullable();
            $table->decimal('UG2_pockets')->nullable();
            $table->decimal('UG3_pockets')->nullable();
            $table->decimal('Screen14_pockets')->nullable();
            $table->decimal('Screen16_pockets')->nullable();
            $table->decimal('Screen18_pockets')->nullable();
            $table->unsignedInteger('total_robusta_pockets_milled')->nullable();
            $table->decimal('RH_class_id')->nullable();
            $table->decimal('RL_class_id')->nullable();
            $table->decimal('UG1_class_id')->nullable();
            $table->decimal('UG2_class_id')->nullable();
            $table->decimal('UG3_class_id')->nullable();
            $table->decimal('Screen14_class_id')->nullable();
            $table->decimal('Screen16_class_id')->nullable();
            $table->decimal('Screen18_class_id')->nullable();
            // Warehouse
            $table->uuid('warehouse_id')->nullable();
            $table->uuid('warehouse_movement_permit_id')->nullable();
            $table->decimal('warehouse_charges')->nullable();
            $table->dateTime('warehoused_at')->nullable();
            // Dispatch
            $table->unsignedInteger('trading_method_id')->nullable();
            $table->unsignedInteger('market_destination_id')->nullable();
            $table->uuid('buyer_id')->nullable();
            $table->uuid('trading_movement_permit_id')->nullable();
            $table->dateTime('dispatched_at')->nullable();
            // Others
            $table->text('remarks')->nullable();
            $table->unsignedInteger('status_id')->default(1);//1=Booked, 2=Executed

            $table->timestamps();
            $table->softDeletes();

            // Cascade
            $table->foreign('traceability_id')->references('id')->on('traceabilities')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coffee_batches');
    }
};
