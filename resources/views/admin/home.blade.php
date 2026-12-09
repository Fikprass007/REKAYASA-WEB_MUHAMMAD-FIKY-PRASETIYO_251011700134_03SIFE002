@extends('admin.template')
@section('content')
<div class="main-content">
    <h3 class="mb-3">Admin Dashboard</h3>
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Koleksi NFT</h5>
                    <p class="display-6">{{ $collectionCount ?? 0 }}</p>
                    <a href="{{ route('admin.collections.index') }}" class="btn btn-primary btn-sm">Kelola Koleksi</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="display-6">{{ $userCount ?? 0 }}</p>
                    <a href="{{ route('admin.users') }}" class="btn btn-primary btn-sm">Kelola Users</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
