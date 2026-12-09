<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::with('client')
            ->withCount('bids')
            ->when($request->q, fn ($query, $s) => $query->where('title', 'like', "%{$s}%"))
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'client', 403);

        return view('projects.create');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'client', 403);

        $request->user()->projects()->create($this->validated($request));

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dipasang.');
    }

    public function show(Project $project)
    {
        $project->load('client', 'bids.developer');

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorizeOwner($project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeOwner($project);

        $project->update($this->validated($request));

        return redirect()->route('projects.show', $project)->with('success', 'Proyek diperbarui.');
    }

    public function destroy(Project $project)
    {
        $this->authorizeOwner($project);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Proyek dihapus.');
    }

    private function authorizeOwner(Project $project): void
    {
        abort_unless(auth()->id() === $project->client_id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'category' => 'required|string|max:50',
            'budget' => 'required|numeric|min:0',
            'deadline' => 'required|date|after:now',
        ]);
    }
}