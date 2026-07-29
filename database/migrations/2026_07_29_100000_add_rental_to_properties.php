<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->enum('transaction_type', ['vente', 'location', 'vente_location'])->default('vente')->after('seller_type');
            $table->decimal('monthly_rent', 12, 0)->nullable()->after('price');
            $table->boolean('charges_included')->default(false)->after('monthly_rent');
            $table->text('charges_detail')->nullable()->after('charges_included');
            $table->integer('deposit_months')->nullable()->after('charges_detail');
            $table->integer('lease_duration_months')->default(12)->after('deposit_months');
            $table->boolean('furnished')->default(false)->after('lease_duration_months');
            $table->date('available_from')->nullable()->after('furnished');
            $table->enum('tenant_type_preferred', ['any', 'particulier', 'entreprise', 'etudiant'])->default('any')->after('available_from');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'transaction_type',
                'monthly_rent',
                'charges_included',
                'charges_detail',
                'deposit_months',
                'lease_duration_months',
                'furnished',
                'available_from',
                'tenant_type_preferred',
            ]);
        });
    }
};
