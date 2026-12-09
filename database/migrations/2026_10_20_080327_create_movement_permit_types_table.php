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
        Schema::create('movement_permit_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('issuing_body_id')->nullable();
            $table->string('name')->nullable();
            $table->string('alias')->nullable();
            $table->string('index_number_prefix')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movement_permit_types');
    }
};
