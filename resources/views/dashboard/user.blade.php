<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Halo, {{ Str::before(auth()->user()->name, ' ') }}" title="Rencana pindahanmu" subtitle="Survei terjadwal, properti tersimpan, dan listing baru.">
        <x-slot:actions><a href="{{ route('listings.index') }}" class="btn btn-primary"><x-icon name="search" /> Cari properti</a></x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_1.3fr]">
        <section class="panel">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Survei mendatang</p><a href="{{ route('viewings.index') }}" class="text-xs font-semibold text-accent underline">Semua jadwal</a></div>
            @forelse ($upcoming as $v)
                <a href="{{ route('listings.show', $v->listing) }}" class="flex items-center gap-4 border-b border-line px-5 py-4 last:border-0 hover:bg-paper/60">
                    <div class="w-14 shrink-0 rounded-xl bg-ink py-2 text-center text-white"><p class="text-[10px] font-semibold uppercase">{{ $v->date->translatedFormat('M') }}</p><p class="text-xl font-extrabold leading-none">{{ $v->date->format('j') }}</p></div>
                    <div class="min-w-0 flex-1"><p class="truncate font-semibold">{{ $v->listing->title }}</p><p class="text-sm text-muted">{{ $v->date->translatedFormat('l') }}, {{ $v->time }} · {{ $v->listing->city }}</p></div>
                    <x-badge :tone="\App\Models\Viewing::TONES[$v->status]">{{ \App\Models\Viewing::STATUSES[$v->status] }}</x-badge>
                </a>
            @empty
                <x-empty title="Belum ada survei" icon="calendar">Pilih properti lalu tentukan jam survei.</x-empty>
            @endforelse
        </section>
        <section>
            <div class="mb-3 flex items-center justify-between"><p class="font-semibold">Tersimpan</p><a href="{{ route('saved') }}" class="text-xs font-semibold text-accent underline">Lihat semua</a></div>
            @if ($saved->isEmpty())
                <div class="panel"><x-empty title="Belum ada favorit" icon="tag">Tekan ikon hati di kartu properti.</x-empty></div>
            @else
                <div class="grid gap-4 sm:grid-cols-2">@foreach ($saved as $l)
                    <a href="{{ route('listings.show', $l) }}" class="flex gap-3 rounded-[var(--radius-panel)] border border-line bg-surface p-2.5 hover:shadow-md">
                        <img src="{{ $l->photoUrl(0, 240, 200) }}" alt="" class="size-20 shrink-0 rounded-xl object-cover">
                        <div class="min-w-0 py-1"><p class="font-extrabold">{{ $l->priceLabel() }}</p><p class="truncate text-sm font-medium">{{ $l->title }}</p><p class="text-xs text-muted">{{ $l->city }}</p></div>
                    </a>
                @endforeach</div>
            @endif
        </section>
    </div>

    <p class="mb-3 mt-10 font-semibold">Baru masuk</p>
    <div class="grid gap-6 md:grid-cols-3">@foreach ($fresh as $l)<x-listing-card :listing="$l" :saved="$saved->contains($l)" />@endforeach</div>
</x-layouts.app>
