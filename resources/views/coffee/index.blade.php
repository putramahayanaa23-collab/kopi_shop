<!DOCTYPE html>
<html>
<head>
    <title>Daftar Coffee Shop</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .card {
            width: 260px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            margin: 10px;
            display: inline-block;
            vertical-align: top;
            text-align: center;
        }
        img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 6px;
        }
        a { text-decoration: none; color: #333; font-weight: bold; }
    </style>
</head>
<body>

    <h1>Daftar Coffee Shop di Denpasar</h1>

    @foreach($coffees as $coffee)
        <div class="card">
            <img src="{{ $coffee['image'] }}" alt="Gambar Coffee Shop">
            <h3>{{ $coffee['name'] }}</h3>
            <p>{{ $coffee['address'] }}</p>
            <a href="/coffee/{{ $coffee['id'] }}">Lihat Detail</a>
        </div>
    @endforeach

</body>
</html>
