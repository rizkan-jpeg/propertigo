<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Kantor agen" title="Ringkasan listing & survei" :subtitle="now()->translatedFormat('l, j F Y')">
        <x-slot:actions><a href="{{ route('admin.listings.create') }}" class="btn btn-primary"><x-icon name="plus" /> Listing baru</a></x-slot:actions>
    </x-page-header>
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-stat class="panel p-5" label="Listing aktif" :value="$stats['active']" hint="tersedia + negosiasi" />
        <div class="panel bg-accent p-5 text-white"><p class="eyebrow text-white/80">Menunggu konfirmasi</p><p class="mt-2 font-display text-[34px] font-semibold leading-none">{{ $stats['pending'] }}</p><a href="{{ route('admin.viewings.index', ['status' => 'pending']) }}" class="mt-2 inline-block text-xs font-semibold underline">Proses sekarang</a></div>
        <x-stat class="panel p-5" label="Survei 7 hari" :value="$stats['week']" hint="sudah terjadwal" />
        <x-stat class="panel p-5" label="Closing 30 hari" :value="$stats['closed']" hint="terjual / tersewa" />
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.3fr_1fr]">
        <section class="panel">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Agenda survei minggu ini</p><a href="{{ route('admin.viewings.index', ['status' => 'confirmed']) }}" class="text-xs font-semibold text-accent underline">Semua</a></div>
            @forelse ($agenda as $v)
                <div class="flex items-center gap-4 border-b border-line px-5 py-3 last:border-0">
                    <div class="w-24 shrink-0 text-sm"><p class="font-semibold">{{ $v->date->translatedFormat('D, j M') }}</p><p class="text-muted">{{ $v->time }}</p></div>
                    <div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold">{{ $v->listing->title }}</p><p class="truncate text-xs text-muted">{{ $v->user->name }} · {{ $v->phone }}</p></div>
                </div>
            @empty
                <x-empty title="Tidak ada survei terjadwal" icon="calendar" />
            @endforelse
        </section>
        <section class="panel">
            <p class="border-b border-line px-5 py-4 font-semibold">Permintaan baru</p>
            @forelse ($pending as $v)
                <div class="border-b border-line px-5 py-3 last:border-0">
                    <p class="truncate text-sm font-semibold">{{ $v->user->name }}</p>
                    <p class="truncate text-xs text-muted">{{ $v->listing->title }} · {{ $v->date->translatedFormat('j M') }}, {{ $v->time }}</p>
                </div>
            @empty
                <x-empty title="Semua permintaan sudah diproses" icon="check" />
            @endforelse
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.3fr_1fr]">
        <section class="panel overflow-x-auto">
            <p class="border-b border-line px-5 py-4 font-semibold">Paling diminati</p>
            <table class="table">
                <thead><tr><th>Listing</th><th class="text-right">Dilihat</th><th class="text-right">Disimpan</th><th class="text-right">Survei</th></tr></thead>
                <tbody>@foreach ($popular as $l)
                    <tr><td><a href="{{ route('admin.listings.edit', $l) }}" class="flex items-center gap-3"><img src="{{ $l->photoUrl(0, 100, 80) }}" alt="" class="h-9 w-12 rounded-md object-cover"><span><span class="block text-sm font-semibold">{{ $l->title }}</span><span class="text-xs text-muted">{{ $l->priceLabel() }}</span></span></a></td><td class="text-right tabular-nums">{{ $l->views }}</td><td class="text-right tabular-nums">{{ $l->saved_by_count }}</td><td class="text-right tabular-nums">{{ $l->viewings_count }}</td></tr>
                @endforeach</tbody>
            </table>
        </section>
        <section class="panel p-5">
            <p class="font-semibold">Sebaran per kota</p>
            @php $max = max(1, $byCity->max('n')); @endphp
            <div class="mt-5 space-y-3">@foreach ($byCity as $c)
                <div><div class="flex justify-between text-sm"><span class="font-medium">{{ $c->city }}</span><span class="text-muted">{{ $c->sale }} jual · {{ $c->n - $c->sale }} sewa</span></div>
                <div class="mt-1.5 flex h-2.5 overflow-hidden rounded-full bg-sand" style="width: {{ round($c->n / $max * 100) }}%"><span class="bg-ink" style="width: {{ round($c->sale / $c->n * 100) }}%"></span><span class="flex-1 bg-accent"></span></div></div>
            @endforeach</div>
            <p class="mt-5 flex gap-4 text-xs text-muted"><span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-ink"></span>Dijual</span><span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-accent"></span>Disewa</span></p>
        </section>
    </div>
</x-layouts.app>
