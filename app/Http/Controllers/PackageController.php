<?php

namespace App\Http\Controllers;

use App\Models\Package;

class PackageController extends Controller
{
    public function index()
    {
        $semua_paket = Package::with('equipment')->orderBy('name')->get();

        return view('paket.index', compact('semua_paket'));
    }
}
