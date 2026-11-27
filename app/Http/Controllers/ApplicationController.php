<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ApplicationController extends Controller
{
    public function create(Request $request, Internship $internship): View|RedirectResponse
    {
        $this->ensureInternshipIsOpen($internship);
        $student = $request->user()->studentProfile;
        abort_if($student === null, 404);

        if ($student->applications()->where('internship_id', $internship->id)->exists()) {
            return redirect()
                ->route('internships.show', $internship)
                ->with('status', 'Vous avez déjà envoyé une candidature pour cette offre.');
        }

        return view('applications.create', [
            'internship' => $internship->load(['company', 'category']),
            'student' => $student->load('user'),
        ]);
    }

    public function store(Request $request, Internship $internship): RedirectResponse
    {
        $this->ensureInternshipIsOpen($internship);
        $student = $request->user()->studentProfile;
        abort_if($student === null, 404);

        if ($student->applications()->where('internship_id', $internship->id)->exists()) {
            return redirect()
                ->route('internships.show', $internship)
                ->with('status', 'Vous avez déjà envoyé une candidature pour cette offre.');
        }

        $validated = $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:5120'],
            'cover_letter' => ['nullable', 'string', 'max:5000'],
        ], [
            'cv.required' => 'Veuillez joindre votre CV au format PDF.',
            'cv.mimes' => 'Le CV doit être un fichier PDF.',
            'cv.mimetypes' => 'Le fichier transmis doit être un véritable document PDF.',
            'cv.max' => 'Le CV ne doit pas dépasser 5 Mo.',
        ]);

        $cvPath = $request->file('cv')->store('applications', 'local');
        if ($cvPath === false) {
            throw new RuntimeException('Le CV n’a pas pu être enregistré. Veuillez réessayer.');
        }

        $student->applications()->create([
            'internship_id' => $internship->id,
            'cv_path' => $cvPath,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        return redirect()
            ->route('internships.show', $internship)
            ->with('status', 'Votre candidature a bien été envoyée.');
    }

    private function ensureInternshipIsOpen(Internship $internship): void
    {
        abort_unless(
            $internship->status === 'active' && $internship->deadline->gte(today()),
            404,
            'Cette offre n’accepte plus de candidatures.',
        );
    }
}
