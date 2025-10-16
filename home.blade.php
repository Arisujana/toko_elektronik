@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #0a1f3c, #001a2e);
        font-family: 'Poppins', sans-serif;
        color: #ffffff;
        overflow-x: hidden;
    }

    .hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 80px 10%;
        min-height: 90vh;
    }

    .hero-text {
        max-width: 600px;
    }

    .hero-text h1 {
        font-size: 3rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 10px;
    }

    .hero-text p {
        color: #d6d6d6;
        line-height: 1.7;
        margin-bottom: 30px;
        font-size: 1.1rem;
    }

    .btn-primary {
        background: #00bfff;
        color: #fff;
        padding: 12px 28px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: #008ecc;
        transform: scale(1.05);
        box-shadow: 0 0 15px #00bfff;
    }

    .hero-image {
        position: relative;
        width: 320px;
        height: 320px;
    }

    .hero-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 20px;
        position: relative;
        z-index: 2;
    }

    .glow-effect {
        position: absolute;
        top: -15px;
        left: -15px;
        width: 350px;
        height: 350px;
        border-radius: 25%;
        background: radial-gradient(circle, #00bfff, transparent 70%);
        filter: blur(60px);
        opacity: 0.8;
        animation: pulse 3s infinite alternate;
        z-index: 1;
    }

    @keyframes pulse {
        from { transform: scale(1); opacity: 0.6; }
        to { transform: scale(1.1); opacity: 1; }
    }

    /* Tambahan hiasan bentuk */
    .decor {
        position: absolute;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background-color: #00bfff;
        opacity: 0.6;
        animation: float 5s infinite ease-in-out alternate;
    }

    .decor:nth-child(1) { top: 15%; left: 10%; animation-delay: 0s; }
    .decor:nth-child(2) { top: 60%; right: 15%; animation-delay: 2s; }
    .decor:nth-child(3) { bottom: 20%; left: 25%; animation-delay: 4s; }

    @keyframes float {
        from { transform: translateY(0px); opacity: 0.6; }
        to { transform: translateY(-20px); opacity: 1; }
    }
</style>

<div class="hero">
    <div class="hero-text">
        <h1>Selamat Datang di Toko Electronic</h1>
        <p>Ini adalah halaman beranda. Kami menjual berbagai alat elektronik.</p>
        <a href="#" class="btn-primary">Hubungi Kami</a>
    </div>

    <div class="hero-image">
        <div class="glow-effect"></div>
        <img src="{{ asset('images/komputer.jpg') }}" alt="Elektronik">
    </div>

    <div class="decor"></div>
    <div class="decor"></div>
    <div class="decor"></div>
</div>
@endsection
