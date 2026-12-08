<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Viewing;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'active' => Listing::public()->count(),
            'pending' => Viewing::where('status', 'pending')->count(),
            'week' => Viewing::whereIn('status', ['confirmed'])->whereBetween('date', [today(), today()->addDays(6)])->count(),
            'closed' => Listing::where('status', 'closed')->where('updated_at', '>=', now()->subDays(30))->count(),
        ];
        $pending = Viewing::with(['listing', 'user'])->where('status', 'pending')->orderBy('date')->take(5)->get();
        $agenda = Viewing::with(['listing', 'user'])->where('status', 'confirmed')->whereBetween('date', [today(), today()->addDays(6)])->orderBy('date')->orderBy('time')->take(6)->get();
        $popular = Listing::public()->withCount(['savedBy', 'viewings'])->orderByDesc('views')->take(5)->get();
        $byCity = Listing::public()->select('city', DB::raw('count(*) as n'), DB::raw("sum(case when purpose = 'sale' then 1 else 0 end) as sale"))->groupBy('city')->orderByDesc('n')->get();

        return view('dashboard.admin', compact('stats', 'pending', 'agenda', 'popular', 'byCity'));
    }
}
