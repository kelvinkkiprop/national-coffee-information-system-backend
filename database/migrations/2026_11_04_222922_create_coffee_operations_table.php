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
        Schema::create('coffee_operations', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->uuid('grower_id')->nullable();
            $table->uuid('factory_id')->nullable();
            $table->string('traceability_mark')->nullable();
            $table->string('operation_number')->unique();
            $table->unsignedBigInteger('stage_id')->default(1);
            $table->integer('coffee_form_id')->nullable();
            $table->decimal('weight')->nullable();
            // Others
            $table->text('outturn_number')->nullable();
            $table->text('bulk_outturn_number')->nullable();
            $table->text('remarks')->nullable();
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
        Schema::dropIfExists('coffee_operations');
    }
};
