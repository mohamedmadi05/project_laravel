
@extends('layouts.app')

@section('title', 'Restaurants')

@section('content')

<h1>Restaurant List</h1>

@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p class="error">{{ session('error') }}</p>
@endif

<div class="card">

    @if(auth()->check() && auth()->user()->is_admin)
        <a href="{{ route('restaurants.create') }}" class="btn">
            Add New Restaurant
        </a>
    @endif

    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($restaurants as $restaurant)
                <tr>
                    <td>{{ $restaurant->id }}</td>
                    <td>{{ $restaurant->nom }}</td>
                    <td>{{ $restaurant->description }}</td>

                    <td>
                        <a href="{{ route('restaurants.show', $restaurant->id) }}" class="btn">
                            View
                        </a>

                        @if(auth()->check() && auth()->user()->is_admin)

                            <a href="{{ route('restaurants.edit', $restaurant->id) }}" class="btn">
                                Edit
                            </a>

                            <form
                                action="{{ route('restaurants.destroy', $restaurant->id) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this restaurant?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">Delete</button>
                            </form>

                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No restaurants found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
