<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->decimal('advance_amount', 15, 0)->nullable();
            $table->enum('status', ['pending','seller_approved','admin_validated','rejected','completed','cancelled'])->default('pending');
            $table->boolean('clarity_check_passed')->default(false);
            $table->text('buyer_message')->nullable();
            $table->text('seller_response')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('seller_responded_at')->nullable();
            $table->timestamp('admin_validated_at')->nullable();
            $table->unsignedBigInteger('admin_validated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
