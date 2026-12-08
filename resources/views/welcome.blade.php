<x-layouts.public>
    <section class="relative overflow-hidden">
        <div class="mx-auto grid max-w-[1240px] items-center gap-10 px-6 pb-16 pt-12 lg:grid-cols-[1.05fr_1fr] lg:pt-16">
            <div class="fade-up">
                <p class="eyebrow text-accent">Rumah · apartemen · ruko · tanah</p>
                <h1 class="mt-4 text-[42px] font-extrabold leading-[1.04] tracking-tight sm:text-[58px]">Temukan tempat yang terasa <span class="text-accent">seperti pulang.</span></h1>
                <p class="mt-5 max-w-lg text-lg text-muted">Saring listing per kota, harga, dan jumlah kamar. Simpan favorit, hitung cicilan KPR, lalu pilih jam survei langsung dari halaman properti.</p>
                <form action="{{ route('listings.index') }}" class="mt-8 grid gap-2 rounded-2xl border border-line bg-surface p-2 shadow-[0_20px_50px_-30px_rgba(19,41,75,.5)] sm:grid-cols-[1fr_1fr_1fr_auto]">
                    <select name="purpose" class="input border-0 bg-paper/60" aria-label="Tujuan"><option value="sale">Beli</option><option value="rent">Sewa</option></select>
                    <select name="type" class="input border-0 bg-paper/60" aria-label="Tipe"><option value="">Semua tipe</option>@foreach (\App\Models\Listing::TYPES as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select>
                    <select name="city" class="input border-0 bg-paper/60" aria-label="Kota"><option value="">Semua kota</option>@foreach ($cities as $c => $n)<option>{{ $c }}</option>@endforeach</select>
                    <button class="btn btn-primary px-6"><x-icon name="search" /> Cari</button>
                </form>
                <div class="mt-8 flex gap-8 text-sm"><div><p class="text-2xl font-extrabold">{{ $cities->sum() }}</p><p class="text-muted">listing aktif</p></div><div><p class="text-2xl font-extrabold">{{ $cities->count() }}</p><p class="text-muted">kota</p></div><div><p class="text-2xl font-extrabold">5</p><p class="text-muted">slot survei / hari</p></div></div>
            </div>
            <div class="relative fade-up">
                <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1100&h=1000&q=78" alt="Rumah modern dengan halaman" class="aspect-[11/10] w-full rounded-[28px] object-cover">
                <div class="absolute -bottom-6 left-6 right-6 flex items-center gap-4 rounded-2xl bg-surface p-4 shadow-xl sm:right-auto sm:w-80">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-accent/15 text-accent"><x-icon name="calendar" class="size-5" /></span>
                    <div><p class="text-sm font-bold">Survei Sabtu, 10.30</p><p class="text-xs text-muted">Konfirmasi agen dalam 1×24 jam</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-6 pt-10">
        <div class="mb-6 flex items-end justify-between"><div><p class="eyebrow">Pilihan minggu ini</p><h2 class="mt-2 text-3xl font-extrabold tracking-tight">Listing unggulan</h2></div><a href="{{ route('listings.index') }}" class="font-semibold text-accent hover:underline">Lihat semua →</a></div>
        <div class="grid gap-6 md:grid-cols-3">@foreach ($featured as $l)<x-listing-card :listing="$l" />@endforeach</div>
    </section>

    <section id="kpr" class="mx-auto mt-20 max-w-[1240px] px-6">
        <div class="grid overflow-hidden rounded-[28px] bg-ink text-white lg:grid-cols-[1fr_1.1fr]">
            <div class="p-8 sm:p-12">
                <p class="eyebrow text-accent">Simulasi KPR</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight">Berapa cicilan per bulan?</h2>
                <p class="mt-3 text-white/60">Perkiraan anuitas bunga tetap. Angka akhir tergantung bank dan profil kredit.</p>
                <x-kpr-calculator :price="1500000000" class="mt-8" dark />
            </div>
            <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1000&h=900&q=75" alt="" class="hidden h-full w-full object-cover lg:block">
        </div>
    </section>

    <section class="mx-auto mt-20 grid max-w-[1240px] gap-6 px-6 md:grid-cols-3">
        @foreach ([['search', 'Saring dengan jujur', 'Filter tujuan, tipe, kota, rentang harga, dan kamar tidur. Listing draf tidak pernah tampil di publik.'], ['tag', 'Simpan yang menarik', 'Tandai favorit dan bandingkan nanti dari dashboard pribadimu.'], ['calendar', 'Pilih jam survei', 'Lima slot per hari. Slot yang sudah dipesan calon pembeli lain otomatis tertolak.']] as [$i, $t, $d])
            <div class="rounded-[var(--radius-panel)] border border-line bg-surface p-6"><span class="grid size-11 place-items-center rounded-xl bg-sand text-ink"><x-icon :name="$i" class="size-5" /></span><p class="mt-4 text-lg font-bold">{{ $t }}</p><p class="mt-1 text-sm text-muted">{{ $d }}</p></div>
        @endforeach
    </section>
</x-layouts.public>
