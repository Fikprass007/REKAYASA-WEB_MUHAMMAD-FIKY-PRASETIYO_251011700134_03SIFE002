@extends('admin.template')
@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between mb-3 py-3">
            <h3>Data Koleksi NFT</h3>
            <header class="justify-content-end">
                <a href="{{ route('admin.collections.create') }}" class="btn btn-primary">Tambah Koleksi</a>
                <a href="{{ route('admin.collections.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
            </header>
        </div>
    </div>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif
    <div class="container-fluid">
        <div class="row">
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered" id="tabel_collection">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Image</th>
                        <th scope="col">Title</th>
                        <th scope="col">Creator</th>
                        <th scope="col">Collection</th>
                        <th scope="col">Price (ETH)</th>
                        <th scope="col">Description</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($collections as $collection)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($collection->image)
                            <img src="{{ asset('images/' . $collection->image) }}" alt="{{ $collection->title }}" class="img-thumbnail" style="max-width: 100px;">
                            @else
                            <span>No Image</span>
                            @endif
                        </td>
                        <td>{{ $collection->title }}</td>
                        <td>{{ $collection->creator }}</td>
                        <td>{{ $collection->collection }}</td>
                        <td>{{ $collection->price_eth }} ETH</td>
                        <td>{{ $collection->description }}</td>
                        <td>
                            <a href="{{ route('admin.collections.edit', $collection->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.collections.destroy', $collection->id) }}" method="post" class="d-inline">
                                @csrf
                                @method('delete')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus koleksi ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data koleksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function() {
$('#tabel_collection').DataTable();
});
</script>
@endsection
