<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->enum('role', ['admin', 'seller', 'buyer', 'verifier', 'partner'])->default('buyer')->after('phone');
            $table->enum('seller_type', ['promoteur', 'agence', 'particulier', 'mandataire', 'heritier'])->nullable()->after('role');
            $table->enum('status', ['pending', 'verified', 'suspended', 'rejected'])->default('pending')->after('seller_type');
            $table->boolean('phone_verified')->default(false)->after('status');
            $table->boolean('email_verified_at_flag')->default(false)->after('phone_verified');
            $table->boolean('two_factor_enabled')->default(false)->after('email_verified_at_flag');
            $table->string('avatar')->nullable()->after('two_factor_enabled');
            $table->text('bio')->nullable()->after('avatar');
            $table->string('address')->nullable()->after('bio');
            $table->string('city')->nullable()->after('address');
            $table->string('company_name')->nullable()->after('city');
            $table->string('website')->nullable()->after('company_name');
            $table->timestamp('verified_at')->nullable()->after('website');
            $table->unsignedBigInteger('verified_by')->nullable()->after('verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone','role','seller_type','status','phone_verified','email_verified_at_flag',
                'two_factor_enabled','avatar','bio','address','city','company_name','website','verified_at','verified_by']);
        });
    }
};
