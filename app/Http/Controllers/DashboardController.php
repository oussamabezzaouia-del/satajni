<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\CompanyProfile;
use App\Models\Internship;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $route = match ($request->user()->role) {
            'student' => 'dashboard.student',
            'company' => 'dashboard.company',
            'admin' => 'dashboard.admin',
            default => abort(403),
        };

        return redirect()->route($route);
    }

    public function student(Request $request): View
    {
        $profile = $request->user()->studentProfile;
        abort_if($profile === null, 404);

        return view('dashboards.student', [
            'profile' => $profile,
            'applicationCount' => $profile->applications()->count(),
            'pendingCount' => $profile->applications()->where('status', 'pending')->count(),
            'acceptedCount' => $profile->applications()->where('status', 'accepted')->count(),
            'rejectedCount' => $profile->applications()->where('status', 'rejected')->count(),
            'favoriteCount' => $profile->favoriteInternships()->count(),
            'notifications' => $request->user()->notifications()->latest()->take(10)->get(),
            'unreadNotificationCount' => $request->user()->unreadNotifications()->count(),
            'latestInternships' => Internship::query()
                ->with('company')
                ->where('status', 'active')
                ->whereDate('deadline', '>=', today())
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function company(Request $request): View
    {
        $profile = $request->user()->companyProfile;
        abort_if($profile === null, 404);

        $internships = $profile->internships();

        return view('dashboards.company', [
            'profile' => $profile,
            'internshipCount' => (clone $internships)->count(),
            'activeCount' => (clone $internships)->where('status', 'active')->count(),
            'applicationCount' => Application::whereHas('internship', fn ($query) => $query->where('company_id', $profile->id))->count(),
            'pendingCount' => Application::whereHas('internship', fn ($query) => $query->where('company_id', $profile->id))
                ->where('status', 'pending')
                ->count(),
            'latestApplications' => Application::with(['student.user', 'internship'])
                ->whereHas('internship', fn ($query) => $query->where('company_id', $profile->id))
                ->latest('applied_at')
                ->take(5)
                ->get(),
        ]);
    }

    public function admin(): View
    {
        return view('dashboards.admin', [
            'studentCount' => User::where('role', 'student')->count(),
            'companyCount' => CompanyProfile::count(),
            'internshipCount' => Internship::count(),
            'applicationCount' => Application::count(),
            'latestUsers' => User::latest()->take(5)->get(),
            'latestInternships' => Internship::with('company')->latest()->take(5)->get(),
        ]);
    }

    public function readNotification(Request $request, string $notificationId): RedirectResponse
    {
        $notification = $request->user()->notifications()->whereKey($notificationId)->firstOrFail();
        $notification->markAsRead();

        $internshipId = $notification->data['internship_id'] ?? null;

        return $internshipId
            ? redirect()->route('internships.show', $internshipId)
            : redirect()->route('dashboard.student');
    }
}
