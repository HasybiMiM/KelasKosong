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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'mahasiswa'])->default('mahasiswa')->after('password');
            $table->string('gedung_favorit')->nullable()->after('role');
            $table->json('ruang_favorit')->nullable()->after('gedung_favorit'); // [1, 4, 5]
            $table->enum('mode', ['web', 'pwa', 'widget'])->default('web')->after('ruang_favorit');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'gedung_favorit', 'ruang_favorit', 'mode']);
        });
    }
};
