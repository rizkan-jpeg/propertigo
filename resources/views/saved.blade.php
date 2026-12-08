<x-layouts.app title="Tersimpan">
    <x-page-header eyebrow="Favorit" title="Properti tersimpan" :subtitle="$listings->count().' properti'" />
    @if ($listings->isEmpty())
        <div class="panel"><x-empty title="Belum ada favorit" icon="tag"><a href="{{ route('listings.index') }}" class="font-semibold text-accent underline">Mulai mencari</a></x-empty></div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">@foreach ($listings as $l)<x-listing-card :listing="$l" saved />@endforeach</div>
    @endif
</x-layouts.app>
