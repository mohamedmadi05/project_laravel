<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Restaurant;
use App\Models\Plat;

class RestaurantController extends Controller
{
    // Display all restaurants
    public function index()
    {
        $restaurants = Restaurant::with('plats')->get();

        return view('restaurants.index', compact('restaurants'));
    }

    // Display the restaurant creation form
    public function create()
    {
        return view('restaurants.create');
    }

    // Save a restaurant and its dishes
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100|unique:restaurants,nom',
            'description' => 'nullable|string',
            'plats' => 'required|array|min:1',
            'plats.*.nom' => 'required|string|max:100',
            'plats.*.prix' => 'required|numeric|min:0'
        ]);

        DB::transaction(function () use ($request) {

            $restaurant = Restaurant::create([
                'nom' => $request->nom,
                'description' => $request->description
            ]);

            foreach ($request->plats as $plat) {
                $restaurant->plats()->create([
                    'nom' => $plat['nom'],
                    'prix' => $plat['prix']
                ]);
            }
        });

        return redirect()->route('restaurants.index')
            ->with('success', 'Restaurant and dishes added successfully!');
    }
    // Display one restaurant with all its dishes
public function show($id)
{
    $restaurant = Restaurant::with('plats')->findOrFail($id);

    return view('restaurants.show', compact('restaurant'));
}
// Display the restaurant edit form
public function edit($id)
{
    $restaurant = Restaurant::findOrFail($id);

    return view('restaurants.edit', compact('restaurant'));
}

// Update restaurant information
public function update(Request $request, $id)
{
    $restaurant = Restaurant::findOrFail($id);

    $request->validate([
        'nom' => 'required|string|max:100|unique:restaurants,nom,' . $restaurant->id,
        'description' => 'nullable|string'
    ]);

    $restaurant->update([
        'nom' => $request->nom,
        'description' => $request->description
    ]);

    return redirect()->route('restaurants.index')
        ->with('success', 'Restaurant updated successfully!');
}

// Delete restaurant
public function destroy($id)
{
    $restaurant = Restaurant::findOrFail($id);

    try {
        $restaurant->delete();

        return redirect()->route('restaurants.index')
            ->with('success', 'Restaurant deleted successfully!');

    } catch (\Illuminate\Database\QueryException $e) {

        return redirect()->route('restaurants.index')
            ->with('error', 'Cannot delete this restaurant because it still has dishes!');
    }
}
}
