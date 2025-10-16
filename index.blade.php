@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
<style>
    body {
        background: radial-gradient(circle at top left, #071c2f, #030b18 70%);
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        color: #fff;
    }

    .container-barang {
        max-width: 1000px;
        margin: 60px auto;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 18px;
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.08);
        padding: 30px 40px;
        backdrop-filter: blur(8px);
        animation: fadeInUp 0.8s ease;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        text-align: center;
        font-weight: 600;
        color: #00bfff;
        margin-bottom: 25px;
        text-shadow: 0 0 10px rgba(0, 191, 255, 0.8);
    }

    .btn-primary {
        background: linear-gradient(90deg, #007bff, #00bfff);
        border: none;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
        padding: 8px 16px;
        color: #fff;
        box-shadow: 0 0 15px rgba(0, 191, 255, 0.5);
    }

    .btn-primary:hover {
        background: linear-gradient(90deg, #0095cc, #00e1ff);
        transform: translateY(-2px);
        box-shadow: 0 0 25px rgba(0, 191, 255, 0.8);
    }

    .btn-warning {
        border: none;
        background: linear-gradient(90deg, #ffb703, #ff9f1c);
        color: #fff;
        border-radius: 8px;
        transition: 0.3s;
    }

    .btn-warning:hover {
        background: linear-gradient(90deg, #e09e00, #e85d04);
        transform: translateY(-2px);
        box-shadow: 0 0 15px rgba(255, 193, 7, 0.5);
    }

    .btn-danger {
        border: none;
        background: linear-gradient(90deg, #ef233c, #d90429);
        border-radius: 8px;
        transition: 0.3s;
        color: #fff;
    }

    .btn-danger:hover {
        background: linear-gradient(90deg, #c1121f, #9d0208);
        transform: translateY(-2px);
        box-shadow: 0 0 15px rgba(239, 35, 60, 0.5);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        overflow: hidden;
        font-size: 0.95rem;
        color: #fff;
        box-shadow: 0 0 15px rgba(0, 255, 255, 0.05);
    }

    thead {
        background: linear-gradient(90deg, #007bff, #00bfff);
        color: #fff;
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
    }

    tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: background 0.3s ease;
    }

    tbody tr:hover {
        background: rgba(0, 191, 255, 0.08);
    }

    .alert-success {
        background-color: rgba(0, 255, 100, 0.15);
        color: #00ff99;
        border-radius: 8px;
        padding: 10px 15px;
        margin-bottom: 20px;
        text-shadow: 0 0 10px rgba(0, 255, 100, 0.6);
    }
</style>

<div class="container-barang">
    <h1>Daftar Barang</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $barang)
                <tr>
                    <td>{{ $barang->id }}</td>
                    <td>{{ $barang->nama }}</td>
                    <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                    <td>{{ $barang->deskripsi }}</td>
                    <td class="text-center">
                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus barang ini?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
