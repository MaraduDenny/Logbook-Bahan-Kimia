@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-4xl font-extrabold text-green-800 mb-6">Riwayat Aktivitas</h1>
    <p class="mb-8 text-gray-700">Lihat semua riwayat penambahan dan pengurangan stok bahan kimia.</p>

    <div class="bg-white shadow-md rounded-lg p-8">
        <h2 class="text-2xl font-semibold mb-4">Riwayat Aktivitas</h2>
        <table class="min-w-full border border-gray-300">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Tanggal</th>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Nama Alat</th>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Jenis</th>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Jumlah</th>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Keterangan</th>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayats as $r)
                <tr class="hover:bg-gray-100">
                    <td class="px-6 py-4 border-b">{{ $r->created_at->format('d-m-Y H:i') }}</td>
                    <td class="px-6 py-4 border-b">{{ $r->bahan->nama_bahan }}</td>
                    <td class="px-6 py-4 border-b">
                        @if($r->tipe == 'tambah')
                        <span class="text-green-600 font-bold">+ Tambah</span>
                        @else
                        <span class="text-red-600 font-bold">- Kurangi</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 border-b">{{ $r->jumlah }}</td>
                    <td class="px-6 py-4 border-b">{{ $r->keterangan }}</td>
                    <td class="px-6 py-4 border-b">{{ $r->user->name }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada riwayat aktivitas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        <a href="{{ route('staff.dashboard') }}" class="inline-block px-6 py-3 bg-gray-600 text-white rounded-lg shadow hover:bg-gray-700 transition duration-200">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection


