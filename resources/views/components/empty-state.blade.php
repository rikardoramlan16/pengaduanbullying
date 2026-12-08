@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'description' => null])

<div class="flex flex-col items-center justify-center px-6 py-12 text-center">
    <span class="flex h-16 w-16 items-center justify-center rounded-3xl bg-slate-100 text-slate-400">
        <i data-lucide="{{ $icon }}" class="h-7 w-7"></i>
    </span>
    <p class="mt-4 text-sm font-bold text-slate-700">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 max-w-sm text-xs leading-relaxed text-slate-400">{{ $description }}</p>
    @endif
    @if (trim($slot ?? '') !== '')
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
