<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->enum('visit_type', ['physique','virtuelle','video_diaspora']);
            $table->dateTime('preferred_date');
            $table->dateTime('confirmed_date')->nullable();
            $table->enum('status', ['pending','confirmed','rejected','completed','cancelled'])->default('pending');
            $table->text('message')->nullable();
            $table->text('seller_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_requests');
    }
};
