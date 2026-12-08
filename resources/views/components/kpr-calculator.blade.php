@props(['price', 'dark' => false])
<div {{ $attributes->class('grid gap-4') }} data-kpr>
    <div class="grid gap-4 sm:grid-cols-2">
        <label class="block"><span @class(['label', 'text-white/70' => $dark])>Harga properti (Rp)</span><input type="number" step="1000000" min="0" value="{{ $price }}" data-k="price" @class(['input', 'border-white/15 bg-white/10 text-white' => $dark])></label>
        <label class="block"><span @class(['label', 'text-white/70' => $dark])>Uang muka (%)</span><input type="number" min="0" max="90" value="20" data-k="dp" @class(['input', 'border-white/15 bg-white/10 text-white' => $dark])></label>
        <label class="block"><span @class(['label', 'text-white/70' => $dark])>Bunga per tahun (%)</span><input type="number" step="0.1" min="0" max="30" value="7.5" data-k="rate" @class(['input', 'border-white/15 bg-white/10 text-white' => $dark])></label>
        <label class="block"><span @class(['label', 'text-white/70' => $dark])>Tenor (tahun)</span><select data-k="years" @class(['input', 'border-white/15 bg-white/10 text-white [&>option]:text-ink' => $dark])>@foreach ([5, 10, 15, 20, 25] as $y)<option @selected($y === 15)>{{ $y }}</option>@endforeach</select></label>
    </div>
    <div @class(['flex flex-wrap items-end justify-between gap-3 rounded-2xl p-5', 'bg-white/10' => $dark, 'bg-sand' => ! $dark])>
        <div><p @class(['text-xs font-semibold uppercase tracking-wider', 'text-white/60' => $dark, 'text-muted' => ! $dark])>Cicilan per bulan</p><p class="mt-1 text-3xl font-extrabold tracking-tight" data-out="monthly">—</p></div>
        <p @class(['text-right text-xs', 'text-white/60' => $dark, 'text-muted' => ! $dark])>Pokok pinjaman <span class="font-semibold" data-out="loan">—</span></p>
    </div>
</div>
