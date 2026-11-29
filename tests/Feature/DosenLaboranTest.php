<?php

namespace Tests\Feature;

use App\Models\Kendala;
use Tests\LabTestCase;

class DosenLaboranTest extends LabTestCase
{
    public function test_dosen_melihat_evaluasi_agregat_tanpa_identitas(): void
    {
        $this->actingAs($this->dosen())->get('/dosen/evaluasi')->assertOk()->assertSee('Penilaian per Aspek')->assertDontSee('Nadia');
    }

    public function test_dosen_tidak_bisa_melihat_kelas_di_luar_pengampuan(): void
    {
        $lain = \App\Models\User::factory()->create(['role' => 'dosen', 'identifier' => 'NIP-LAIN']);
        $this->actingAs($lain)->get('/dosen/monitoring?kelas=1')->assertForbidden();
        $this->actingAs($lain)->get('/dosen/dashboard')->assertOk()->assertSee('Belum ada kelas yang Anda ampu');
    }

    public function test_laboran_memperbarui_status_kendala(): void
    {
        $k = Kendala::where('status', 'baru')->first();
        $this->actingAs($this->laboran())->put("/laboran/kendala/{$k->id}", ['status' => 'diproses', 'tindak_lanjut' => 'Teknisi datang'])->assertSessionHas('success');
        $k->refresh();
        $this->assertSame('diproses', $k->status);
        $this->assertSame($this->laboran()->id, $k->ditangani_oleh);
        $this->actingAs($this->laboran())->put("/laboran/kendala/{$k->id}", ['status' => 'ngawur'])->assertSessionHasErrors('status');
    }

    public function test_laboran_melihat_masukan_anonim(): void
    {
        $this->actingAs($this->laboran())->get('/laboran/masukan')->assertOk()->assertSee('Masukan Pengguna')->assertSee('Mohon PC di Lab 2');
    }
}
