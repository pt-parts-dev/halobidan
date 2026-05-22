<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PatientDashboardPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_patient_dashboard_uses_anc_care_home_layout(): void
    {
        $user = User::query()->where('email', 'pasien1@example.com')->firstOrFail();

        $this->actingAs($user)
            ->get(route('patient.dashboard', absolute: false))
            ->assertOk()
            ->assertSee('ANC')
            ->assertSee('Care')
            ->assertSee('Halo, Nur Aisyah')
            ->assertSee('Kehamilan Saat Ini')
            ->assertSee('Hasil Pemeriksaan ANC')
            ->assertSee('Jangan lewatkan jadwal kontrol Anda');
    }
}
