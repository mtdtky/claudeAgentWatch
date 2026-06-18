@props(['status'])

@php
$classes = match($status) {
    'active' => 'bg-green-500/20 text-green-400 border-green-500/30',
    'error'  => 'bg-red-500/20 text-red-400 border-red-500/30',
    default  => 'bg-gray-500/20 text-gray-400 border-gray-500/30',
};
$dot = match($status) {
    'active' => 'bg-green-400',
    'error'  => 'bg-red-400',
    default  => 'bg-gray-400',
};
@endphp

<span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-medium border {{ $classes }}">
    <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
    {{ $status }}
</span>
