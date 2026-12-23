<?php

namespace App\Http\Controllers;

use App\Support\Langganan;

class MaintenanceController extends Controller
{
    public function index()
    {
        if (! Langganan::maintenanceAktif()) {
            return redirect()->route('login');
        }

        return view('pengunjung.maintenance');
    }
}
