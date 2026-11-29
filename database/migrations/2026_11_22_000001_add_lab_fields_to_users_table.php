<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('mahasiswa')->after('password')->index();
            $table->string('identifier', 30)->nullable()->unique()->after('role'); // NIM / NIP / ID Lab
            $table->string('phone', 20)->nullable()->after('identifier');
            $table->unsignedSmallInteger('angkatan')->nullable()->after('phone');
            $table->string('status', 20)->default('aktif')->after('angkatan'); // aktif | cuti
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'identifier', 'phone', 'angkatan', 'status']);
        });
    }
};
