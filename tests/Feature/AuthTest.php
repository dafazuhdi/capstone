<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\LabTestCase;

class AuthTest extends LabTestCase
{
    public function test_login_page_dapat_dibuka_dan_menampilkan_tautan_daftar(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Email')
            ->assertSee('Daftar Akun')
            ->assertDontSee('atau coba sebagai')
            ->assertDontSee('Masuk akun demo');
    }

    public function test_login_dengan_email_mengarah_ke_dashboard_sesuai_role(): void
    {
        $cases = [
            'demo.mahasiswa@lab.test' => 'mahasiswa.beranda',
            'demo.asisten@lab.test' => 'asisten.dashboard',
            'demo.dosen@lab.test' => 'dosen.dashboard',
            'demo.laboran@lab.test' => 'laboran.dashboard',
        ];

        foreach ($cases as $email => $route) {
            $this->post('/login', ['email' => $email, 'password' => 'password'])
                ->assertRedirect(route($route));
            $this->assertAuthenticated();
            $this->post('/logout')->assertRedirect(route('login'));
            $this->assertGuest();
        }
    }

    public function test_identifier_tidak_dapat_digunakan_untuk_login(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => '240441100101', 'password' => 'password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_password_salah_ditolak(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => 'demo.mahasiswa@lab.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_validasi_form_login(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_percobaan_login_dibatasi(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'demo.mahasiswa@lab.test', 'password' => 'x']);
        }

        $this->post('/login', ['email' => 'demo.mahasiswa@lab.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registrasi_mahasiswa_langsung_aktif_dan_bisa_login_tanpa_verifikasi_email(): void
    {
        $this->get('/register')->assertOk()->assertSee('Daftar / Ajukan Akun');

        $this->post('/register', [
            'account_type' => 'mahasiswa',
            'name' => 'Mahasiswa Baru',
            'identifier' => '240441100999',
            'email' => 'mhs.baru@student.trunojoyo.ac.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $user = User::where('email', 'mhs.baru@student.trunojoyo.ac.id')->firstOrFail();
        $this->assertSame('mahasiswa', $user->role);
        $this->assertSame('active', $user->status);
        $this->assertSame('240441100999', $user->identifier);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('mahasiswa.beranda'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_pengajuan_asisten_pending_ditolak_lalu_disetujui_laboran(): void
    {
        // 1. Pengajuan Asisten oleh pendaftar
        $this->post('/register', [
            'account_type' => 'asisten',
            'name' => 'Calon Asisten',
            'identifier' => '210441100999',
            'email' => 'calon.asisten@student.trunojoyo.ac.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $asisten = User::where('email', 'calon.asisten@student.trunojoyo.ac.id')->firstOrFail();
        $this->assertSame('asisten', $asisten->role);
        $this->assertSame('pending', $asisten->status);

        // 2. Saat pending tidak dapat login
        $this->from('/login')
            ->post('/login', ['email' => $asisten->email, 'password' => 'rahasia123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // 3. Laboran melihat halaman pengajuan asisten dan menolak dengan alasan
        $this->actingAs($this->laboran())
            ->get('/laboran/pengajuan-asisten')
            ->assertOk()
            ->assertSee('Calon Asisten');

        $this->actingAs($this->laboran())
            ->put("/laboran/pengajuan-asisten/{$asisten->id}/reject", [
                'rejection_reason' => 'IPK praktikum belum memenuhi syarat.',
            ])
            ->assertRedirect();

        $asisten->refresh();
        $this->assertSame('rejected', $asisten->status);
        $this->assertSame('IPK praktikum belum memenuhi syarat.', $asisten->rejection_reason);

        // 4. Saat rejected, login ditolak dan menampilkan alasan penolakan
        auth()->logout();
        $res = $this->from('/login')
            ->post('/login', ['email' => $asisten->email, 'password' => 'rahasia123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('IPK praktikum belum memenuhi syarat.', session('errors')->first('email'));
        $this->assertGuest();

        // 5. Laboran menyetujui pengajuan
        $this->actingAs($this->laboran())
            ->put("/laboran/pengajuan-asisten/{$asisten->id}/approve")
            ->assertRedirect();

        $asisten->refresh();
        $this->assertSame('active', $asisten->status);
        $this->assertNull($asisten->rejection_reason);

        // 6. Setelah disetujui, dapat login ke asisten.dashboard
        auth()->logout();
        $this->post('/login', ['email' => $asisten->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('asisten.dashboard'));
        $this->assertAuthenticatedAs($asisten);
    }

    public function test_registrasi_menolak_role_dosen_atau_laboran_serta_email_dan_nim_duplikat(): void
    {
        $this->post('/register', [
            'account_type' => 'dosen',
            'name' => 'Test',
            'identifier' => '240441100101',
            'email' => 'demo.mahasiswa@lab.test',
            'password' => 'password',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['account_type', 'identifier', 'email', 'password']);
    }

    public function test_route_verifikasi_email_dan_demo_dinonaktifkan(): void
    {
        $this->get('/email/verify')->assertNotFound();
        $this->post('/login/demo/mahasiswa')->assertNotFound();
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $this->actingAs($this->nadia())->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/mahasiswa/beranda')->assertRedirect(route('login'));
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_pengguna_login_tidak_bisa_membuka_halaman_login_atau_register(): void
    {
        $this->actingAs($this->nadia())->get('/login')->assertRedirect();
        $this->actingAs($this->nadia())->get('/register')->assertRedirect();
    }
}
