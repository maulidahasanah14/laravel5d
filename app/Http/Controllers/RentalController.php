<?php

namespace App\Http\Controllers;

use App\Models\Rental;

class RentalController extends Controller
{
    public function index()
    {
        $semua_rental = Rental::with('user')->latest()->get();

        return view('penyewaan.index', compact('semua_rental'));
    }

    public function show(Rental $penyewaan)
    {
        $penyewaan->load(['user.profile', 'equipment', 'payments', 'rentalReturn']);

        return view('penyewaan.show', ['rental' => $penyewaan]);
    }
}
