<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Koleksi NFT</title>
</head>
<body>
    <h1>Data Koleksi NFT</h1>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Title</th>
                <th>Creator</th>
                <th>Collection</th>
                <th>Price (ETH)</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach($collections as $index => $collection)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    @if($collection->image)
                        <img src="{{ public_path('images/' . $collection->image) }}" alt="{{ $collection->title }}" style="max-width: 100px; max-height: 100px;">
                    @else
                    <span>No Images</span>
                    @endif
                </td>
                <td>{{ $collection->title }}</td>
                <td>{{ $collection->creator }}</td>
                <td>{{ $collection->collection }}</td>
                <td>{{ $collection->price_eth }}</td>
                <td>{{ $collection->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
