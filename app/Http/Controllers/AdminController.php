<?php

namespace App\Http\Controllers;

use App\Models\BahanKimia;
use App\Models\Logbook;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $riwayats = Logbook::with(['bahan', 'user'])
            ->whereHas('user', function ($query) {
                $query->where('role', 'staff');
            })
            ->latest()
            ->get();

        return view('admin.dashboard', compact('riwayats'));
    }
}