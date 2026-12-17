@props([
    'user' => null,
    'size' => 'md',
    'bg' => 'bg-blue-600',
    'rounded' => 'rounded-xl',
])

@php
    $sizeClasses = match ($size) {
        'xs' => 'w-7 h-7 text-[10px]',
        'sm' => 'w-8 h-8 text-[11px]',
        'lg' => 'w-16 h-16 text-xl',
        'xl' => 'w-20 h-20 text-2xl',
        default => 'w-9 h-9 text-xs',
    };

    $avatarUrl = $user?->avatarUrl();
    $initials = $user ? $user->initials() : 'NX';
    $altName = $user?->name ?? 'Pengguna';
@endphp

@if ($avatarUrl)
    <img src="{{ $avatarUrl }}" alt="{{ $altName }}"
         {{ $attributes->merge(['class' => "{$sizeClasses} {$rounded} object-cover shadow-sm shrink-0 bg-slate-200"]) }}>
@else
    <div {{ $attributes->merge(['class' => "{$sizeClasses} {$rounded} {$bg} text-white font-bold flex items-center justify-center shadow-sm shrink-0"]) }}>
        {{ $initials }}
    </div>
@endif
