<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuaca & Rekomendasi Menu</title>

    <style>
        body {
            background: #4da6ff;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            padding-top: 30px;
        }
        .card {
            background: white;
            width: 400px;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }
        input {
            width: 90%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            width: 95%;
            padding: 10px;
            margin-top: 10px;
            background: blue;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Cuaca Saat Ini</h2>

    <form action="/weather" method="GET">
    <input type="text" name="city" placeholder="Masukkan kota" value="{{ request('city') }}">
    <button type="submit">Cari</button>
    </form>
    
    @if(isset($weather))
    <h3>Cuaca di {{ $weather['city'] }}</h3>
    <p>Suhu: {{ $weather['temperature'] }} °C</p>
    <p>Kondisi: {{ $weather['description'] }}</p>
    <img src="http://openweathermap.org/img/wn/{{ $weather['icon'] }}@2x.png">
    @endif

    @if(isset($food))
    <h3>Rekomendasi Menu:</h3>
    <p>{{ $food }}</p>
    @endif

</div>

<form method="POST" action="/weather/save">
    @csrf

    <input type="hidden" name="city" value="{{ $weather['city'] }}">
    <input type="hidden" name="temperature" value="{{ $weather['temperature'] }}">
    <input type="hidden" name="condition" value="{{ $condition }}">
    <input type="hidden" name="food" value="{{ $food }}">

    <button type="submit">Simpan Riwayat</button>
</form>

<form action="{{ route('weather.clear') }}" method="POST"
      onsubmit="return confirm('Yakin ingin menghapus semua data cuaca?')">
    @csrf
    @method('DELETE')

    <button class="btn btn-danger">
        Clear Data Cuaca
    </button>
</form>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


<h3>Riwayat Pencarian</h3>
<ul>
@foreach($history as $item)
    <li>{{ $item->city }} - {{ $item->condition }} - {{ $item->food }}</li>
@endforeach
</ul>

</body>
</html>
