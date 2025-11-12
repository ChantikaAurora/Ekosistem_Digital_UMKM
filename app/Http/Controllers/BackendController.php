<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BackendController extends Controller
{
    // halaman utama backend
    public function dashboard()
    {
        return view('backend.pages.dashboard');
    }

    // contoh tambahan: halaman lain di backend
    // public function users()
    // {
    //     return view('backend.users');
    // }
}
