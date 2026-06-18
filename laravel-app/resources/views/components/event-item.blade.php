@props(['event'])

@php
$icon = match($event->type) {
    'file_edit'   => '✏️',
    'file_create' => '📄',
    'bash_exec'   => '⚡',
    'error'       => '🔴',
    'stop'        => '⏹️',
    default       => '•',
};
$color = match($event->type) {
    'error' => 'text-red-400',
    'stop'  => 'text-yellow-400',
    default => 'text-gray-400',
};
@endphp

<div class="flex items-start gap-3 py-2 border-b border-gray-800 last:border-0">
    <span class="text-sm mt-0.5 shrink-0">{{ $icon }}</span>
    <div class="flex-1 min-w-0">
        <p class="text-sm {{ $color }} truncate">{{ $event->summary ?? $event->type }}</p>
        <p class="text-xs text-gray-600 mt-0.5">{{ $event->occurred_at->diffForHumans() }}</p>
    </div>
</div>
