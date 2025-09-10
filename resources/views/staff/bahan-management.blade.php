@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-4xl font-extrabold text-green-800 mb-6">Manajemen Bahan</h1>
    <p class="mb-8 text-gray-700">Kelola penambahan dan pengurangan stok bahan kimia.</p>

    <div class="bg-white shadow-md rounded-lg p-8 mb-6">
        <h2 class="text-2xl font-semibold mb-4">Pemakaian / Pengurangan Alat</h2>
        <table class="min-w-full border border-gray-300">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Nama Alat</th>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Satuan</th>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Stok</th>
                    <th class="px-6 py-3 border-b text-left text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bahans as $bahan)
                <tr class="hover:bg-gray-100">
                    <td class="px-6 py-4 border-b">{{ $bahan->nama_bahan }}</td>
                    <td class="px-6 py-4 border-b">{{ $bahan->satuan }}</td>
                    <td class="px-6 py-4 border-b">{{ $bahan->stok }}</td>
                    <td class="px-6 py-4 border-b">
                        <a href="{{ route('bahan.formTambah', $bahan->id) }}" class="text-green-600 hover:underline">+ Tambah Stok</a> |
                        <a href="{{ route('bahan.formKurangi', $bahan->id) }}" class="text-red-600 hover:underline">- Kurangi Stok</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada alat</td>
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


