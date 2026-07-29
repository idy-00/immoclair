<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->index('status');
            $table->index('city');
            $table->index('transaction_type');
            $table->index('availability');
            $table->index('clarity_level');
            $table->index('property_type');
            $table->index(['status', 'transaction_type']);
            $table->index(['status', 'city']);
            $table->index('published_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
            $table->index('status');
            $table->index(['role', 'status']);
        });

        Schema::table('app_notifications', function (Blueprint $table) {
            $table->index(['user_id', 'read']);
        });

        Schema::table('visit_requests', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['city']);
            $table->dropIndex(['transaction_type']);
            $table->dropIndex(['availability']);
            $table->dropIndex(['clarity_level']);
            $table->dropIndex(['property_type']);
            $table->dropIndex(['status', 'transaction_type']);
            $table->dropIndex(['status', 'city']);
            $table->dropIndex(['published_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['status']);
            $table->dropIndex(['role', 'status']);
        });

        Schema::table('app_notifications', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'read']);
        });

        Schema::table('visit_requests', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};
