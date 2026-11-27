<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InternshipController extends Controller
{
    private const SORT_OPTIONS = [
        'recent' => ['created_at', 'desc'],
        'oldest' => ['created_at', 'asc'],
        'deadline' => ['deadline', 'asc'],
        'title' => ['title', 'asc'],
    ];

    public function index(Request $request): View
    {
        $query = Internship::query()
            ->with(['company', 'category'])
            ->where('status', 'active')
            ->whereDate('deadline', '>=', today());

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->where(function ($builder) use ($term) {
                $builder->where('title', 'like', $term)
                    ->orWhere('domain', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhereHas('company', fn ($company) => $company->where('company_name', 'like', $term));
            });
        }

        $sort = $request->query('sort', 'recent');
        if (! is_string($sort) || ! array_key_exists($sort, self::SORT_OPTIONS)) {
            $sort = 'recent';
        }

        [$column, $direction] = self::SORT_OPTIONS[$sort];

        return view('internships.index', [
            'internships' => $query
                ->orderBy($column, $direction)
                ->orderBy('id', 'desc')
                ->paginate(9)
                ->withQueryString(),
            'search' => $request->query('q', ''),
            'sort' => $sort,
        ]);
    }

    public function show(Request $request, Internship $internship): View
    {
        $internship->load(['company', 'category']);
        $profile = $request->user()?->role === 'student'
            ? $request->user()->studentProfile
            : null;
        $isOpen = $internship->status === 'active' && $internship->deadline->gte(today());

        return view('internships.show', [
            'internship' => $internship,
            'hasApplied' => $profile?->applications()->where('internship_id', $internship->id)->exists() ?? false,
            'isOpen' => $isOpen,
        ]);
    }
}
