<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class BreastfeedingMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_staff_can_open_breastfeeding_support_menus(): void
    {
        $user = User::query()->where('email', 'bidan@kiacare.test')->firstOrFail();

        $this->actingAs($user)
            ->get(route('staff.breastfeeding.education', absolute: false))
            ->assertOk()
            ->assertSee('Aktivitas Edukasi')
            ->assertSee('Monitoring ASI')
            ->assertSee('Analitik Penelitian');

        $this->actingAs($user)
            ->get(route('staff.breastfeeding.monitoring', absolute: false))
            ->assertOk()
            ->assertSee('Materi Edukasi ASI')
            ->assertSee('Buka materi edukasi');

        $this->actingAs($user)
            ->get(route('staff.breastfeeding.materials', absolute: false))
            ->assertOk()
            ->assertSee('Topik Materi')
            ->assertSee('ASI Eksklusif');

        $this->actingAs($user)
            ->get(route('staff.breastfeeding.readiness', absolute: false))
            ->assertOk()
            ->assertSee('Monitoring ASI')
            ->assertSee('Skor Monitoring');

        $this->actingAs($user)
            ->get(route('staff.breastfeeding.consultation', absolute: false))
            ->assertOk()
            ->assertSee('Analitik Penelitian')
            ->assertSee('Lembar Analitik');
    }
}
