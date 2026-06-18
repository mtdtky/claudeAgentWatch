<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\GitHubService;
use App\Services\TaskMasterService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private TaskMasterService $taskMaster,
        private GitHubService $github,
    ) {}

    public function index(): View
    {
        $projects = Project::latest('last_activity_at')->get();

        return view('projects.index', compact('projects'));
    }

    public function show(Project $project): View
    {
        $events  = $project->events()->latest('occurred_at')->limit(20)->get();
        $tasks   = $this->taskMaster->getTasks($project);
        $issues  = $this->github->getIssues($project);

        return view('projects.show', compact('project', 'events', 'tasks', 'issues'));
    }

    public function events(Project $project): View
    {
        $events = $project->events()->latest('occurred_at')->paginate(50);

        return view('projects.events', compact('project', 'events'));
    }

    public function tasks(Project $project): JsonResponse
    {
        return response()->json($this->taskMaster->getTasks($project));
    }

    public function issues(Project $project): JsonResponse
    {
        return response()->json($this->github->getIssues($project));
    }
}
