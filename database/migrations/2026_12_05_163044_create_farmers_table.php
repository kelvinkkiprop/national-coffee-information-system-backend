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
        Schema::create('farmers', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->string('name')->nullable();
            $table->string('id_number')->nullable();
            $table->string('phone_number')->nullable();
            $table->integer('gender_id')->nullable();
            // Other
            $table->integer('country_id')->nullable();
            $table->string('county_name')->nullable();
            $table->string('sub_county_name')->nullable();
            $table->string('ward_name')->nullable();
            $table->string('society_name')->nullable();
            $table->string('factory_name')->nullable();
            $table->string('grower_code')->nullable();
            $table->string('estate_name')->nullable();
            $table->string('estate_code')->nullable();
            // EUDR
            $table->uuid('factory_id')->nullable();
            $table->uuid('grower_id')->nullable();
            $table->integer('grower_type_id')->nullable();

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
        Schema::dropIfExists('farmers');
    }
};
