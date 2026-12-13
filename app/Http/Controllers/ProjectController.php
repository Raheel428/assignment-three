<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'start_date' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'phase' => [
                'nullable',
                'string',
                Rule::in(array_keys(Project::PHASES)),
            ],
            'mine' => ['nullable', 'boolean'],
            'sort' => [
                'nullable',
                'string',
                Rule::in(['newest', 'oldest', 'title']),
            ],
        ]);

        $searchTitle = trim($filters['title'] ?? '');
        $startDate = $filters['start_date'] ?? null;
        $selectedPhase = $filters['phase'] ?? '';
        $sort = $filters['sort'] ?? 'newest';
        $user = $request->user();

        $onlyMine = $user !== null
            && (bool) ($filters['mine'] ?? false);

        $query = Project::query();

        if ($searchTitle !== '' || $startDate !== null) {
            $query->where(function (Builder $query) use (
                $searchTitle,
                $startDate
            ) {
                if ($searchTitle !== '') {
                    $query->where(
                        'title',
                        'like',
                        '%'.$searchTitle.'%'
                    );
                }

                if ($startDate !== null) {
                    $query->orWhere('start_date', $startDate);
                }
            });
        }

        if ($selectedPhase !== '') {
            $query->where('phase', $selectedPhase);
        }

        if ($onlyMine) {
            $query->where('uid', $user->getKey());
        }

        $sortOptions = [
            'newest' => ['start_date', 'desc'],
            'oldest' => ['start_date', 'asc'],
            'title' => ['title', 'asc'],
        ];

        [$sortColumn, $sortDirection] = $sortOptions[$sort];

        $projects = $query
            ->orderBy($sortColumn, $sortDirection)
            ->orderBy('pid', $sortDirection)
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', compact(
            'projects',
            'searchTitle',
            'startDate',
            'selectedPhase',
            'onlyMine',
            'sort'
        ));
    }

    public function show(Project $project): View
    {
        $project->load('owner:uid,username,email');

        return view('projects.show', compact('project'));
    }

    public function create(): View
    {
        return view('projects.create');
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        // Assign ownership through the authenticated account.
        $project = $request->user()->projects()->create($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Your project has been created');
    }

    public function edit(Project $project): View
    {
        return view('projects.edit', compact('project'));
    }

    public function update(
        ProjectRequest $request,
        Project $project
    ): RedirectResponse {
        $project->update($request->validated());

        return redirect()
            ->route('projects.show', $project)
            ->with('status', 'Your project has been updated.');
    }

    public function confirmDelete(Project $project): View
    {
        return view('projects.confirm-delete', compact('project'));
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('status', 'Your project has been deleted.');
    }
}
