<x-layouts.public :title="$listing->title" :description="$listing->title.' — '.$listing->priceLabel().', '.$listing->district.', '.$listing->city.'.'">
    <div class="mx-auto max-w-[1240px] px-6 pt-8">
        <a href="{{ route('listings.index', ['purpose' => $listing->purpose]) }}" class="text-sm font-medium text-muted hover:text-ink">← Kembali ke pencarian</a>
        <div class="mt-4 grid gap-3 sm:grid-cols-[2fr_1fr]">
            <img src="{{ $listing->photoUrl(0, 1200, 800) }}" alt="{{ $listing->title }}" class="aspect-[3/2] w-full rounded-[var(--radius-panel)] object-cover">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-1">
                <img src="{{ $listing->photoUrl(1, 700, 460) }}" alt="Interior {{ $listing->title }}" class="aspect-[3/2] w-full rounded-[var(--radius-panel)] object-cover sm:h-full">
                <img src="{{ $listing->photoUrl(2, 700, 460) }}" alt="Ruang lain {{ $listing->title }}" class="aspect-[3/2] w-full rounded-[var(--radius-panel)] object-cover sm:h-full">
            </div>
        </div>

        <div class="mt-8 grid gap-10 lg:grid-cols-[1.6fr_1fr]">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge tone="brand">{{ \App\Models\Listing::PURPOSES[$listing->purpose] }}</x-badge>
                    <x-badge>{{ \App\Models\Listing::TYPES[$listing->type] }}</x-badge>
                    <x-badge :tone="\App\Models\Listing::TONES[$listing->status]">{{ \App\Models\Listing::STATUSES[$listing->status] }}</x-badge>
                    <span class="text-xs text-muted">{{ number_format($listing->views) }}× dilihat</span>
                </div>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $listing->title }}</h1>
                <p class="mt-1 text-muted">{{ $listing->district }}, {{ $listing->city }}</p>
                <p class="mt-4 text-4xl font-extrabold tracking-tight text-accent">{{ $listing->priceLabel() }}</p>

                <dl class="mt-8 grid grid-cols-2 gap-px overflow-hidden rounded-[var(--radius-panel)] border border-line bg-line sm:grid-cols-3">
                    @foreach (['Kamar tidur' => $listing->bedrooms ?: '—', 'Kamar mandi' => $listing->bathrooms ?: '—', 'Luas bangunan' => $listing->building_area ? $listing->building_area.' m²' : '—', 'Luas tanah' => $listing->land_area ? $listing->land_area.' m²' : '—', 'Sertifikat' => $listing->certificate ?? '—', 'Harga / m²' => $listing->purpose === 'sale' && ($listing->building_area ?: $listing->land_area) ? rupiah(intdiv($listing->price, $listing->building_area ?: $listing->land_area), true) : '—'] as $k => $v)
                        <div class="bg-surface p-4"><dt class="text-xs text-muted">{{ $k }}</dt><dd class="mt-1 text-lg font-bold">{{ $v }}</dd></div>
                    @endforeach
                </dl>

                <h2 class="mt-10 text-xl font-bold">Deskripsi</h2>
                <div class="mt-3 space-y-3 leading-relaxed text-ink/80">{!! nl2br(e($listing->description)) !!}</div>

                @if ($listing->purpose === 'sale')
                    <div class="mt-10 rounded-[var(--radius-panel)] border border-line bg-surface p-6"><h2 class="text-xl font-bold">Simulasi KPR</h2><p class="mt-1 text-sm text-muted">Perkiraan anuitas, bukan penawaran bank.</p><x-kpr-calculator :price="$listing->price" class="mt-5" /></div>
                @endif
            </div>

            <aside class="lg:sticky lg:top-6 lg:self-start">
                <div class="rounded-[var(--radius-panel)] border border-line bg-surface p-6 shadow-[0_20px_50px_-35px_rgba(19,41,75,.6)]">
                    <p class="text-lg font-bold">Jadwalkan survei</p>
                    @guest
                        <p class="mt-2 text-sm text-muted">Masuk untuk memilih jam survei dan menyimpan properti ini.</p>
                        <a href="{{ route('login') }}" class="btn btn-primary mt-4 w-full">Masuk untuk survei</a>
                    @else
                        @if (auth()->user()->role !== 'user')
                            <p class="mt-2 text-sm text-muted">Masuk sebagai admin. <a class="font-semibold text-accent underline" href="{{ route('admin.listings.edit', $listing) }}">Edit listing</a></p>
                        @elseif ($myViewing)
                            <div class="mt-3 rounded-xl bg-sand p-4 text-sm"><p class="font-semibold">{{ $myViewing->date->translatedFormat('l, j F') }} · {{ $myViewing->time }}</p><p class="mt-1 text-muted">{{ \App\Models\Viewing::STATUSES[$myViewing->status] }}</p></div>
                            <a href="{{ route('viewings.index') }}" class="btn btn-ghost mt-3 w-full">Lihat jadwal saya</a>
                        @elseif ($listing->status !== 'available')
                            <p class="mt-2 text-sm text-muted">Properti ini sedang dalam negosiasi, survei baru ditutup sementara.</p>
                        @else
                            <form method="POST" action="{{ route('viewings.store', $listing) }}" class="mt-4 grid gap-3">@csrf
                                <x-field label="Tanggal" name="date" type="date" :value="today()->addDays(today()->addDay()->isSunday() ? 2 : 1)->toDateString()" hint="Senin–Sabtu, maks. 3 minggu ke depan" />
                                <div><p class="label">Jam</p><div class="grid grid-cols-3 gap-2">@foreach (\App\Models\Viewing::SLOTS as $s)<label class="cursor-pointer"><input type="radio" name="time" value="{{ $s }}" class="peer sr-only" @checked(old('time', '10:30') === $s)><span class="block rounded-lg border border-line py-2 text-center text-sm font-semibold peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white">{{ $s }}</span></label>@endforeach</div>@error('time')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror</div>
                                <x-field label="No. WhatsApp" name="phone" placeholder="0812 3456 7890" />
                                <x-field label="Catatan untuk agen" name="note" type="textarea" rows="2" />
                                <button class="btn btn-primary w-full">Kirim permintaan survei</button>
                            </form>
                        @endif
                        @if (auth()->user()->role === 'user')
                            <form method="POST" action="{{ route('listings.save', $listing) }}" class="mt-3">@csrf<button class="btn btn-ghost w-full">{{ $isSaved ? '♥ Tersimpan' : '♡ Simpan ke favorit' }}</button></form>
                        @endif
                    @endguest
                </div>
                <p class="mt-4 px-2 text-xs text-muted">Agen: Tim PropertiGo (fiktif). Proyek portofolio — tidak ada transaksi nyata.</p>
            </aside>
        </div>

        @if ($similar->isNotEmpty())
            <h2 class="mt-16 text-2xl font-extrabold tracking-tight">Serupa di sekitar</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-3">@foreach ($similar as $l)<x-listing-card :listing="$l" />@endforeach</div>
        @endif
    </div>
</x-layouts.public>
