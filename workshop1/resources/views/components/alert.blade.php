@if (session('success'))
    <div role="status" class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 wrap-anywhere text-green-800">
        {{ session('success') }}
    </div>
@endif
