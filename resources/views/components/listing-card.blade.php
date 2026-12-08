@props(['listing', 'saved' => false])
<article {{ $attributes->class('group relative overflow-hidden rounded-[var(--radius-panel)] border border-line bg-surface transition hover:-translate-y-0.5 hover:shadow-[0_18px_40px_-24px_rgba(19,41,75,.45)]') }}>
    <a href="{{ route('listings.show', $listing) }}" class="block">
        <div class="relative aspect-[4/3] overflow-hidden bg-sand">
            <img src="{{ $listing->photoUrl(0, 720, 540) }}" alt="{{ $listing->title }}" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-[1.03]">
            <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-ink">{{ \App\Models\Listing::PURPOSES[$listing->purpose] }} · {{ \App\Models\Listing::TYPES[$listing->type] }}</span>
            @if ($listing->status === 'reserved')<span class="absolute bottom-3 left-3 rounded-full bg-accent px-2.5 py-1 text-[11px] font-bold text-white">Dalam negosiasi</span>@endif
        </div>
        <div class="p-4">
            <p class="text-xl font-extrabold tracking-tight">{{ $listing->priceLabel() }}</p>
            <p class="mt-1 line-clamp-1 font-semibold">{{ $listing->title }}</p>
            <p class="mt-0.5 text-sm text-muted">{{ $listing->district }}, {{ $listing->city }}</p>
            <p class="mt-3 border-t border-line pt-3 text-xs font-medium text-muted">{{ $listing->specLine() }}</p>
        </div>
    </a>
    @auth
        @if (auth()->user()->role === 'user')
            <form method="POST" action="{{ route('listings.save', $listing) }}" class="absolute right-3 top-3">@csrf
                <button class="grid size-9 place-items-center rounded-full bg-white/95 shadow-sm {{ $saved ? 'text-accent' : 'text-ink/60 hover:text-accent' }}" aria-label="{{ $saved ? 'Hapus dari favorit' : 'Simpan ke favorit' }}">
                    <svg viewBox="0 0 24 24" class="size-[18px]" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/></svg>
                </button>
            </form>
        @endif
    @endauth
</article>
