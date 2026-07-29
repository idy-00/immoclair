<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('availability_new')->default('en_verification')->after('availability');
        });

        \DB::table('properties')->update(['availability_new' => \DB::raw('availability')]);

        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('availability');
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->renameColumn('availability_new', 'availability');
        });
    }

    public function down(): void
    {
    }
};
