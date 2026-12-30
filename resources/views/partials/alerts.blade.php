<div class="max-w-6xl w-full mx-auto px-4 sm:px-6 mt-4 space-y-3">
    @if (session('status'))
        <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
            <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>