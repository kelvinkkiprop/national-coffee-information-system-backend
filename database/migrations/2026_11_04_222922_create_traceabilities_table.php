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
        Schema::create('traceabilities', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->string('traceability_mark')->unique();
            $table->unsignedBigInteger('stage_id')->default(1);
            $table->uuid('grower_id')->nullable();
            $table->uuid('factory_id')->nullable();
            $table->unsignedInteger('coffee_species_id')->nullable();
            $table->unsignedInteger('coffee_form_id')->nullable();
            $table->decimal('weight')->nullable();
            // Others
            $table->text('outturn_number')->nullable();
            $table->text('bulk_outturn_number')->nullable();
            $table->text('remarks')->nullable();
            $table->integer('status_id')->default(1);
            $table->uuid('miller_id')->nullable();
            $table->uuid('warehouse_id')->nullable();
            $table->uuid('buyer_id')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traceabilities');
    }
};
