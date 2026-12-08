@php
    $flashes = [];
    foreach (['success' => ['check-circle-2', 'emerald'], 'info' => ['info', 'blue'], 'warning' => ['alert-triangle', 'amber'], 'error' => ['circle-x', 'red']] as $key => [$icon, $color]) {
        if (session($key)) {
            $flashes[] = ['type' => $key, 'icon' => $icon, 'color' => $color, 'message' => session($key)];
        }
    }
@endphp

@if ($flashes || $errors->any())
    <div class="fixed right-4 top-24 z-[60] flex w-[calc(100%-2rem)] max-w-md flex-col gap-2">
        @foreach ($flashes as $flash)
            <div data-flash class="flex items-start gap-3 rounded-2xl border bg-white p-4 shadow-xl shadow-slate-900/10 {{ $flash['color'] === 'emerald' ? 'border-emerald-200' : ($flash['color'] === 'red' ? 'border-red-200' : ($flash['color'] === 'amber' ? 'border-amber-200' : 'border-blue-200')) }}">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $flash['color'] === 'emerald' ? 'bg-emerald-50 text-emerald-600' : ($flash['color'] === 'red' ? 'bg-red-50 text-red-600' : ($flash['color'] === 'amber' ? 'bg-amber-50 text-amber-600' : 'bg-blue-50 text-blue-600')) }}">
                    <i data-lucide="{{ $flash['icon'] }}" class="h-[18px] w-[18px]"></i>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-800">{{ $flash['type'] === 'success' ? 'Berhasil' : ($flash['type'] === 'error' ? 'Gagal' : ucfirst($flash['type'])) }}</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-slate-500">{{ $flash['message'] }}</p>
                </div>
                <button type="button" data-flash-close class="text-slate-400 transition hover:text-slate-600">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        @endforeach

        @if ($errors->any())
            <div data-flash class="flex items-start gap-3 rounded-2xl border border-red-200 bg-white p-4 shadow-xl shadow-slate-900/10">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <i data-lucide="circle-x" class="h-[18px] w-[18px]"></i>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-slate-800">Periksa kembali isian Anda</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs leading-relaxed text-slate-500">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" data-flash-close class="text-slate-400 transition hover:text-slate-600">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        @endif
    </div>
@endif
