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
        Schema::table('blogs', function (Blueprint $table) {
        $table->string('thumbnail')->nullable()->default("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSKmzUcaNaHi64fYhWP76xstCU6Vc9U86mn0oLKrdjK_LXaEjGEqr-L53Y&s=10");
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};