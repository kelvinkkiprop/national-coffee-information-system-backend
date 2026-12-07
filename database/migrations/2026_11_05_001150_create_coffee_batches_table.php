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
            $table->uuid('user_id')->nullable();
            $table->integer('stage_id')->nullable();
            $table->string('batch_number')->nullable();
            $table->uuid('operation_id')->nullable();
            $table->uuid('parent_batch_id')->nullable();
            $table->integer('coffee_form_id')->nullable();
            $table->decimal('input_weight')->nullable();
            $table->decimal('output_weight')->nullable();
            // Processing
            $table->uuid('factory_id')->nullable();
            $table->integer('processing_method_id')->nullable();
            $table->integer('processing_type_id')->nullable();
            $table->unsignedInteger('parchment_1')->nullable();
            $table->unsignedInteger('parchment_2')->nullable();
            $table->unsignedInteger('parchment_3')->nullable();
            $table->unsignedInteger('parchment_light')->nullable();
            $table->unsignedInteger('naturals')->nullable();
            $table->unsignedInteger('mbuni')->nullable();
            $table->unsignedInteger('clean_coffee')->nullable();
            $table->unsignedInteger('total_processed_coffee')->nullable();
            $table->decimal('moisture_content')->nullable();
            $table->dateTime('processed_at')->nullable();
            // Milling
            $table->uuid('miller_id')->nullable();
            $table->unsignedInteger('milling_type_id')->nullable();
            $table->string('outturn_number')->nullable();
            $table->string('bulk_outturn_number')->nullable();
            $table->dateTime('milled_at')->nullable();
            // Grades
            $table->decimal('AA_weight')->nullable();
            $table->decimal('AB_weight')->nullable();
            $table->decimal('MH_weight')->nullable();
            $table->decimal('ML_weight')->nullable();
            $table->decimal('NH_weight')->nullable();
            $table->decimal('NL_weight')->nullable();
            $table->decimal('RH_weight')->nullable();
            $table->decimal('total_milled_weight')->nullable();
            $table->unsignedInteger('AA_bags')->nullable();
            $table->unsignedInteger('AB_bags')->nullable();
            $table->unsignedInteger('MH_bags')->nullable();
            $table->unsignedInteger('ML_bags')->nullable();
            $table->unsignedInteger('NH_bags')->nullable();
            $table->unsignedInteger('NL_bags')->nullable();
            $table->unsignedInteger('RH_bags')->nullable();
            $table->unsignedInteger('total_milled_bags')->nullable();
            $table->unsignedInteger('AA_pockets')->nullable();
            $table->unsignedInteger('AB_pockets')->nullable();
            $table->unsignedInteger('MH_pockets')->nullable();
            $table->unsignedInteger('ML_pockets')->nullable();
            $table->unsignedInteger('NH_pockets')->nullable();
            $table->unsignedInteger('NL_pockets')->nullable();
            $table->unsignedInteger('RH_pockets')->nullable();
            $table->unsignedInteger('total_milled_pockets')->nullable();
            $table->unsignedInteger('AA_total')->nullable();
            $table->unsignedInteger('AB_total')->nullable();
            $table->unsignedInteger('MH_total')->nullable();
            $table->unsignedInteger('ML_total')->nullable();
            $table->unsignedInteger('NH_total')->nullable();
            $table->unsignedInteger('NL_total')->nullable();
            $table->unsignedInteger('RH_total')->nullable();
            $table->unsignedInteger('grade_total_milled')->nullable();
            $table->decimal('AA_percentage_of_total')->nullable();
            $table->decimal('AB_percentage_of_total')->nullable();
            $table->decimal('MH_percentage_of_total')->nullable();
            $table->decimal('ML_percentage_of_total')->nullable();
            $table->decimal('NH_percentage_of_total')->nullable();
            $table->decimal('NL_percentage_of_total')->nullable();
            $table->decimal('RH_percentage_of_total')->nullable();
            $table->decimal('grade_percentage_of_total_milled')->nullable();
            $table->string('AA_class')->nullable();
            $table->string('AB_class')->nullable();
            $table->string('MH_class')->nullable();
            $table->string('ML_class')->nullable();
            $table->string('NH_class')->nullable();
            $table->string('NL_class')->nullable();
            $table->string('RH_class')->nullable();

            // Warehouse
            $table->uuid('warehouse_id')->nullable();
            $table->string('booking_slip_number')->nullable();
            $table->string('movement_permit_id')->nullable();
            $table->dateTime('warehoused_at')->nullable();
            $table->dateTime('dispatched_at')->nullable();
            // Others
            $table->text('remarks')->nullable();
            $table->integer('status_id')->default(1);

            $table->timestamps();
            $table->softDeletes();

            // Cascade
            $table->foreign('operation_id')->references('id')->on('coffee_operations')->onDelete('cascade');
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
