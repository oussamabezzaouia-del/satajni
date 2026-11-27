<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Internship;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Tests\TestCase;

class StageConnectDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_profiles_and_internships_are_connected_by_eloquent_relations(): void
    {
        [$student, $internship] = $this->makeStudentAndInternship();

        $student->favoriteInternships()->attach($internship->id);

        $this->assertTrue($student->favoriteInternships()->whereKey($internship->id)->exists());
        $this->assertTrue($internship->studentFavorites()->whereKey($student->id)->exists());
    }

    public function test_a_student_cannot_favorite_the_same_internship_twice(): void
    {
        [$student, $internship] = $this->makeStudentAndInternship();

        $student->favoriteInternships()->attach($internship->id);

        $this->expectException(QueryException::class);
        $student->favoriteInternships()->attach($internship->id);
    }

    private function makeStudentAndInternship(): array
    {
        $studentUser = User::factory()->create(['role' => 'student']);
        $student = StudentProfile::create(['user_id' => $studentUser->id]);

        $companyUser = User::factory()->create(['role' => 'company']);
        $company = CompanyProfile::create([
            'user_id' => $companyUser->id,
            'company_name' => 'StageConnect Demo',
        ]);
        $category = Category::create(['name' => 'Développement web']);
        $internship = Internship::create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'title' => 'Développeur Laravel',
            'description' => 'Participation à un projet web.',
            'location' => 'Casablanca',
            'internship_type' => 'Stage conventionné',
            'duration' => '3 mois',
            'deadline' => now()->addMonth()->toDateString(),
        ]);

        $this->assertSame($studentUser->id, $student->user->id);
        $this->assertSame($company->id, $internship->company->id);
        $this->assertSame($category->id, $internship->category->id);

        return [$student, $internship];
    }
}
