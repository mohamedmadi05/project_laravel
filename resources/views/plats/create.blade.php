
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Plat</title>
</head>
<body>

    <h1>Add a New Dish</h1>

    <form action="{{ route('plats.store') }}" method="POST">
        @csrf

        <div>
            <label>Dish Name:</label>
            <input type="text" name="nom" value="{{ old('nom') }}">

            @error('nom')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Price (DH):</label>
            <input type="number" name="prix" step="0.01"
                   value="{{ old('prix') }}">

            @error('prix')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Restaurant:</label>

            <select name="restaurant_id">
                <option value="">-- Select a restaurant --</option>

                @foreach($restaurants as $restaurant)
                    <option value="{{ $restaurant->id }}"
                        {{ old('restaurant_id') == $restaurant->id ? 'selected' : '' }}>
                        {{ $restaurant->nom }}
                    </option>
                @endforeach
            </select>

            @error('restaurant_id')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Save Dish</button>
    </form>

    <br>

    <a href="{{ route('plats.index') }}">Back to Dishes</a>

</body>
</html>
