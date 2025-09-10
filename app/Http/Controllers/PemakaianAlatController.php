<?php

namespace App\Http\Controllers;

use App\Models\PemakaianAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemakaianAlatController extends Controller
{
    public function index()
    {
        $pemakaianAlats = PemakaianAlat::with('user')->latest()->get();
        return view('staff.pemakaian_alat.index', compact('pemakaianAlats'));
    }

    public function create()
    {
        return view('staff.pemakaian_alat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pemakaian' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        PemakaianAlat::create([
            'user_id' => Auth::id(),
            'nama_alat' => $request->nama_alat,
            'jumlah' => $request->jumlah,
            'tanggal_pemakaian' => $request->tanggal_pemakaian,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('staff.pemakaian_alat.index')->with('success', 'Catatan pemakaian alat berhasil ditambahkan!');
    }
}
