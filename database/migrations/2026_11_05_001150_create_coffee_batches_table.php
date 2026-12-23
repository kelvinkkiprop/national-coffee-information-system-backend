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
            $table->decimal('AA_total_weight')->nullable();
            $table->decimal('AB_total_weight')->nullable();
            $table->decimal('PB_total_weight')->nullable();
            $table->decimal('MH_total_weight')->nullable();
            $table->decimal('ML_total_weight')->nullable();
            $table->decimal('NH_total_weight')->nullable();
            $table->decimal('NL_total_weight')->nullable();
            $table->decimal('RH_total_weight')->nullable();
            $table->decimal('total_weight_milled')->nullable();
            $table->decimal('AA_percentage_of_total')->nullable();
            $table->decimal('AB_percentage_of_total')->nullable();
            $table->decimal('PB_percentage_of_total')->nullable();
            $table->decimal('MH_percentage_of_total')->nullable();
            $table->decimal('ML_percentage_of_total')->nullable();
            $table->decimal('NH_percentage_of_total')->nullable();
            $table->decimal('NL_percentage_of_total')->nullable();
            $table->decimal('RH_percentage_of_total')->nullable();
            $table->decimal('total_percentage_of_total_milled')->nullable();
            $table->unsignedInteger('AA_bags')->nullable();
            $table->unsignedInteger('AB_bags')->nullable();
            $table->unsignedInteger('PB_bags')->nullable();
            $table->unsignedInteger('MH_bags')->nullable();
            $table->unsignedInteger('ML_bags')->nullable();
            $table->unsignedInteger('NH_bags')->nullable();
            $table->unsignedInteger('NL_bags')->nullable();
            $table->unsignedInteger('RH_bags')->nullable();
            $table->unsignedInteger('total_bags_milled')->nullable();
            $table->unsignedInteger('AA_pockets')->nullable();
            $table->unsignedInteger('AB_pockets')->nullable();
            $table->unsignedInteger('PB_pockets')->nullable();
            $table->unsignedInteger('MH_pockets')->nullable();
            $table->unsignedInteger('ML_pockets')->nullable();
            $table->unsignedInteger('NH_pockets')->nullable();
            $table->unsignedInteger('NL_pockets')->nullable();
            $table->unsignedInteger('RH_pockets')->nullable();
            $table->unsignedInteger('total_pockets_milled')->nullable();
            $table->string('AA_class_id')->nullable();
            $table->string('AB_class_id')->nullable();
            $table->string('PB_class_id')->nullable();
            $table->string('MH_class_id')->nullable();
            $table->string('ML_class_id')->nullable();
            $table->string('NH_class_id')->nullable();
            $table->string('NL_class_id')->nullable();
            $table->string('RH_class_id')->nullable();
            $table->boolean('bulked_milled')->nullable()->default(false);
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
            // $table->foreign('operation_id')->references('id')->on('coffee_operations')->onDelete('cascade');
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
