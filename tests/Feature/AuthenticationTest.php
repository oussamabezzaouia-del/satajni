<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authentication_pages_render_for_guests(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_student_registration_creates_a_profile_and_redirects_to_the_student_dashboard(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Samira Etudiante',
            'email' => 'samira@example.test',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'role' => 'student',
        ]);

        $response->assertRedirect(route('dashboard.redirect'));
        $this->get(route('dashboard.redirect'))->assertRedirect(route('dashboard.student'));
        $this->get(route('dashboard.student'))->assertOk();
        $this->assertDatabaseHas('users', ['email' => 'samira@example.test', 'role' => 'student']);
        $this->assertDatabaseHas('student_profiles', [
            'user_id' => User::where('email', 'samira@example.test')->value('id'),
        ]);
    }

    public function test_company_registration_requires_company_location_and_hr_contact_details(): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Contact entreprise',
                'email' => 'contact@example.test',
                'password' => 'secure-password',
                'password_confirmation' => 'secure-password',
                'role' => 'company',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['company_name', 'location', 'phone']);

        $this->post(route('register.store'), [
            'name' => 'Nadia Responsable RH',
            'email' => 'contact@example.test',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'role' => 'company',
            'company_name' => 'Entreprise Demo',
            'location' => 'Casablanca',
            'phone' => '+212 600 000 000',
        ])->assertRedirect(route('dashboard.redirect'));
        $this->get(route('dashboard.redirect'))->assertRedirect(route('dashboard.company'));
        $this->get(route('dashboard.company'))->assertOk();

        $this->assertDatabaseHas('users', [
            'email' => 'contact@example.test',
            'name' => 'Nadia Responsable RH',
        ]);
        $this->assertDatabaseHas('company_profiles', [
            'company_name' => 'Entreprise Demo',
            'location' => 'Casablanca',
            'phone' => '+212 600 000 000',
        ]);
    }

    public function test_role_middleware_prevents_a_student_from_opening_the_admin_dashboard(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $student->studentProfile()->create();

        $this->actingAs($student)
            ->get(route('dashboard.admin'))
            ->assertForbidden();
    }

    public function test_inactive_accounts_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'inactive@example.test',
            'password' => 'secure-password',
            'is_active' => false,
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'inactive@example.test',
                'password' => 'secure-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $credentials = [
            'email' => 'unknown@example.test',
            'password' => 'incorrect-password',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))
                ->post(route('login.store'), $credentials)
                ->assertRedirect(route('login'));
        }

        $this->from(route('login'))
            ->post(route('login.store'), $credentials)
            ->assertTooManyRequests();
    }
}
