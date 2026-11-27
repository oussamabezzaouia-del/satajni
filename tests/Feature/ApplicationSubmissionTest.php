<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Internship;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_open_the_application_form_and_submit_a_pdf_cv(): void
    {
        Storage::fake('local');
        [$studentUser, $internship] = $this->makeStudentAndInternship();

        $this->actingAs($studentUser)
            ->get(route('applications.create', $internship))
            ->assertOk()
            ->assertSee('Envoyer ma candidature');

        $this->actingAs($studentUser)
            ->post(route('applications.store', $internship), [
                'cv' => UploadedFile::fake()->create('cv-etudiant.pdf', 100, 'application/pdf'),
                'cover_letter' => 'Je souhaite rejoindre votre équipe.',
            ])
            ->assertRedirect(route('internships.show', $internship))
            ->assertSessionHas('status', 'Votre candidature a bien été envoyée.');

        $application = Application::query()->where('internship_id', $internship->id)->firstOrFail();
        $this->assertSame($studentUser->studentProfile->id, $application->student_id);
        $this->assertSame('pending', $application->status);
        Storage::disk('local')->assertExists($application->cv_path);

        $this->actingAs($studentUser)
            ->get(route('internships.show', $internship))
            ->assertOk()
            ->assertSee('Votre candidature a déjà été envoyée.');
    }

    public function test_submission_requires_a_pdf_and_rejects_duplicate_applications(): void
    {
        Storage::fake('local');
        [$studentUser, $internship] = $this->makeStudentAndInternship();

        $this->actingAs($studentUser)
            ->from(route('applications.create', $internship))
            ->post(route('applications.store', $internship), [
                'cv' => UploadedFile::fake()->create('cv.docx', 100, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
            ])
            ->assertRedirect(route('applications.create', $internship))
            ->assertSessionHasErrors('cv');

        $validData = ['cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf')];

        $this->actingAs($studentUser)->post(route('applications.store', $internship), $validData);

        $this->actingAs($studentUser)
            ->post(route('applications.store', $internship), [
                'cv' => UploadedFile::fake()->create('autre-cv.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('internships.show', $internship))
            ->assertSessionHas('status', 'Vous avez déjà envoyé une candidature pour cette offre.');

        $this->assertDatabaseCount('applications', 1);
    }

    public function test_only_students_can_access_the_application_form(): void
    {
        [, $internship] = $this->makeStudentAndInternship();
        $companyUser = User::factory()->create(['role' => 'company']);

        $this->actingAs($companyUser)
            ->get(route('applications.create', $internship))
            ->assertForbidden();
    }

    private function makeStudentAndInternship(): array
    {
        $studentUser = User::factory()->create(['role' => 'student']);
        StudentProfile::create(['user_id' => $studentUser->id]);

        $companyUser = User::factory()->create(['role' => 'company']);
        $company = CompanyProfile::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Entreprise Demo',
        ]);
        $category = Category::create(['name' => 'Développement web']);
        $internship = Internship::create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'title' => 'Stage développeur Laravel',
            'description' => 'Participez à un projet web.',
            'location' => 'Casablanca',
            'internship_type' => 'Stage conventionné',
            'duration' => '3 mois',
            'deadline' => now()->addMonth()->toDateString(),
            'status' => 'active',
        ]);

        return [$studentUser, $internship];
    }
}
