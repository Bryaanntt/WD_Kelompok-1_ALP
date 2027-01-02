@if (session('status') || $errors->any())
    <div class="max-w-7xl w-full mx-auto px-6 lg:px-12 mt-4 space-y-3">
        @if (session('status'))
            <div class="p-3.5 rounded-xl bg-tertiary-container border border-tertiary/20 text-on-tertiary-container text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-error-container border border-error/20 text-on-error-container text-sm">
                <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                <ul class="list-disc pl-5 space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
