<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\Internship;
use App\Notifications\ApplicationStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

    public function destroy(Request $request, Internship $internship): RedirectResponse
    {
        $company = $request->user()->companyProfile;
        abort_if($company === null, 404);
        abort_unless($internship->company_id === $company->id, 403);

        $title = $internship->title;
        $internship->delete();

        return redirect()
            ->route('company.internships.index')
            ->with('status', 'L’offre « '.$title.' » a été retirée.');
    }

    public function applications(Request $request): View
    {
        $company = $request->user()->companyProfile;
        abort_if($company === null, 404);

        $applications = Application::with(['student.user', 'internship'])
            ->whereHas('internship', fn ($query) => $query->where('company_id', $company->id))
            ->latest('applied_at')
            ->paginate(10);

        return view('company.applications.index', ['applications' => $applications]);
    }

    public function application(Request $request, Application $application): View
    {
        $this->ensureApplicationBelongsToCompany($request, $application);
        $application->load(['student.user', 'internship.company', 'internship.category']);

        return view('company.applications.show', ['application' => $application]);
    }

    public function acceptApplication(Request $request, Application $application): RedirectResponse
    {
        return $this->updateApplicationStatus($request, $application, 'accepted');
    }

    public function rejectApplication(Request $request, Application $application): RedirectResponse
    {
        return $this->updateApplicationStatus($request, $application, 'rejected');
    }

    public function downloadCv(Request $request, Application $application)
    {
        $this->ensureApplicationBelongsToCompany($request, $application);

        abort_unless(Storage::disk('local')->exists($application->cv_path), 404);

        return Storage::disk('local')->download(
            $application->cv_path,
            'CV-'.$application->student->user->name.'.pdf',
        );
    }

    private function updateApplicationStatus(
        Request $request,
        Application $application,
        string $status,
    ): RedirectResponse {
        $this->ensureApplicationBelongsToCompany($request, $application);
        abort_unless($application->status === 'pending', 409, 'Cette candidature a déjà été traitée.');

        $application->update(['status' => $status]);
        $application->student->user->notify(new ApplicationStatusNotification($application));

        $message = $status === 'accepted'
            ? 'La candidature a été acceptée. L’étudiant a été notifié.'
            : 'La candidature a été refusée. L’étudiant a été notifié.';

        return redirect()
            ->route('company.applications.show', $application)
            ->with('status', $message);
    }

    private function ensureApplicationBelongsToCompany(Request $request, Application $application): void
    {
        $company = $request->user()->companyProfile;
        abort_if($company === null, 404);
        abort_unless(
            $application->internship()->where('company_id', $company->id)->exists(),
            403,
        );
    }
}
