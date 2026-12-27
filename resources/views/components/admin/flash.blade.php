@if (session('status'))
    <div x-data="{ show: true }" x-show="show" x-cloak role="status" class="mb-5 flex items-start justify-between gap-3 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
        <span>{{ session('status') }}</span>
        <button type="button" x-on:click="show = false" aria-label="Tutup pesan" class="font-bold leading-none">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div x-data="{ show: true }" x-show="show" x-cloak role="alert" class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="font-semibold">Terdapat kesalahan pada input Anda:</p>
                <ul class="mt-1 list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" x-on:click="show = false" aria-label="Tutup pesan" class="font-bold leading-none">&times;</button>
        </div>
    </div>
@endif
