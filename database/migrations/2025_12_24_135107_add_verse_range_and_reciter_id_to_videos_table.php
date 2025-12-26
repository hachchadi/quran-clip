<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->foreignId('reciter_id')->after('background_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('start_ayah')->after('reciter_id')->default(1);
            $table->integer('end_ayah')->after('start_ayah')->default(1);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn(['reciter_id', 'start_ayah', 'end_ayah']);
        });
    }

};
