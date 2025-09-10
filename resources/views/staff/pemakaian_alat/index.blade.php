@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 sm:px-8 lg:px-10 mt-10">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Riwayat Pemakaian Alat (Staff)</h2>
        <a href="{{ route('staff.pemakaian_alat.create') }}"
            class="inline-flex items-center px-5 py-2 bg-blue-600 text-white text-md font-semibold rounded-lg shadow-md hover:bg-blue-700 transition duration-300 transform hover:-translate-y-1">
            Catat Pemakaian Baru
        </a>
    </div>

    {{-- Pesan sukses / error --}}
    @if(session('success'))
    <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-800 border border-red-300">
        {{ session('error') }}
    </div>
    @endif

    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Pengguna</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Nama Alat</th>
                    <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">Jumlah</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Tanggal Pemakaian</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Keterangan</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($pemakaianAlats as $pemakaianAlat)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $pemakaianAlat->user->name }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $pemakaianAlat->nama_alat }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 text-right">{{ $pemakaianAlat->jumlah }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ \Carbon\Carbon::parse($pemakaianAlat->tanggal_pemakaian)->isoFormat('D MMMM Y') }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $pemakaianAlat->keterangan ?? '-' }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-center text-sm space-x-2">
                        {{-- Tombol aksi lainnya jika diperlukan, misalnya edit atau hapus --}}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500 text-sm">
                        Belum ada riwayat pemakaian alat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
