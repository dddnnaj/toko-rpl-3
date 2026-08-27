<html>
    <head>
        <title>Home</title>
    </head>
    <body>
        <h1>Well</h1>
        @foreach ($produk as $data)
            <h2>{{ $data->nama_produk }}</h2>
            <p>Price: {{ $data->harga_harga }}</p>
            <p>Category: {{ $data->kategori->nama_kategori }}</p>
        @endforeach
    </body>
</html>