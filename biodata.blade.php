@extends('layouts.app')

@section('content')
<style>
    body {
        background: radial-gradient(circle at top left, #071c2f, #030b18 70%);
        font-family: 'Poppins', sans-serif;
        color: #fff;
        overflow-x: hidden;
        position: relative;
    }

    /* efek partikel lembut */
    @keyframes float {
        0% { transform: translateY(0) rotate(0deg); opacity: 1; }
        100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; }
    }

    .background-particles {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        top: 0;
        left: 0;
        z-index: 0;
        pointer-events: none;
    }

    .background-particles span {
        position: absolute;
        display: block;
        width: 12px;
        height: 12px;
        background: rgba(0, 191, 255, 0.4);
        animation: float 25s linear infinite;
        bottom: -150px;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(0, 191, 255, 0.6);
    }

    .background-particles span:nth-child(1) { left: 10%; animation-delay: 0s; }
    .background-particles span:nth-child(2) { left: 25%; width: 20px; height: 20px; animation-delay: 5s; animation-duration: 12s; }
    .background-particles span:nth-child(3) { left: 50%; animation-delay: 10s; }
    .background-particles span:nth-child(4) { left: 70%; width: 25px; height: 25px; animation-delay: 3s; animation-duration: 18s; }
    .background-particles span:nth-child(5) { left: 90%; animation-delay: 7s; }

    .about-container {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 100px 20px;
    }

    /* efek neon di foto */
    .about-container img {
        width: 230px;
        height: 230px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 0 35px rgba(0, 200, 255, 0.9);
        animation: glow 3s ease-in-out infinite alternate;
    }

    @keyframes glow {
        0% { box-shadow: 0 0 10px rgba(0, 160, 255, 0.5); }
        50% { box-shadow: 0 0 35px rgba(0, 200, 255, 0.9); }
        100% { box-shadow: 0 0 15px rgba(0, 120, 255, 0.6); }
    }

    .text-section {
        max-width: 600px;
        margin: 40px auto 0;
        text-align: left;
        background: rgba(255, 255, 255, 0.05);
        padding: 25px 30px;
        border-radius: 15px;
        backdrop-filter: blur(8px);
        box-shadow: 0 0 25px rgba(0, 255, 255, 0.1);
    }

    .text-section h2 {
        color: #00bfff;
        font-size: 28px;
        font-weight: bold;
    }

    .text-section p {
        color: #f0f0f0;
        font-size: 16px;
        line-height: 1.6;
    }

    .btn-learn {
        background-color: #00bfff;
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 25px;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
        box-shadow: 0 0 15px rgba(0, 191, 255, 0.6);
    }

    .btn-learn:hover {
        background-color: #0095cc;
        transform: scale(1.05);
        box-shadow: 0 0 25px rgba(0, 191, 255, 0.9);
    }
</style>

<div class="background-particles">
    <span></span><span></span><span></span><span></span><span></span>
</div>

<div class="about-container">
    <img src="{{ asset('images/ari.jpeg') }}" alt="Foto Pemilik">

    <div class="text-section">
        <h2>Welcome to My Profile</h2>
        <p>Nama: I Dewa Ketut Ari Sujana Putra</p>
        <p>Alamat: Jl. Erlangga No. 7 Bangli, Bali</p>
        <p>Telepon: 082146435863</p>
        <button class="btn-learn">Learn More</button>
    </div>
</div>
@endsection
