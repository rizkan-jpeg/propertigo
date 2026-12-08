<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Viewing;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class BuyerController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $upcoming = $user->viewings()->with('listing')->whereIn('status', Viewing::ACTIVE)->whereDate('date', '>=', today())->orderBy('date')->orderBy('time')->get();
        $saved = $user->favorites()->latest('favorites.created_at')->take(4)->get();
        $fresh = Listing::public()->where('status', 'available')->latest()->take(3)->get();

        return view('dashboard.user', compact('upcoming', 'saved', 'fresh'));
    }

    public function saved(Request $request)
    {
        $listings = $request->user()->favorites()->latest('favorites.created_at')->get();

        return view('saved', compact('listings'));
    }

    public function toggleSave(Request $request, Listing $listing)
    {
        abort_if($listing->status === 'draft', 404);
        $result = $request->user()->favorites()->toggle($listing->id);

        return back()->with('ok', $result['attached'] ? 'Disimpan ke daftar favorit.' : 'Dihapus dari favorit.');
    }

    public function requestViewing(Request $request, Listing $listing)
    {
        abort_unless($listing->status === 'available', 422, 'Properti ini tidak menerima jadwal survei.');
        $data = $request->validate([
            'date' => ['required', 'date', 'after:today', 'before_or_equal:'.today()->addDays(21)->toDateString()],
            'time' => ['required', Rule::in(Viewing::SLOTS)],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'note' => ['nullable', 'string', 'max:200'],
        ], ['date.after' => 'Survei paling cepat besok.', 'date.before_or_equal' => 'Survei paling jauh 3 minggu ke depan.', 'phone.regex' => 'Nomor telepon tidak valid.']);

        if (Carbon::parse($data['date'])->isSunday()) {
            return back()->withInput()->withErrors(['date' => 'Agen tidak bertugas hari Minggu.']);
        }
        if ($listing->viewings()->where('user_id', $request->user()->id)->whereIn('status', Viewing::ACTIVE)->exists()) {
            return back()->with('error', 'Kamu sudah punya jadwal survei aktif untuk properti ini.');
        }
        if ($listing->viewings()->whereDate('date', $data['date'])->where('time', $data['time'])->whereIn('status', Viewing::ACTIVE)->exists()) {
            return back()->withInput()->withErrors(['time' => 'Jam ini sudah dipesan calon pembeli lain. Pilih jam lain.']);
        }
        $listing->viewings()->create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('viewings.index')->with('ok', 'Permintaan survei terkirim. Agen akan mengonfirmasi.');
    }

    public function viewings(Request $request)
    {
        $viewings = $request->user()->viewings()->with('listing')->orderByDesc('date')->orderByDesc('time')->get();

        return view('viewings.index', compact('viewings'));
    }

    public function cancelViewing(Request $request, Viewing $viewing)
    {
        abort_unless($viewing->user_id === $request->user()->id, 404);
        abort_unless(in_array($viewing->status, Viewing::ACTIVE), 422);
        $viewing->update(['status' => 'cancelled']);

        return back()->with('ok', 'Jadwal survei dibatalkan.');
    }
}
