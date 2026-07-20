<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('property_type', [
                'terrain','parcelle_viabilisee',
                'maison','villa','appartement','logement_social',
                'bien_construction','bureau','local_commercial',
                'entrepot','programme_immobilier','bien_sensible'
            ]);
            $table->enum('seller_type', ['promoteur','agence','particulier','mandataire','heritier']);
            $table->text('description');
            $table->decimal('price', 15, 0);
            $table->decimal('advance_required', 15, 0)->nullable();
            $table->enum('payment_terms', ['comptant','echelonne','negociable'])->default('negociable');
            $table->decimal('surface_area', 10, 2)->nullable();
            $table->string('address');
            $table->string('city')->default('Dakar');
            $table->string('district')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->enum('availability', ['disponible','reserve','vendu','en_construction','en_verification','suspendu','a_risque'])->default('en_verification');
            $table->integer('clarity_score')->default(0);
            $table->enum('clarity_level', ['faible','moyen','eleve'])->default('faible');
            $table->enum('status', ['draft','pending','published','rejected','suspended'])->default('draft');
            $table->text('rejection_reason')->nullable();
            $table->text('admin_notes')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->integer('views_count')->default(0);
            $table->integer('favorites_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
