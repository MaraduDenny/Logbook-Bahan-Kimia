<?php

namespace App\Http\Controllers;

use App\Models\BahanKimia;
use App\Models\Logbook;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $bahans = BahanKimia::all();
        return view('staff.dashboard', compact('bahans'));
    }

    public function listBahan()
    {
        $bahans = BahanKimia::all();
        return view('staff.daftar_bahan_kimia.index', compact('bahans'));
    }

    public function riwayatAktivitas()
    {
        $riwayats = Logbook::with(['bahan', 'user'])->latest()->get();
        return view('staff.riwayat.index', compact('riwayats'));
    }

    public function bahanManagement()
    {
        $bahans = BahanKimia::all();
        return view('staff.bahan-management', compact('bahans'));
    }

    public function penggunaanBahanIndex()
    {
        // Implementasi logika untuk menampilkan daftar penggunaan bahan
        return view('staff.penggunaan_bahan.index');
    }
}