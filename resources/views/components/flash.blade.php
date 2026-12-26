@if (session('success'))
    <div role="status" class="fast-alert-in mb-6 rounded-md border border-teal-ok/30 bg-teal-tint px-4 py-3 text-sm text-teal-ok">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div role="alert" class="fast-alert-in mb-6 rounded-md border border-crimson/30 bg-crimson-tint px-4 py-3 text-sm text-crimson">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="fast-alert-in mb-6 rounded-md border border-crimson/30 bg-crimson-tint px-4 py-3 text-sm text-crimson">
        <p class="font-medium">Periksa kembali data yang dimasukkan:</p>
        <ul class="mt-1.5 list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif