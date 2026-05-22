<!DOCTYPE html>
<html>
<head>
    <title>ERP Dashboard</title>
    <meta charset="utf-8">
</head>
<body>
    <h1>ERP Starter Dashboard</h1>
    <h2>Daftar Produk</h2>
    <ul>
        @foreach($products as $product)
            <li>{{ $product['name'] }} - Stock: {{ $product['stock'] }}</li>
        @endforeach
    </ul>
</body>
</html>
