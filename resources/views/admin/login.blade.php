@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')

<div style="max-width: 450px; margin: 60px auto;">

    <div class="card">

        <h1 style="text-align: center;">Admin Login</h1>

        <p style="text-align: center; color: #65756d;">
            Sign in to manage RestoArea
        </p>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <label>Email Address</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            <br><br>

            <label>Password</label>
            <input
                type="password"
                name="password"
                required
            >

            <br><br>

            <button type="submit" style="width: 100%;">
                Login
            </button>

        </form>

    </div>

</div>

@endsection