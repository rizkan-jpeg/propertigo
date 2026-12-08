<x-layouts.app title="Jadwal survei">
    <x-page-header eyebrow="Survei" title="Jadwal survei saya" subtitle="Batalkan jika berhalangan agar slot bisa dipakai orang lain." />
    <div class="panel overflow-x-auto">
        @if ($viewings->isEmpty())
            <x-empty title="Belum ada jadwal survei" icon="calendar" />
        @else
        <table class="table">
            <thead><tr><th>Properti</th><th>Jadwal</th><th>Status</th><th>Catatan agen</th><th></th></tr></thead>
            <tbody>
            @foreach ($viewings as $v)
                <tr>
                    <td><a href="{{ route('listings.show', $v->listing) }}" class="flex items-center gap-3"><img src="{{ $v->listing->photoUrl(0, 120, 90) }}" alt="" class="h-11 w-14 rounded-lg object-cover"><span><span class="block font-semibold">{{ $v->listing->title }}</span><span class="text-xs text-muted">{{ $v->listing->district }}, {{ $v->listing->city }}</span></span></a></td>
                    <td class="whitespace-nowrap text-sm">{{ $v->date->translatedFormat('D, j M Y') }}<br><span class="text-muted">{{ $v->time }} WIB</span></td>
                    <td><x-badge :tone="\App\Models\Viewing::TONES[$v->status]">{{ \App\Models\Viewing::STATUSES[$v->status] }}</x-badge></td>
                    <td class="max-w-56 text-sm text-muted">{{ $v->agent_note ?: '—' }}</td>
                    <td class="text-right">@if (in_array($v->status, \App\Models\Viewing::ACTIVE))<form method="POST" action="{{ route('viewings.cancel', $v) }}">@csrf<button class="btn btn-ghost btn-sm" data-confirm="Batalkan survei ini?">Batalkan</button></form>@endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
</x-layouts.app>
