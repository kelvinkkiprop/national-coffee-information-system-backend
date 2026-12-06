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
            $table->string('outturn_number')->nullable();
            $table->dateTime('milled_at')->nullable();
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
