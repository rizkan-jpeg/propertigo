<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListingAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists($request->query('status'), Listing::STATUSES) ? $request->query('status') : null;
        $listings = Listing::withCount(['savedBy', 'viewings'])->when($status, fn ($q) => $q->where('status', $status))->latest()->get();

        return view('admin.listings.index', compact('listings', 'status'));
    }

    public function create()
    {
        return view('admin.listings.form', ['listing' => new Listing(['purpose' => 'sale', 'type' => 'rumah', 'status' => 'draft', 'certificate' => 'SHM', 'photos' => []])]);
    }

    public function store(Request $request)
    {
        Listing::create($this->validated($request));

        return redirect()->route('admin.listings.index')->with('ok', 'Listing ditambahkan.');
    }

    public function edit(Listing $listing)
    {
        return view('admin.listings.form', compact('listing'));
    }

    public function update(Request $request, Listing $listing)
    {
        $listing->update($this->validated($request));

        return redirect()->route('admin.listings.index')->with('ok', 'Listing diperbarui.');
    }

    public function destroy(Listing $listing)
    {
        $listing->delete();

        return redirect()->route('admin.listings.index')->with('ok', 'Listing dihapus.');
    }

    private function validated(Request $request): array
    {
        $request->merge(['photos' => array_values(array_filter(array_map('trim', preg_split('/[\s,]+/', (string) $request->input('photos_text')))))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'purpose' => ['required', Rule::in(array_keys(Listing::PURPOSES))],
            'type' => ['required', Rule::in(array_keys(Listing::TYPES))],
            'city' => ['required', 'string', 'max:40'],
            'district' => ['required', 'string', 'max:60'],
            'price' => ['required', 'integer', 'min:1000000'],
            'land_area' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'building_area' => ['nullable', 'integer', 'min:1', 'max:100000', Rule::requiredIf($request->input('type') !== 'tanah')],
            'bedrooms' => ['required', 'integer', 'between:0,20'],
            'bathrooms' => ['required', 'integer', 'between:0,20'],
            'certificate' => ['nullable', Rule::in(Listing::CERTIFICATES)],
            'description' => ['required', 'string', 'max:3000'],
            'photos' => ['array', 'max:6'],
            'photos.*' => ['regex:/^[0-9]{10,13}-[0-9a-f]{12}$/'],
            'status' => ['required', Rule::in(array_keys(Listing::STATUSES))],
        ], ['photos.*.regex' => 'Setiap foto harus berupa ID Unsplash, mis. 1613977257363-707ba9348227.', 'building_area.required' => 'Isi luas bangunan.']);

        return $data + ['featured' => $request->boolean('featured')];
    }
}
