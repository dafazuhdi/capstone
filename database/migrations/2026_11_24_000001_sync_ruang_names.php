<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kelas')) {
            DB::table('kelas')->where('ruang', 'Lab 1')->update(['ruang' => 'Lab Teknologi Informasi']);
            DB::table('kelas')->where('ruang', 'Lab 2')->update(['ruang' => 'Lab Business Inteligence System']);
            DB::table('kelas')->where('ruang', 'Lab 3')->update(['ruang' => 'Lab Jaringan dan Inovasi']);
        }

        if (Schema::hasTable('kendala')) {
            DB::table('kendala')->where('ruang', 'Lab 1')->update(['ruang' => 'Lab Teknologi Informasi']);
            DB::table('kendala')->where('ruang', 'Lab 2')->update(['ruang' => 'Lab Business Inteligence System']);
            DB::table('kendala')->where('ruang', 'Lab 3')->update(['ruang' => 'Lab Jaringan dan Inovasi']);
        }
    }

    public function down(): void
    {
    }
};
