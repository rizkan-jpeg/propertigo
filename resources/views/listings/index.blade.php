<x-layouts.public title="Cari properti">
    <div class="mx-auto max-w-[1240px] px-6 pt-10">
        <p class="eyebrow">{{ isset($f['purpose']) ? \App\Models\Listing::PURPOSES[$f['purpose']] : 'Semua listing' }}</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $listings->total() }} properti {{ isset($f['city']) ? 'di '.$f['city'] : 'ditemukan' }}</h1>

        <form class="mt-6 grid gap-3 rounded-[var(--radius-panel)] border border-line bg-surface p-4 sm:grid-cols-3 lg:grid-cols-7" data-autosubmit>
            <select name="purpose" class="input" aria-label="Tujuan"><option value="">Beli / sewa</option>@foreach (\App\Models\Listing::PURPOSES as $k => $v)<option value="{{ $k }}" @selected(($f['purpose'] ?? '') === $k)>{{ $v }}</option>@endforeach</select>
            <select name="type" class="input" aria-label="Tipe"><option value="">Semua tipe</option>@foreach (\App\Models\Listing::TYPES as $k => $v)<option value="{{ $k }}" @selected(($f['type'] ?? '') === $k)>{{ $v }}</option>@endforeach</select>
            <select name="city" class="input" aria-label="Kota"><option value="">Semua kota</option>@foreach ($cities as $c)<option @selected(($f['city'] ?? '') === $c)>{{ $c }}</option>@endforeach</select>
            <input name="min" type="number" step="50000000" min="0" class="input" placeholder="Harga min" value="{{ $f['min'] ?? '' }}" aria-label="Harga minimum">
            <input name="max" type="number" step="50000000" min="0" class="input" placeholder="Harga maks" value="{{ $f['max'] ?? '' }}" aria-label="Harga maksimum">
            <select name="beds" class="input" aria-label="Kamar tidur"><option value="">Kamar tidur</option>@foreach ([1, 2, 3, 4] as $b)<option value="{{ $b }}" @selected(($f['beds'] ?? '') == $b)>{{ $b }}+ KT</option>@endforeach</select>
            <select name="sort" class="input" aria-label="Urutkan"><option value="new">Terbaru</option><option value="cheap" @selected(($f['sort'] ?? '') === 'cheap')>Termurah</option><option value="expensive" @selected(($f['sort'] ?? '') === 'expensive')>Termahal</option></select>
        </form>

        @if ($listings->isEmpty())
            <div class="panel mt-8"><x-empty title="Tidak ada properti yang cocok" icon="search">Coba longgarkan filter harga atau kota. <a href="{{ route('listings.index') }}" class="font-semibold text-accent underline">Reset filter</a></x-empty></div>
        @else
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach ($listings as $l)<x-listing-card :listing="$l" :saved="in_array($l->id, $saved)" />@endforeach</div>
            <div class="mt-8">{{ $listings->links() }}</div>
        @endif
    </div>
</x-layouts.public>
