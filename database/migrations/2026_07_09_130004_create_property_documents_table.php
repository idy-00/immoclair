<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('doc_type', [
                'titre_foncier','bail','nicad','plan_cadastral',
                'autorisation_construire','autorisation_vendre',
                'mandat_vente','procuration','piece_identite_proprietaire',
                'certificat_heredite','acte_notoriete','compromis_vente',
                'permis_construire','attestation_conformite','other'
            ]);
            $table->string('file_path');
            $table->string('original_name');
            $table->boolean('is_sensitive')->default(true);
            $table->enum('status', ['pending','approved','rejected','complement_requested'])->default('pending');
            $table->text('verifier_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_documents');
    }
};
