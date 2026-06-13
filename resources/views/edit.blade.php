@extends('app')

@section('content')
<div class="container d-flex justify-content-center my-4">
    <div class="card p-4 shadow-sm border-0" style="max-width: 500px; width: 100%;">
        <h5 class="fw-bold text-secondary mb-3">Edit Produk: {{ $produk->nama_produk }}</h5>
        
        <form action="{{ url('produk/' . $produk->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Nama Barang</label>
                <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Stok</label>
                <input type="number" name="stok" class="form-control" value="{{ $produk->stok }}" required>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ url('produk') }}" class="btn btn-light border w-50 py-2 fw-semibold text-secondary">Batal</a>
                <button type="submit" class="btn btn-warning text-white w-50 py-2 fw-semibold">Update Data</button>
            </div>
        </form>
    </div>
</div>
@endsection