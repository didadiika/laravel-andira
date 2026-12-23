<?php

namespace App\Http\Controllers;

/** Migrasi controller Home CI3: beranda sesuai level. */
class HomeController extends Controller
{
    public function index()
    {
        return view('admin.beranda');
    }
}
