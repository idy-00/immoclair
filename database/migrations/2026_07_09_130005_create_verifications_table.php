<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('verifier_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['pending','in_progress','approved','rejected','complement_needed'])->default('pending');
            // Scoring criteria (each 0-1)
            $table->boolean('has_titre_foncier')->default(false);
            $table->boolean('has_cadastral_plan')->default(false);
            $table->boolean('has_owner_id')->default(false);
            $table->boolean('has_valid_mandat')->default(false);
            $table->boolean('has_no_mortgage')->default(false);
            $table->boolean('has_building_permit')->default(false);
            $table->boolean('seller_identity_verified')->default(false);
            $table->boolean('no_dispute_found')->default(false);
            $table->boolean('docs_consistent')->default(false);
            $table->boolean('location_verified')->default(false);
            // Computed
            $table->integer('score')->default(0); // 0-100
            $table->enum('level', ['faible','moyen','eleve'])->default('faible');
            $table->text('summary')->nullable();
            $table->text('internal_notes')->nullable();
            $table->json('complement_requests')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifications');
    }
};
