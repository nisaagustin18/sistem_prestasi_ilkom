<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // akun lama dan akun buatan admin otomatis aktif
        Schema::table('users', fn (Blueprint $table) => $table->boolean('aktif')->default(true));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('aktif'));
    }
};