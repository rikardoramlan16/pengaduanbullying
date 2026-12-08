@props(['status', 'showIcon' => true])

@php
    $label = \App\Models\Pengaduan::statusOptions()[$status] ?? ucfirst($status);
    $color = \App\Models\Pengaduan::statusColors()[$status] ?? 'bg-slate-50 text-slate-700 ring-slate-600/20';
    $icon = \App\Models\Pengaduan::statusIcons()[$status] ?? 'circle';
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$color]) }}>
    @if ($showIcon)
        <i data-lucide="{{ $icon }}" class="h-3 w-3"></i>
    @endif
    {{ $label }}
</span>
