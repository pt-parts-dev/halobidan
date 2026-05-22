<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'http://localhost',
            'session.driver' => 'array',
        ]);

        URL::forceRootUrl('http://localhost');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_page_loads(): void
    {
        $this->get(route('login', absolute: false))
            ->assertOk()
            ->assertSee('Akun demo');
    }

    public function test_staff_can_login_with_email_and_password(): void
    {
        $user = User::query()->where('email', 'bidan@kiacare.test')->firstOrFail();

        $response = $this->post(route('login.store', absolute: false), [
            'identifier' => 'bidan@kiacare.test',
            'password' => 'password',
            'role' => 'staff',
        ]);

        $response->assertRedirect(route('bidan.dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
    }

    public function test_staff_can_login_with_username_and_password(): void
    {
        $user = User::query()->where('email', 'bidan@kiacare.test')->firstOrFail();

        $response = $this->post(route('login.store', absolute: false), [
            'identifier' => 'bidan.siti',
            'password' => 'password',
            'role' => 'staff',
        ]);

        $response->assertRedirect(route('bidan.dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
    }

    public function test_staff_can_login_with_whatsapp_number_and_password(): void
    {
        $user = User::query()->where('email', 'bidan@kiacare.test')->firstOrFail();

        $response = $this->post(route('login.store', absolute: false), [
            'identifier' => '081244440000',
            'password' => 'password',
            'role' => 'staff',
        ]);

        $response->assertRedirect(route('bidan.dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
    }

    public function test_superadmin_can_login_with_email_and_password(): void
    {
        $user = User::query()->where('email', 'superadmin@kiacare.test')->firstOrFail();

        $this->post(route('login.store', absolute: false), [
            'identifier' => 'superadmin@kiacare.test',
            'password' => 'password',
            'role' => 'staff',
        ])->assertRedirect(route('bidan.dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_patient_can_login_with_email_and_password(): void
    {
        $user = User::query()->where('email', 'pasien1@example.com')->firstOrFail();

        $this->post(route('login.store', absolute: false), [
            'email' => 'pasien1@example.com',
            'password' => 'password',
            'role' => 'pasien',
        ])->assertRedirect(route('patient.dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
    }

    public function test_midwife_dashboard_loads(): void
    {
        $user = User::query()->where('email', 'bidan@kiacare.test')->firstOrFail();

        $this->actingAs($user)
            ->get('/bidan/dashboard')
            ->assertOk()
            ->assertSee('Perlu Perhatian Hari Ini')
            ->assertSee('Bumil Risiko Tinggi')
            ->assertSee('Hb &lt; 11 (Anemia)', false)
            ->assertSee('TD &gt;= 140/90 (Hipertensi)', false)
            ->assertSee('ANC Terlambat &gt; 1 Bulan', false)
            ->assertSee('Bumil Mendekati HPL')
            ->assertSee('data-dashboard-priority-toggle', false)
            ->assertSee('data-priority-alert-section class="hidden', false);
    }

}
