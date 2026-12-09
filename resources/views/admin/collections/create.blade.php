@extends('admin.template')
@section('content')
<div class="container mt-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3>Tambah Koleksi</h3>
            <form action="{{ route('admin.collections.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Judul NFT</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="creator" class="form-label">Creator</label>
                        <input type="text" class="form-control" id="creator" name="creator" value="{{ old('creator') }}" required>
                        @error('creator')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="price_eth" class="form-label">Harga (ETH)</label>
                        <input type="number" step="0.0001" min="0" class="form-control" id="price_eth" name="price_eth" value="{{ old('price_eth') }}" required>
                        @error('price_eth')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="collection" class="form-label">Kategori Koleksi</label>
                        <input type="text" class="form-control" id="collection" name="collection" list="category-list" value="{{ old('collection') }}" placeholder="cth: Solar System" required>
                        <datalist id="category-list">
                            @foreach($categories as $category)
                            <option value="{{ $category }}">
                            @endforeach
                        </datalist>
                        @error('collection')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" required>
                        @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                        @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('admin.collections.index') }}" class="btn btn-danger">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
