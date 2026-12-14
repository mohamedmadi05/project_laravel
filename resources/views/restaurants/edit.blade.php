@extends('layouts.app')

@section('title', 'Edit Restaurant')

@section('content')

<h1>Edit Restaurant</h1>

<div class="card">

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('restaurants.update', $restaurant->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Restaurant Name:</label>

        <input
            type="text"
            name="nom"
            value="{{ old('nom', $restaurant->nom) }}"
            required
        >

        <br><br>

        <label>Description:</label>

        <textarea name="description" rows="5">{{ old('description', $restaurant->description) }}</textarea>

        <br><br>

        <button type="submit">
            Update Restaurant
        </button>

        <a href="{{ route('restaurants.index') }}" class="btn">
            Cancel
        </a>

    </form>

</div>

@endsection