<?php

namespace Tests\Feature;

use Tests\LabTestCase;

class RoleAccessTest extends LabTestCase
{
    private function halaman(): array
    {
        return [
            'mahasiswa' => ['/mahasiswa/beranda', '/mahasiswa/jadwal', '/mahasiswa/presensi', '/mahasiswa/tugas', '/mahasiswa/nilai', '/mahasiswa/perkembangan', '/mahasiswa/evaluasi', '/mahasiswa/kendala', '/mahasiswa/kendala/create'],
            'asisten' => ['/asisten/dashboard', '/asisten/kelola-data', '/asisten/praktikan/tambah', '/asisten/presensi', '/asisten/tugas', '/asisten/tugas/create', '/asisten/penilaian', '/asisten/monitoring', '/asisten/riwayat', '/asisten/rekap', '/asisten/rekap/hasil?kelas=1'],
            'dosen' => ['/dosen/dashboard', '/dosen/monitoring', '/dosen/evaluasi', '/dosen/riwayat', '/dosen/rekap', '/dosen/rekap/hasil?kelas=1'],
            'laboran' => ['/laboran/dashboard', '/laboran/pengajuan-asisten', '/laboran/kendala', '/laboran/masukan'],
        ];
    }

    public function test_setiap_role_dapat_membuka_seluruh_halamannya(): void
    {
        $akun = ['mahasiswa' => $this->nadia(), 'asisten' => $this->ahmad(), 'dosen' => $this->dosen(), 'laboran' => $this->laboran()];
        foreach ($this->halaman() as $role => $urls) {
            foreach ($urls as $url) {
                $this->actingAs($akun[$role])->get($url)->assertOk();
            }
        }
    }

    public function test_role_tidak_dapat_membuka_halaman_role_lain(): void
    {
        $akun = ['mahasiswa' => $this->nadia(), 'asisten' => $this->ahmad(), 'dosen' => $this->dosen(), 'laboran' => $this->laboran()];
        foreach ($akun as $role => $user) {
            foreach ($this->halaman() as $pemilik => $urls) {
                if ($pemilik === $role) {
                    continue;
                }
                foreach ($urls as $url) {
                    $this->actingAs($user)->get($url)->assertForbidden();
                }
            }
        }
    }

    public function test_tamu_ditolak_di_semua_halaman_terproteksi(): void
    {
        foreach ($this->halaman() as $urls) {
            foreach ($urls as $url) {
                $this->get($url)->assertRedirect(route('login'));
            }
        }
    }

    public function test_aksi_tulis_dilindungi_middleware_role(): void
    {
        $this->actingAs($this->nadia())->post('/asisten/presensi/token', ['pertemuan_id' => 1])->assertForbidden();
        $this->actingAs($this->dosen())->post('/asisten/penilaian', [])->assertForbidden();
        $this->actingAs($this->ahmad())->put('/laboran/kendala/1', ['status' => 'selesai'])->assertForbidden();
    }
}
