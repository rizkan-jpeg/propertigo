<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Viewing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function home()
    {
        $featured = Listing::public()->where('featured', true)->latest()->take(3)->get();
        $cities = Listing::public()->selectRaw('city, count(*) as n')->groupBy('city')->orderByDesc('n')->pluck('n', 'city');

        return view('welcome', compact('featured', 'cities'));
    }

    public function index(Request $request)
    {
        $f = $request->validate([
            'purpose' => ['nullable', 'in:sale,rent'],
            'type' => ['nullable', 'in:'.implode(',', array_keys(Listing::TYPES))],
            'city' => ['nullable', 'string', 'max:40'],
            'min' => ['nullable', 'integer', 'min:0'],
            'max' => ['nullable', 'integer', 'min:0'],
            'beds' => ['nullable', 'integer', 'between:1,6'],
            'sort' => ['nullable', 'in:new,cheap,expensive'],
        ]);
        $listings = Listing::public()
            ->when($f['purpose'] ?? null, fn ($q, $v) => $q->where('purpose', $v))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($f['city'] ?? null, fn ($q, $v) => $q->where('city', $v))
            ->when($f['min'] ?? null, fn ($q, $v) => $q->where('price', '>=', $v))
            ->when($f['max'] ?? null, fn ($q, $v) => $q->where('price', '<=', $v))
            ->when($f['beds'] ?? null, fn ($q, $v) => $q->where('bedrooms', '>=', $v))
            ->when(($f['sort'] ?? 'new') === 'cheap', fn ($q) => $q->orderBy('price'), fn ($q) => ($f['sort'] ?? 'new') === 'expensive' ? $q->orderByDesc('price') : $q->latest())
            ->paginate(9)->withQueryString();
        $cities = Listing::public()->distinct()->orderBy('city')->pluck('city');
        $saved = auth()->user()?->favorites()->pluck('listings.id')->all() ?? [];

        return view('listings.index', compact('listings', 'f', 'cities', 'saved'));
    }

    public function show(Listing $listing)
    {
        abort_if($listing->status === 'draft', 404);
        $listing->increment('views');
        $isSaved = auth()->user()?->favorites()->whereKey($listing->id)->exists() ?? false;
        $myViewing = auth()->check() ? $listing->viewings()->where('user_id', auth()->id())->whereIn('status', Viewing::ACTIVE)->first() : null;
        $similar = Listing::public()->where('id', '!=', $listing->id)->where('type', $listing->type)->where('purpose', $listing->purpose)->take(3)->get();

        return view('listings.show', compact('listing', 'isSaved', 'myViewing', 'similar'));
    }
}
