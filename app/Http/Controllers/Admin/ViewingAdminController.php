<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Viewing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ViewingAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists($request->query('status'), Viewing::STATUSES) ? $request->query('status') : null;
        $viewings = Viewing::with(['listing', 'user'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw("case status when 'pending' then 0 when 'confirmed' then 1 else 2 end")
            ->orderBy('date')->orderBy('time')->paginate(20)->withQueryString();
        $counts = Viewing::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.viewings.index', compact('viewings', 'status', 'counts'));
    }

    public function update(Request $request, Viewing $viewing)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Viewing::STATUSES))],
            'agent_note' => ['nullable', 'string', 'max:200'],
        ]);
        $viewing->update($data);

        return back()->with('ok', 'Jadwal survei diperbarui.');
    }
}
