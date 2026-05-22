<?php

namespace Tests\Feature;

use App\Mail\PatientGoogleRegistrationMail;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PatientGoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_google_login_redirect_requires_configured_credentials(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
            'services.google.redirect' => null,
        ]);

        $this->get(route('login.google', absolute: false))
            ->assertRedirect(route('login', absolute: false))
            ->assertSessionHasErrors('email');
    }

    public function test_patient_can_login_with_registered_google_email(): void
    {
        Mail::fake();

        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => route('login.google.callback'),
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
            ]),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'email' => 'pasien1@example.com',
                'email_verified' => true,
                'name' => 'Nur Aisyah',
            ]),
        ]);

        $user = User::query()->where('email', 'pasien1@example.com')->firstOrFail();

        $this->withSession(['google_oauth_state' => 'valid-state'])
            ->get(route('login.google.callback', ['state' => 'valid-state', 'code' => 'valid-code'], false))
            ->assertRedirect(route('patient.dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
        Mail::assertNothingSent();
    }

    public function test_google_login_automatically_registers_new_patient(): void
    {
        Mail::fake();

        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => route('login.google.callback'),
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
            ]),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'email' => 'cicik@uwn.ac.id',
                'email_verified' => true,
                'name' => 'Cicik Mujianti',
            ]),
        ]);

        $this->assertDatabaseMissing('users', [
            'email' => 'cicik@uwn.ac.id',
        ]);

        $this->withSession(['google_oauth_state' => 'valid-state'])
            ->get(route('login.google.callback', ['state' => 'valid-state', 'code' => 'valid-code'], false))
            ->assertRedirect(route('patient.dashboard', absolute: false));

        $user = User::query()->where('email', 'cicik@uwn.ac.id')->firstOrFail();
        $patient = Patient::query()->where('user_id', $user->id)->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('pasien', $user->role);
        $this->assertSame('Cicik Mujianti', $user->name);
        $this->assertNotNull($user->email_verified_at);
        $this->assertSame('Cicik Mujianti', $patient->nama_lengkap);
        $this->assertNull($patient->nik);
        $this->assertSame('aktif', $patient->status);
        $this->assertNotNull($patient->no_rekam_medis);

        $this->get(route('patient.dashboard', absolute: false))
            ->assertOk()
            ->assertSee('Cicik Mujianti')
            ->assertSee('Belum tersedia');

        Mail::assertSent(PatientGoogleRegistrationMail::class, function (PatientGoogleRegistrationMail $mail) use ($user): bool {
            return $mail->user->is($user);
        });
    }
}
