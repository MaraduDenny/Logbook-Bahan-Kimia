<?php

namespace App\Http\Controllers;

use App\Models\BahanKimia;
use App\Models\Logbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = BahanKimia::all();
        return view('bahan.index', compact('bahans'));
    }

    public function create()
    {
        return view('bahan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor' => 'nullable|string|max:255|unique:bahan_kimias',
            'nama_bahan' => 'required|string|max:255',
            'rumus_kimia' => 'nullable|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'kemasan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $bahan = BahanKimia::create($request->only('nomor', 'nama_bahan', 'rumus_kimia', 'satuan', 'stok', 'kemasan', 'keterangan'));

        Logbook::create([
            'user_id' => Auth::id(),
            'bahan_id' => $bahan->id,
            'tipe' => 'tambah',
            'jumlah' => $request->stok, // Jumlah yang ditambahkan adalah stok awal
            'keterangan' => 'Bahan baru ditambahkan',
        ]);

        return redirect()->route('staff.daftar_bahan_kimia.index')->with('success','Bahan baru berhasil ditambahkan');
    }

    public function formTambah($id)
    {
        $bahan = BahanKimia::findOrFail($id);
        return view('bahan.tambah', compact('bahan'));
    }

    public function tambah(Request $request, $id)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);
        $bahan = BahanKimia::findOrFail($id);
        $bahan->stok += $request->jumlah;
        $bahan->save();

        Logbook::create([
            'user_id' => Auth::id(),
            'bahan_id' => $bahan->id,
            'tipe' => 'tambah',
            'jumlah' => $request->jumlah,
            'keterangan' => 'Stok baru masuk',
        ]);

        return redirect()->route('bahan.index')->with('success','Stok bahan berhasil ditambahkan');
    }

    public function formKurangi($id)
    {
        $bahan = BahanKimia::findOrFail($id);
        return view('bahan.kurangi', compact('bahan'));
    }

    public function kurangi(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'required|string'
        ]);

        $bahan = BahanKimia::findOrFail($id);
        if ($bahan->stok < $request->jumlah) {
            return back()->with('error','Stok tidak mencukupi');
        }

        $bahan->stok -= $request->jumlah;
        $bahan->save();

        Logbook::create([
            'user_id' => Auth::id(),
            'bahan_id' => $bahan->id,
            'tipe' => 'ambil',
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('staff.daftar_bahan_kimia.index')->with('success','Stok bahan berhasil dikurangi');
    }

    public function destroy($id)
    {
        $bahan = BahanKimia::findOrFail($id);

        // Hapus entri logbook yang terkait dengan bahan kimia ini
        Logbook::where('bahan_id', $bahan->id)->delete();

        // Hapus bahan kimia itu sendiri
        $bahan->delete();

        return redirect()->route('staff.daftar_bahan_kimia.index')->with('success','Bahan kimia berhasil dihapus');
    }
}