<div id="{{ $id }}" class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4 [&.open]:flex">
    <div role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title"
         class="modal-dialog w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
        <div class="modal-header mb-4 flex items-center justify-between">
            <h2 id="{{ $id }}-title" class="text-lg font-semibold"></h2>
            <button type="button" class="modal-close cursor-pointer px-2 text-2xl" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body wrap-anywhere [&_form]:space-y-3"></div>
    </div>
</div>
