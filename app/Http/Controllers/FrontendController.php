<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        // Bisa kirim data ke view jika ingin
        return view('frontend.pages.home');
    }

    // Tambah page lain jika butuh
    // public function shop() { return view('frontend.pages.shop'); }
}
