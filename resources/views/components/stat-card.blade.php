@props(['label', 'value', 'icon' => 'activity', 'tone' => 'blue', 'hint' => null, 'href' => null])

@php
    $tones = [
        'blue' => 'bg-blue-50 text-blue-600 ring-blue-100',
        'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
        'red' => 'bg-red-50 text-red-600 ring-red-100',
        'violet' => 'bg-violet-50 text-violet-600 ring-violet-100',
        'sky' => 'bg-sky-50 text-sky-600 ring-sky-100',
        'slate' => 'bg-slate-100 text-slate-600 ring-slate-200',
    ];
    $toneClass = $tones[$tone] ?? $tones['blue'];
@endphp

<div class="card group relative overflow-hidden p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-slate-900/5">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1.5 flex items-center gap-1 text-[11px] font-medium text-slate-400">{{ $hint }}</p>
            @endif
        </div>
        <span class="stat-icon ring-1 {{ $toneClass }}">
            <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
        </span>
    </div>
    @if ($href)
        <a href="{{ $href }}" class="absolute inset-0" aria-label="{{ $label }}"></a>
    @endif
</div>
