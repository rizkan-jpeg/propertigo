<x-layouts.app title="Listing">
    <x-page-header eyebrow="Inventori" title="Listing properti" :subtitle="$listings->count().' listing'">
        <x-slot:actions><a href="{{ route('admin.listings.create') }}" class="btn btn-primary"><x-icon name="plus" /> Listing baru</a></x-slot:actions>
    </x-page-header>
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.listings.index') }}" @class(['btn btn-sm', 'btn-primary' => ! $status, 'btn-ghost' => $status])>Semua</a>
        @foreach (\App\Models\Listing::STATUSES as $k => $v)<a href="{{ route('admin.listings.index', ['status' => $k]) }}" @class(['btn btn-sm', 'btn-primary' => $status === $k, 'btn-ghost' => $status !== $k])>{{ $v }}</a>@endforeach
    </div>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Properti</th><th>Harga</th><th>Status</th><th class="text-right">Minat</th><th></th></tr></thead>
            <tbody>
            @forelse ($listings as $l)
                <tr>
                    <td><div class="flex items-center gap-3"><img src="{{ $l->photoUrl(0, 120, 90) }}" alt="" class="h-11 w-14 rounded-lg object-cover"><div><p class="font-semibold">{{ $l->title }} @if ($l->featured)<span class="text-accent" title="Unggulan">★</span>@endif</p><p class="text-xs text-muted">{{ \App\Models\Listing::PURPOSES[$l->purpose] }} · {{ \App\Models\Listing::TYPES[$l->type] }} · {{ $l->city }}</p></div></div></td>
                    <td class="whitespace-nowrap font-semibold">{{ $l->priceLabel() }}</td>
                    <td><x-badge :tone="\App\Models\Listing::TONES[$l->status]">{{ \App\Models\Listing::STATUSES[$l->status] }}</x-badge></td>
                    <td class="whitespace-nowrap text-right text-xs text-muted">{{ $l->views }} lihat · {{ $l->saved_by_count }} simpan · {{ $l->viewings_count }} survei</td>
                    <td class="whitespace-nowrap text-right"><a href="{{ route('admin.listings.edit', $l) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.listings.destroy', $l) }}" class="inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" data-confirm="Hapus listing ini beserta jadwal survei?">Hapus</button></form></td>
                </tr>
            @empty
                <tr><td colspan="5"><x-empty title="Tidak ada listing" icon="home" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
