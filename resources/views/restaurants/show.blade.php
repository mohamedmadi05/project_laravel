@extends('layouts.app')

@section('title', $restaurant->nom)

@section('content')

<div class="card">

    <h1>{{ $restaurant->nom }}</h1>

    <p>
        {{ $restaurant->description ?? 'No description available.' }}
    </p>

    <hr>

    <h2>Our Dishes</h2>

    <table>
        <thead>
            <tr>
                <th>Dish Name</th>
                <th>Price (DH)</th>
            </tr>
        </thead>

        <tbody>
            @forelse($restaurant->plats as $plat)
                <tr>
                    <td>{{ $plat->nom }}</td>
                    <td>{{ number_format($plat->prix, 2) }} DH</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No dishes available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <a href="{{ route('restaurants.index') }}" class="btn">
        Back to Restaurants
    </a>

</div>

@endsection