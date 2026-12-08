<div id="confirm-modal" class="fixed inset-0 z-[90] hidden">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-confirm-cancel></div>
    <div class="absolute inset-x-4 top-1/2 mx-auto max-w-md -translate-y-1/2 rounded-3xl bg-white p-6 shadow-2xl sm:inset-x-auto sm:left-1/2 sm:-translate-x-1/2">
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
            <i data-lucide="alert-triangle" class="h-6 w-6"></i>
        </div>
        <h3 id="confirm-title" class="mt-4 text-lg font-bold text-slate-900">Konfirmasi Tindakan</h3>
        <p id="confirm-message" class="mt-1.5 text-sm leading-relaxed text-slate-500">Apakah Anda yakin ingin melanjutkan?</p>
        <div class="mt-6 flex items-center justify-end gap-2">
            <button type="button" data-confirm-cancel class="btn-secondary">Batal</button>
            <button type="button" id="confirm-ok" class="btn bg-brand-600 text-white hover:bg-brand-700">Ya, Lanjutkan</button>
        </div>
    </div>
</div>
