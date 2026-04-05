<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = auth()->user()->favorites()->with('property')->latest()->paginate(10);
        return view('dashboard', compact('favorites'));
    }

    public function store(Request $request, Property $property)
    {
        auth()->user()->favorites()->firstOrCreate([
            'property_id' => $property->id,
        ]);

        return back()->with('success', 'Property added to favorites!');
    }

    public function destroy(Property $property)
    {
        auth()->user()->favorites()->where('property_id', $property->id)->delete();

        return back()->with('success', 'Property removed from favorites!');
    }
}
