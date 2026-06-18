@extends('layouts.app')

@section('title', $project->name . ' — Agent Watch')

@section('content')
{{-- Header --}}
<div class="flex items-center gap-3 mb-6">
    <a href="/" class="text-gray-500 hover:text-gray-300 text-sm">← Projects</a>
    <span class="text-gray-700">/</span>
    <h1 class="text-xl font-semibold">{{ $project->name }}</h1>
    <x-status-badge :status="$project->status" />
</div>

<div class="grid gap-4 lg:grid-cols-3">

    {{-- Left column --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Task summary --}}
        <div class="bg-gray-900 border border-gray-800 rounded-xl p-4">
            <h2 class="text-sm font-medium text-gray-400 mb-3">Tasks (task-master)</h2>
            @if(!empty($tasks['error']))
                <p class="text-sm text-gray-500">{{ $tasks['error'] }}</p>
            @else
                @php $summary = $tasks['summary'] ?? []; @endphp
                <div class="grid grid-cols-4 gap-2 mb-4">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-blue-400">{{ $summary['in_progress'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">In Progress</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-yellow-400">{{ $summary['pending'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Pending</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-400">{{ $summary['done'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Done</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-red-400">{{ $summary['failed'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Failed</p>
                    </div>
                </div>

                <div class="space-y-1.5">
                    @foreach($tasks['tasks'] as $task)
                    @php
                    $statusColor = match($task['status'] ?? 'pending') {
                        'in-progress' => 'text-blue-400',
                        'done'        => 'text-green-400',
                        'failed'      => 'text-red-400',
                        default       => 'text-gray-500',
                    };
                    $statusLabel = match($task['status'] ?? 'pending') {
                        'in-progress' => '▶',
                        'done'        => '✓',
                        'failed'      => '✗',
                        default       => '○',
                    };
                    @endphp
                    <div class="flex items-center gap-2 text-sm">
                        <span class="{{ $statusColor }} font-mono shrink-0">{{ $statusLabel }}</span>
                        <span class="text-gray-300 truncate">#{{ $task['id'] }} {{ $task['title'] ?? '' }}</span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- GitHub Issues --}}
        <div class="bg-gray-900 border border-gray-800 rounded-xl p-4">
            <h2 class="text-sm font-medium text-gray-400 mb-3">GitHub Issues</h2>
            @if(!empty($issues['error']))
                <p class="text-sm text-gray-500">{{ $issues['error'] }}</p>
            @elseif(empty($issues['issues']))
                <p class="text-sm text-gray-500">No issues found.</p>
            @else
                <div class="space-y-2">
                    @foreach($issues['issues'] as $issue)
                    <a href="{{ $issue['url'] }}" target="_blank"
                       class="flex items-start gap-2 text-sm hover:bg-gray-800 rounded p-1.5 -mx-1.5 transition-colors">
                        <span class="{{ $issue['state'] === 'open' ? 'text-green-400' : 'text-purple-400' }} shrink-0 mt-0.5">
                            {{ $issue['state'] === 'open' ? '●' : '✓' }}
                        </span>
                        <span class="text-gray-300 flex-1 truncate">#{{ $issue['number'] }} {{ $issue['title'] }}</span>
                        @foreach($issue['labels'] as $label)
                        <span class="text-xs px-1.5 py-0.5 rounded bg-gray-700 text-gray-400 shrink-0">{{ $label }}</span>
                        @endforeach
                    </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Right column: Event log --}}
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-medium text-gray-400">Recent Events</h2>
            <a href="{{ route('projects.events', $project) }}" class="text-xs text-gray-500 hover:text-gray-300">All →</a>
        </div>

        @if($events->isEmpty())
            <p class="text-sm text-gray-600">No events yet.</p>
        @else
            @foreach($events as $event)
                <x-event-item :event="$event" />
            @endforeach
        @endif
    </div>

</div>
@endsection
