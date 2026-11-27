<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyInternshipController extends Controller
{
    private const INTERNSHIP_TYPES = [
        'Stage conventionné',
        'Stage de fin d’études',
        'Stage d’été',
        'Stage pré-embauche',
        'Apprentissage',
    ];

    public function index(Request $request): View
    {
        $company = $request->user()->companyProfile;
        abort_if($company === null, 404);

        return view('company.internships.index', [
            'internships' => $company->internships()
                ->with('category')
                ->withCount('applications')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(Request $request): View
    {
        abort_if($request->user()->companyProfile === null, 404);

        return view('company.internships.create', [
            'categories' => Category::query()->orderBy('name')->get(),
            'internshipTypes' => self::INTERNSHIP_TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $company = $request->user()->companyProfile;
        abort_if($company === null, 404);

        $deadlineRules = ['required', 'date', 'after_or_equal:today'];
        if ($request->filled('start_date')) {
            $deadlineRules[] = 'after_or_equal:start_date';
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'domain' => ['required', 'string', 'max:120'],
            'location' => ['required', 'string', 'max:255'],
            'internship_type' => ['required', Rule::in(self::INTERNSHIP_TYPES)],
            'duration' => ['required', 'string', 'max:100'],
            'start_date' => ['nullable', 'date', 'after_or_equal:today'],
            'deadline' => $deadlineRules,
            'description' => ['required', 'string', 'max:10000'],
            'requirements' => ['nullable', 'string', 'max:10000'],
        ]);

        $company->internships()->create($validated + ['status' => 'active']);

        return redirect()
            ->route('company.internships.index')
            ->with('status', 'Votre offre de stage a été publiée.');
    }
}
