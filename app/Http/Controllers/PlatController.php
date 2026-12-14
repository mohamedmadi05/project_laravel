<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plat;
use App\Models\Restaurant;

class PlatController extends Controller
{
    // Display all dishes
    public function index()
    {
        $plats = Plat::with('restaurant')->get();

        return view('plats.index', compact('plats'));
    }

    // Display the form to create a dish
    public function create()
    {
        $restaurants = Restaurant::all();

        return view('plats.create', compact('restaurants'));
    }

    // Save a new dish
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prix' => 'required|numeric|min:0',
            'restaurant_id' => 'required|exists:restaurants,id'
        ]);

        Plat::create([
            'nom' => $request->nom,
            'prix' => $request->prix,
            'restaurant_id' => $request->restaurant_id
        ]);

        return redirect()->route('plats.index')
            ->with('success', 'Plat ajouté avec succès !');
    }
}
