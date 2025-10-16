@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<style>
    body {
        background: radial-gradient(circle at top left, #0b1e3f, #020b1c);
        font-family: 'Poppins', sans-serif;
        color: #fff;
        min-height: 100vh;
    }

    .container-edit {
        max-width: 700px;
        margin: 60px auto;
        padding: 30px;
    }

    .card {
        border: 1px solid rgba(0, 255, 255, 0.15);
        border-radius: 20px;
        background: rgba(15, 25, 45, 0.95);
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
        animation: fadeInUp 0.6s ease;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 40px rgba(0, 255, 255, 0.2);
    }

    .card-header {
        background: linear-gradient(135deg, #0b5ed7, #00b4d8);
        color: #fff;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 600;
        padding: 20px;
        border-bottom: none;
        box-shadow: 0 0 15px rgba(0, 180, 216, 0.4);
    }

    .card-body {
        padding: 25px 30px;
    }

    label {
        font-weight: 600;
        color: #b0c4de;
        margin-bottom: 6px;
        display: block;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #1b263b;
        padding: 10px 12px;
        font-size: 1rem;
        background-color: #0d1b2a;
        color: #fff;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #00b4d8;
        box-shadow: 0 0 8px rgba(0,180,216,0.4);
    }

    .btn-primary {
        border-radius: 10px;
        padding: 10px 25px;
        font-weight: 600;
        background: linear-gradient(135deg, #0077b6, #00b4d8);
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 0 10px rgba(0,180,216,0.3);
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0096c7, #48cae4);
        transform: translateY(-2px);
        box-shadow: 0 0 20px rgba(72,202,228,0.6);
    }

    .text-end {
        text-align: right;
    }
</style>

<div class="container-edit">
    <div class="card">
        <div class="card-header">
            ✏️ Edit Barang
        </div>
        <div class="card-body">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Barang</label>
                    <input type="text" name="nama" value="{{ $barang->nama }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" name="harga" value="{{ $barang->harga }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ $barang->deskripsi }}</textarea>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
