@php $editing = $listing->exists; @endphp
<x-layouts.app :title="$editing ? 'Edit listing' : 'Listing baru'">
    <x-page-header eyebrow="Listing" :title="$editing ? $listing->title : 'Listing baru'" />
    <form method="POST" action="{{ $editing ? route('admin.listings.update', $listing) : route('admin.listings.store') }}" class="grid gap-6 lg:grid-cols-[1.5fr_1fr]">
        @csrf @if ($editing) @method('PUT') @endif
        <section class="panel grid gap-4 p-6 sm:grid-cols-2">
            <x-field class="sm:col-span-2" label="Judul" name="title" :value="$listing->title" />
            <x-field label="Tujuan" name="purpose" type="select" :options="\App\Models\Listing::PURPOSES" :value="$listing->purpose" />
            <x-field label="Tipe" name="type" type="select" :options="\App\Models\Listing::TYPES" :value="$listing->type" />
            <x-field label="Kota" name="city" :value="$listing->city" />
            <x-field label="Kawasan / kecamatan" name="district" :value="$listing->district" />
            <x-field label="Harga (Rp; sewa = per bulan)" name="price" type="number" :value="$listing->price" />
            <x-field label="Sertifikat" name="certificate" type="select" :options="['' => '—'] + array_combine(\App\Models\Listing::CERTIFICATES, \App\Models\Listing::CERTIFICATES)" :value="$listing->certificate" />
            <x-field label="Luas tanah (m²)" name="land_area" type="number" :value="$listing->land_area" />
            <x-field label="Luas bangunan (m²)" name="building_area" type="number" :value="$listing->building_area" hint="Wajib kecuali tipe tanah" />
            <x-field label="Kamar tidur" name="bedrooms" type="number" :value="$listing->bedrooms ?? 0" />
            <x-field label="Kamar mandi" name="bathrooms" type="number" :value="$listing->bathrooms ?? 0" />
            <x-field class="sm:col-span-2" label="Deskripsi" name="description" type="textarea" rows="6" :value="$listing->description" />
        </section>
        <section class="space-y-6">
            <div class="panel grid gap-4 p-6">
                <x-field label="Status" name="status" type="select" :options="\App\Models\Listing::STATUSES" :value="$listing->status" hint="Draf tidak tampil di situs publik" />
                <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="featured" value="1" @checked(old('featured', $listing->featured)) class="size-4 accent-[#d9653b]"> Tampilkan sebagai unggulan</label>
            </div>
            <div class="panel p-6">
                <x-field label="Foto (ID Unsplash, pisahkan dengan koma)" name="photos_text" type="textarea" rows="4" :value="implode(', ', $listing->photos ?? [])" hint="Maks. 6 foto. Foto pertama jadi sampul." />
                @error('photos')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                @foreach ($errors->get('photos.*') as $m)<p class="mt-1 text-xs text-danger">{{ $m[0] }}</p>@endforeach
                @if ($listing->photos)<div class="mt-4 grid grid-cols-3 gap-2">@foreach ($listing->photos as $i => $p)<img src="{{ $listing->photoUrl($i, 200, 150) }}" alt="" class="aspect-[4/3] rounded-lg object-cover">@endforeach</div>@endif
            </div>
            <div class="flex gap-3"><button class="btn btn-primary flex-1">{{ $editing ? 'Simpan perubahan' : 'Tambah listing' }}</button><a href="{{ route('admin.listings.index') }}" class="btn btn-ghost">Batal</a></div>
        </section>
    </form>
</x-layouts.app>
