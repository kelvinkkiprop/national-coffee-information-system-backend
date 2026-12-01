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
        Schema::create('users', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->string('name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('id_number')->nullable();
            $table->integer('role_id')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->integer('status_id')->default(2);
            $table->integer('verification_code')->nullable();
            // OTP
            $table->string('otp_code')->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->boolean('otp_verified')->default(false);
            $table->boolean('otp_used')->default(false);
            // Profile
            $table->integer('country_id')->nullable();
            $table->integer('legal_status_id')->nullable();
            $table->string('company_registration_number')->nullable();
            $table->date('company_establishment_date')->nullable();
            $table->string('kra_pin')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('postal_address')->nullable();
            $table->integer('region_id')->nullable();
            $table->integer('county_id')->nullable();
            $table->integer('sub_county_id')->nullable();
            $table->integer('ward_id')->nullable();
            $table->string('location')->nullable();
            $table->string('sub_location')->nullable();
            $table->string('village')->nullable();
            $table->string('town')->nullable();
            $table->string('street_name')->nullable();
            $table->string('building_name')->nullable();
            $table->string('plot_number')->nullable();
            // Other
            $table->integer('gender_id')->nullable();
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
            $table->uuid('dealership_id')->nullable();
            $table->integer('dealership_registration_status_id')->default(3);

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
