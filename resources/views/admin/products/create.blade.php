
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Tambah Produk</h1>
            <p class="text-muted mb-0">Tambahkan produk souvenir kampus baru.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST">
                @csrf

                @include('admin.products._form', [
                    'product' => new \App\Models\Product()
                ])

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        Simpan Produk
                    </button>

                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
