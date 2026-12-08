<x-layouts.app title="Jadwal survei">
    <x-page-header eyebrow="Survei" title="Jadwal survei" subtitle="Konfirmasi permintaan, tandai selesai, dan beri catatan untuk calon pembeli." />
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.viewings.index') }}" @class(['btn btn-sm', 'btn-primary' => ! $status, 'btn-ghost' => $status])>Semua</a>
        @foreach (\App\Models\Viewing::STATUSES as $k => $v)<a href="{{ route('admin.viewings.index', ['status' => $k]) }}" @class(['btn btn-sm', 'btn-primary' => $status === $k, 'btn-ghost' => $status !== $k])>{{ $v }} <span class="opacity-60">{{ $counts[$k] ?? 0 }}</span></a>@endforeach
    </div>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Jadwal</th><th>Calon pembeli</th><th>Properti</th><th>Status & catatan</th></tr></thead>
            <tbody>
            @forelse ($viewings as $v)
                <tr>
                    <td class="whitespace-nowrap text-sm"><span class="font-semibold">{{ $v->date->translatedFormat('D, j M') }}</span><br><span class="text-muted">{{ $v->time }}</span></td>
                    <td class="text-sm"><p class="font-semibold">{{ $v->user->name }}</p><p class="text-muted">{{ $v->phone }}</p>@if ($v->note)<p class="mt-1 max-w-56 text-xs text-muted">“{{ $v->note }}”</p>@endif</td>
                    <td class="text-sm"><a href="{{ route('listings.show', $v->listing) }}" class="font-medium hover:underline">{{ $v->listing->title }}</a><p class="text-xs text-muted">{{ $v->listing->city }}</p></td>
                    <td>
                        <form method="POST" action="{{ route('admin.viewings.update', $v) }}" class="flex min-w-72 flex-wrap items-center gap-2">@csrf @method('PATCH')
                            <select name="status" class="input w-auto py-1.5 text-sm" aria-label="Status">@foreach (\App\Models\Viewing::STATUSES as $k => $label)<option value="{{ $k }}" @selected($v->status === $k)>{{ $label }}</option>@endforeach</select>
                            <input name="agent_note" value="{{ $v->agent_note }}" class="input flex-1 py-1.5 text-sm" placeholder="Catatan agen" aria-label="Catatan agen">
                            <button class="btn btn-primary btn-sm">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4"><x-empty title="Tidak ada jadwal" icon="calendar" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $viewings->links() }}</div>
</x-layouts.app>
