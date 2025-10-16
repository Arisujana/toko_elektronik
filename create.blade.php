@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<style>
    body {
        background: radial-gradient(circle at top left, #0b1e3f, #020b1c);
        color: #fff;
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
    }

    .form-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 100px);
        padding: 40px 15px;
    }

    .card {
        width: 100%;
        max-width: 600px;
        background: rgba(15, 25, 45, 0.95);
        border: 1px solid rgba(0, 255, 255, 0.15);
        border-radius: 18px;
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.1);
        transition: all 0.3s ease;
        animation: fadeInUp 0.6s ease;
        color: #fff;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .card:hover {
        box-shadow: 0 0 40px rgba(0, 255, 255, 0.2);
        transform: translateY(-4px);
    }

    .card-header {
        background: linear-gradient(135deg, #0b5ed7, #00b4d8);
        color: white;
        text-align: center;
        font-weight: 600;
        font-size: 1.4rem;
        padding: 18px;
        border-radius: 18px 18px 0 0;
        letter-spacing: 0.5px;
        box-shadow: 0 0 15px rgba(0, 180, 216, 0.4);
    }

    label {
        font-weight: 500;
        color: #b0c4de;
    }

    .form-control {
        border-radius: 10px;
        padding: 10px 12px;
        background: #0d1b2a;
        color: #fff;
        border: 1px solid #1b263b;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #00b4d8;
        box-shadow: 0 0 8px rgba(0,180,216,0.4);
    }

    .btn-primary {
        background: linear-gradient(135deg, #0077b6, #00b4d8);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 500;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 0 10px rgba(0,180,216,0.3);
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

<div class="form-wrapper">
    <div class="card">
        <div class="card-header">
            Tambah Barang
        </div>
        <div class="card-body">
            <form action="{{ route('barang.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Barang</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama barang" required>
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" placeholder="Masukkan harga barang" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tambahkan deskripsi barang"></textarea>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
