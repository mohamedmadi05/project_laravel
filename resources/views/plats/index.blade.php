@extends('layouts.app')

@section('title', 'Dishes')

@section('content')

<h1>Dish List</h1>

@if(session('success'))
    <p class="success">
        {{ session('success') }}
    </p>
@endif

<div class="card">

    <a href="{{ route('plats.create') }}" class="btn">
        Add New Dish
    </a>

    <a href="{{ route('restaurants.index') }}" class="btn">
        Manage Restaurants
    </a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Dish Name</th>
                <th>Price (DH)</th>
                <th>Restaurant</th>
            </tr>
        </thead>

        <tbody>
            @forelse($plats as $plat)
                <tr>
                    <td>{{ $plat->id }}</td>
                    <td>{{ $plat->nom }}</td>
                    <td>{{ number_format($plat->prix, 2) }} DH</td>
                    <td>
                        {{ $plat->restaurant->nom ?? 'Unknown' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No dishes found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection