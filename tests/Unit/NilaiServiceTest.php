<?php

namespace Tests\Unit;

use App\Models\Kelas;
use App\Services\NilaiService;
use App\Support\Xlsx;
use Tests\LabTestCase;

class NilaiServiceTest extends LabTestCase
{
    public function test_skala_predikat(): void
    {
        $s = new NilaiService;
        foreach ([[100, 'A'], [85, 'A'], [84.5, 'A-'], [80, 'B+'], [75, 'B'], [70, 'B'], [66, 'C+'], [55, 'C'], [40, 'D'], [10, 'E']] as [$n, $g]) {
            $this->assertSame($g, $s->grade($n), "nilai $n");
        }
    }

    public function test_bobot_total_100(): void
    {
        $this->assertSame(100, array_sum(config('lab.bobot')));
    }

    public function test_rincian_nilai_nadia(): void
    {
        $bd = Kelas::whereHas('mataPraktikum', fn ($q) => $q->where('nama', 'Basis Data'))->where('nama', 'A')->first();
        $r = app(NilaiService::class)->rincian($bd, $this->nadia());
        $this->assertEquals(87.5, $r['kehadiran']['persen']);       // 7 dari 8 pertemuan hadir (1 izin tidak dihitung)
        $this->assertEquals(85.0, $r['komponen']['tugas']['nilai']); // rata-rata tugas 3-5; tugas yang belum lewat tenggat diabaikan
        $this->assertEquals(83.4, $r['akhir']);
        $this->assertSame('B+', $r['grade']);
        $this->assertTrue($r['lulus']);
        $this->assertTrue($r['lengkap']);
    }

    public function test_tugas_lewat_tenggat_tanpa_pengumpulan_bernilai_nol(): void
    {
        $bd = Kelas::whereHas('mataPraktikum', fn ($q) => $q->where('nama', 'Basis Data'))->where('nama', 'A')->first();
        $rizal = $this->user('240441100111');
        $bd->mahasiswa()->attach($rizal->id);
        $this->assertSame(0.0, (float) app(NilaiService::class)->rataTugas($bd, $rizal));
    }

    public function test_komponen_kosong_dihitung_nol_dan_belum_lengkap(): void
    {
        $k = Kelas::whereHas('mataPraktikum', fn ($q) => $q->where('nama', 'Basis Data'))->where('nama', 'B')->first();
        $r = app(NilaiService::class)->rincian($k, $k->mahasiswa()->first());
        $this->assertFalse($r['lengkap']);
        $this->assertSame('Belum', $r['komponen']['kuis']['status']);
    }

    public function test_xlsx_round_trip(): void
    {
        $tmp = tempnam(sys_get_temp_dir(), 'x');
        file_put_contents($tmp, Xlsx::write([['A', 'B'], ['Ani & <Budi>', 3.5], [null, 'x']]));
        $rows = Xlsx::read($tmp);
        $this->assertSame('Ani & <Budi>', $rows[1][0]);
        $this->assertSame('3.5', $rows[1][1]);
        $this->assertSame('x', $rows[2][1]);
    }
}
