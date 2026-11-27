<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StageConnectSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seed_creates_accounts_offers_applications_favorites_and_a_private_cv(): void
    {
        Storage::fake('local');

        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'admin@stageconnect.test', 'role' => 'admin']);
        $this->assertDatabaseCount('company_profiles', 4);
        $this->assertDatabaseCount('student_profiles', 6);
        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('internships', 15);
        $this->assertDatabaseCount('applications', 6);
        $this->assertDatabaseCount('favorites', 12);
        Storage::disk('local')->assertExists('seed/stageconnect-demo-cv.pdf');
    }
}
