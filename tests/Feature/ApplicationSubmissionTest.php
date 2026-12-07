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
use Illuminate\Support\Facades\Notification;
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

    public function test_company_can_review_accept_and_reject_applications(): void
    {
        Storage::fake('local');
        Notification::fake();

        [$studentUser, $internship] = $this->makeStudentAndInternship();
        $student = $studentUser->studentProfile;
        $application = $student->applications()->create([
            'internship_id' => $internship->id,
            'cv_path' => 'applications/cv.pdf',
            'cover_letter' => 'Je suis fortement motivé.',
            'status' => 'pending',
            'applied_at' => now(),
        ]);
        Storage::disk('local')->put($application->cv_path, 'cv');

        $companyUser = $internship->company->user;

        $this->actingAs($companyUser)
            ->get(route('company.applications.index'))
            ->assertOk()
            ->assertSee($studentUser->name);

        $this->actingAs($companyUser)
            ->get(route('company.applications.show', $application))
            ->assertOk()
            ->assertSee('Je suis fortement motivé.');

        $this->actingAs($companyUser)
            ->patch(route('company.applications.accept', $application))
            ->assertRedirect(route('company.applications.show', $application));

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'accepted',
        ]);
        Notification::assertSentTo(
            $studentUser,
            \App\Notifications\ApplicationStatusNotification::class,
        );

        $secondApplication = $student->applications()->create([
            'internship_id' => Internship::create([
                'company_id' => $internship->company->id,
                'title' => 'Second stage',
                'description' => 'Description',
                'domain' => 'Informatique',
                'location' => 'Rabat',
                'internship_type' => 'Stage conventionné',
                'duration' => '3 mois',
                'deadline' => now()->addMonth()->toDateString(),
                'status' => 'active',
            ])->id,
            'cv_path' => 'applications/second-cv.pdf',
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        $this->actingAs($companyUser)
            ->patch(route('company.applications.reject', $secondApplication))
            ->assertRedirect(route('company.applications.show', $secondApplication));

        $this->assertDatabaseHas('applications', [
            'id' => $secondApplication->id,
            'status' => 'rejected',
        ]);
    }

    public function test_company_cannot_review_another_company_application(): void
    {
        [$studentUser, $internship] = $this->makeStudentAndInternship();
        $application = $studentUser->studentProfile->applications()->create([
            'internship_id' => $internship->id,
            'cv_path' => 'applications/cv.pdf',
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        $otherCompanyUser = User::factory()->create(['role' => 'company']);
        CompanyProfile::create([
            'user_id' => $otherCompanyUser->id,
            'company_name' => 'Autre entreprise',
        ]);

        $this->actingAs($otherCompanyUser)
            ->get(route('company.applications.show', $application))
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
