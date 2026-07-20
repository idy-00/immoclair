<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('body');
            $table->enum('type', [
                'clarity_update','visit_request','visit_confirmed',
                'reservation_update','document_required','document_validated',
                'property_published','property_rejected','report_update',
                'account_verified','account_rejected','general'
            ]);
            $table->morphs('notifiable');
            $table->boolean('read')->default(false);
            $table->json('data')->nullable();
            $table->string('fcm_token')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
    }
};
