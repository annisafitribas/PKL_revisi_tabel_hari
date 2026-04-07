@props(['status'])

@if ($status)
    <div class="flex flex-col items-center gap-3 mb-4">

        {{-- LOGO --}}
        @php
            $logoPath = \App\Models\Konfigurasi::first()->logo ?? null;

            $logo = $logoPath ? asset('storage/' . $logoPath) : asset('favicon.png');
        @endphp

        <img src="{{ $logo }}" alt="Logo" class="w-16 h-16 object-contain">

        {{-- STATUS MESSAGE --}}
        <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600 text-center']) }}>
            {{ $status }}
        </div>

    </div>
@endif
