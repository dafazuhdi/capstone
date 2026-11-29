<?php

namespace Tests;

use Carbon\Carbon;
use Database\Seeders\LabSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

/** Dasar semua tes domain: data awal LabSeeder dengan waktu dikunci (Minggu, 22 Nov 2026). */
abstract class LabTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-22 10:00:00');
        Storage::fake('local');
        $this->seed(LabSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    protected function user(string $identifier): User
    {
        return User::where('identifier', $identifier)->firstOrFail();
    }

    protected function nadia(): User { return $this->user('240441100101'); }
    protected function ahmad(): User { return $this->user('210441100012'); }
    protected function dosen(): User { return $this->user('198204122008122001'); }
    protected function laboran(): User { return $this->user('LAB-001'); }
}
