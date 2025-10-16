<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index()
    {
        // Anda bisa tambahkan data dinamis jika diperlukan
        return view('biodata');
    }
}