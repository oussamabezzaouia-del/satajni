<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyInternshipCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_can_publish_an_offer_owned_by_its_profile(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        $company = CompanyProfile::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Entreprise Demo',
        ]);
        $category = Category::create(['name' => 'Développement web']);

        $this->actingAs($companyUser)
            ->get(route('company.internships.create'))
            ->assertOk()
            ->assertSee('Publier une offre de stage');

        $this->actingAs($companyUser)
            ->post(route('company.internships.store'), [
                'title' => 'Développeur Laravel stagiaire',
                'category_id' => $category->id,
                'domain' => 'Développement web',
                'location' => 'Casablanca',
                'internship_type' => 'Stage conventionné',
                'duration' => '4 mois',
                'start_date' => now()->addMonth()->toDateString(),
                'deadline' => now()->addMonths(2)->toDateString(),
                'description' => 'Participation au développement d’une application.',
                'requirements' => 'Connaissances PHP et motivation.',
                'company_id' => 9999,
            ])
            ->assertRedirect(route('company.internships.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('internships', [
            'company_id' => $company->id,
            'category_id' => $category->id,
            'title' => 'Développeur Laravel stagiaire',
            'location' => 'Casablanca',
            'status' => 'active',
        ]);

        $this->actingAs($companyUser)
            ->get(route('company.internships.index'))
            ->assertOk()
            ->assertSee('Développeur Laravel stagiaire');
    }

    public function test_offer_creation_rejects_past_deadlines(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        CompanyProfile::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Entreprise Demo',
        ]);

        $this->actingAs($companyUser)
            ->from(route('company.internships.create'))
            ->post(route('company.internships.store'), [
                'title' => 'Offre invalide',
                'domain' => 'Informatique',
                'location' => 'Rabat',
                'internship_type' => 'Stage conventionné',
                'duration' => '3 mois',
                'deadline' => now()->subDay()->toDateString(),
                'description' => 'Description du stage.',
            ])
            ->assertRedirect(route('company.internships.create'))
            ->assertSessionHasErrors('deadline');

        $this->assertDatabaseMissing('internships', ['title' => 'Offre invalide']);
    }

    public function test_deadline_must_not_precede_the_start_date(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        CompanyProfile::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Entreprise Demo',
        ]);

        $this->actingAs($companyUser)
            ->from(route('company.internships.create'))
            ->post(route('company.internships.store'), [
                'title' => 'Dates incohérentes',
                'domain' => 'Informatique',
                'location' => 'Rabat',
                'internship_type' => 'Stage conventionné',
                'duration' => '3 mois',
                'start_date' => now()->addMonths(2)->toDateString(),
                'deadline' => now()->addMonth()->toDateString(),
                'description' => 'Description du stage.',
            ])
            ->assertRedirect(route('company.internships.create'))
            ->assertSessionHasErrors('deadline');

        $this->assertDatabaseMissing('internships', ['title' => 'Dates incohérentes']);
    }

    public function test_students_cannot_create_company_offers(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        StudentProfile::create(['user_id' => $student->id]);

        $this->actingAs($student)
            ->get(route('company.internships.create'))
            ->assertForbidden();
    }
}
