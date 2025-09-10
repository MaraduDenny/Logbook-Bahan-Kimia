@extends('layouts.app')

@section('content')
<style>
    @media print {
        /* Hide elements not relevant for printing */
        .print\:hidden, .mt-6 {
            display: none !important;
        }

        /* Ensure table takes full width and prevents overflow */
        .overflow-x-auto {
            overflow-x: visible !important;
        }
        table {
            width: 100% !important;
            table-layout: fixed !important; /* Force columns to respect width */
        }
        table th,
        table td {
            white-space: normal !important; /* Allow text to wrap */
            word-wrap: break-word !important; /* Break long words */
            padding: 4px 8px !important; /* Smaller padding for more space */
            font-size: 10px !important; /* Optionally reduce font size for print */
        }

        /* Adjust header and container for print */
        h1 {
            font-size: 24px !important;
            margin-bottom: 10px !important;
            text-align: center !important; /* Center the title */
            color: black !important; /* Change text color to black */
        }
        h1 .print-hidden-text {
            display: none !important;
        }
        p.mb-8.text-gray-700 {
            display: none !important;
        }
        h2 {
            font-size: 20px !important;
            margin-bottom: 10px !important;
        }
        .container {
            padding: 0 !important;
            margin: 0 !important;
        }
        .bg-white.shadow-md.rounded-lg.p-8 {
            padding: 10px !important;
            margin-bottom: 10px !important;
            box-shadow: none !important;
            border: 1px solid #eee;
        }
        table th:last-child,
        table td:last-child {
            display: none !important; /* Hide the 'Petugas' column */
        }
    }
</style>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-extrabold text-gray-800 mb-6">Riwayat Aktivitas</h1>
    <p class="mb-8 text-gray-700">Lihat semua riwayat penambahan dan pengurangan stok bahan kimia.</p>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-8">
        <div class="flex justify-between items-center mb-4 print:hidden">
            <h2 class="text-2xl font-semibold">Riwayat Aktivitas</h2>
            <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Cetak
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nama Bahan
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Jenis
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Jumlah
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Keterangan
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Petugas
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($riwayats as $r)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $r->created_at->format('d-m-Y H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $r->bahan->nama_bahan }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            @if($r->tipe == 'tambah')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                + Tambah
                            </span>
                            @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                - Kurangi
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $r->jumlah }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $r->keterangan }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $r->user->name }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            Belum ada riwayat aktivitas
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
            Kembali ke Dashboard Admin
        </a>
        @else
        <a href="{{ route('staff.dashboard') }}"
            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
            Kembali ke Dashboard Staff
        </a>
        @endif
    </div>
</div>
@endsection
