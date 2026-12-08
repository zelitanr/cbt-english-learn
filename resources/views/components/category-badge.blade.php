@props([
    'name' => null,
    'fallback' => 'Umum',
    'label' => null,
])

@php
    $categoryName = trim((string) ($name ?? ''));
    $normalized = strtolower($categoryName);

    $groupClass = match ($normalized) {
        'grammar', 'reading' => 'badge-cat-blue',
        'vocabulary', 'writing' => 'badge-cat-yellow',
        'speaking', 'listening' => 'badge-cat-sage',
        default => 'badge-cat-blue',
    };

    $displayText = $label ?? ($categoryName !== '' ? $categoryName : $fallback);
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . $groupClass]) }}>{{ $displayText }}</span>
