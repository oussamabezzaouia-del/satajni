<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Internship;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $activeInternships = Internship::query()
            ->where('status', 'active')
            ->whereDate('deadline', '>=', today());

        return view('home', [
            'internshipCount' => (clone $activeInternships)->count(),
            'companyCount' => CompanyProfile::count(),
            'internships' => $activeInternships
                ->with(['company', 'category'])
                ->latest()
                ->take(6)
                ->get(),
        ]);
    }
}
