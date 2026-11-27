<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\Internship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InternshipSortingTest extends TestCase
{
    use RefreshDatabase;

    public function test_offers_can_be_sorted_by_publication_date_deadline_and_title(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        $company = CompanyProfile::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Entreprise Demo',
        ]);

        $zeta = $this->createOffer($company, 'Zeta', 5, 5);
        $alpha = $this->createOffer($company, 'Alpha', 1, 10);
        $beta = $this->createOffer($company, 'Beta', 3, 2);

        $this->get(route('internships.index', ['sort' => 'recent']))
            ->assertOk()
            ->assertSeeInOrder(['Alpha', 'Beta', 'Zeta']);

        $this->get(route('internships.index', ['sort' => 'oldest']))
            ->assertOk()
            ->assertSeeInOrder(['Zeta', 'Beta', 'Alpha']);

        $this->get(route('internships.index', ['sort' => 'deadline']))
            ->assertOk()
            ->assertSeeInOrder(['Beta', 'Zeta', 'Alpha']);

        $this->get(route('internships.index', ['sort' => 'title']))
            ->assertOk()
            ->assertSeeInOrder(['Alpha', 'Beta', 'Zeta']);
    }

    public function test_unknown_sort_values_fall_back_to_recent_offers(): void
    {
        $companyUser = User::factory()->create(['role' => 'company']);
        $company = CompanyProfile::create([
            'user_id' => $companyUser->id,
            'company_name' => 'Entreprise Demo',
        ]);

        $this->createOffer($company, 'Ancienne offre', 4, 10);
        $this->createOffer($company, 'Offre récente', 1, 10);

        $this->get(route('internships.index', ['sort' => 'created_at desc']))
            ->assertOk()
            ->assertSeeInOrder(['Offre récente', 'Ancienne offre']);
    }

    private function createOffer(CompanyProfile $company, string $title, int $daysOld, int $deadlineInDays): Internship
    {
        $internship = $company->internships()->create([
            'title' => $title,
            'description' => 'Description pour '.$title,
            'domain' => 'Informatique',
            'location' => 'Casablanca',
            'internship_type' => 'Stage conventionné',
            'duration' => '3 mois',
            'deadline' => now()->addDays($deadlineInDays)->toDateString(),
            'status' => 'active',
        ]);

        DB::table('internships')
            ->where('id', $internship->id)
            ->update([
                'created_at' => now()->subDays($daysOld),
                'updated_at' => now()->subDays($daysOld),
            ]);

        return $internship;
    }
}
