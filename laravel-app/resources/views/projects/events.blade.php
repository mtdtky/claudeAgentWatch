@extends('layouts.app')

@section('title', $project->name . ' Events — Agent Watch')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('projects.show', $project) }}" class="text-gray-500 hover:text-gray-300 text-sm">← {{ $project->name }}</a>
    <span class="text-gray-700">/</span>
    <h1 class="text-xl font-semibold">Event Log</h1>
</div>

<div class="bg-gray-900 border border-gray-800 rounded-xl p-4">
    @if($events->isEmpty())
        <p class="text-sm text-gray-500 text-center py-8">No events recorded yet.</p>
    @else
        @foreach($events as $event)
            <x-event-item :event="$event" />
        @endforeach

        <div class="mt-4">
            {{ $events->links() }}
        </div>
    @endif
</div>
@endsection
