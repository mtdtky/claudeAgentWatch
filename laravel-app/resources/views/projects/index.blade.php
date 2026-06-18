@extends('layouts.app')

@section('title', 'Projects — Agent Watch')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold">Projects</h1>
</div>

@if($projects->isEmpty())
    <div class="text-center py-16 text-gray-500">
        <p class="text-4xl mb-3">📭</p>
        <p>No projects yet. Configure Claude Code hooks to start receiving events.</p>
    </div>
@else
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($projects as $project)
        <a href="{{ route('projects.show', $project) }}"
           class="block bg-gray-900 border border-gray-800 rounded-xl p-4 hover:border-gray-600 transition-colors">
            <div class="flex items-start justify-between gap-2 mb-3">
                <h2 class="font-medium truncate">{{ $project->name }}</h2>
                <x-status-badge :status="$project->status" />
            </div>

            @if($project->current_branch)
            <p class="text-xs text-gray-500 mb-1">
                <span class="text-gray-600">branch:</span> {{ $project->current_branch }}
            </p>
            @endif

            @if($project->github_repo)
            <p class="text-xs text-gray-500 mb-2">
                <span class="text-gray-600">repo:</span> {{ $project->github_repo }}
            </p>
            @endif

            <p class="text-xs text-gray-600 mt-3">
                {{ $project->last_activity_at ? $project->last_activity_at->diffForHumans() : 'No activity yet' }}
            </p>
        </a>
        @endforeach
    </div>
@endif
@endsection
