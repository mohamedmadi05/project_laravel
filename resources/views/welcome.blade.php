@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="card" style="text-align: center; padding: 60px 30px;">

    <h1>Welcome to RestoArea</h1>

    <p style="font-size: 18px; margin: 20px 0;">
        Discover restaurants and explore their delicious dishes.
    </p>

    <div style="margin-top: 30px;">
        <a href="{{ route('restaurants.index') }}" class="btn">
            Explore Restaurants
        </a>

        
    </div>

</div>

@endsection