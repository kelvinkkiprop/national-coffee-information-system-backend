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
        Schema::create('coffee_deliveries', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->string('delivery_number')->nullable();
            $table->uuid('grower_id')->nullable();
            $table->uuid('factory_id')->nullable();
            $table->uuid('farmer_id')->nullable();
            $table->uuid('plot_id')->nullable();
            $table->unsignedBigInteger('coffee_species_id')->nullable();
            $table->unsignedBigInteger('coffee_form_id')->nullable();
            $table->date('delivery_date')->nullable();
            $table->decimal('weight')->nullable();

            $table->uuid('batch_id')->nullable();
            $table->uuid('recorded_by')->nullable();
            $table->integer('status_id')->default(1);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coffee_deliveries');
    }
};
