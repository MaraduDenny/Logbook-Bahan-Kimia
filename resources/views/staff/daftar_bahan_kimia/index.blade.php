@extends('staff.layouts.app')

@section('content')
<style>
    @media print {
        /* Hide elements not relevant for printing */
        .print\:hidden, .flex.items-center.space-x-3.mt-4.sm\:mt-0 {
            display: none !important;
        }
        .mt-6 a.inline-flex.items-center {
            display: none !important; /* Hide "Kembali ke Dashboard Admin" button */
        }

        /* Hide the "Aksi" column */
        table th:last-child,
        table td:last-child {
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
            text-align: center !important; /* Default to center for print */
        }

        /* Override specific columns for better readability */
        table th:nth-child(2), /* Nama Bahan */
        table td:nth-child(2) {
            text-align: left !important;
        }
        table th:nth-child(4), /* Stok */
        table td:nth-child(4) {
            text-align: right !important;
        }
        table th:nth-child(7), /* Keterangan */
        table td:nth-child(7) {
            text-align: left !important;
        }

        /* Adjust header and container for print */
        h2 {
            font-size: 20px !important;
            text-align: center !important; /* Center the title */
        }
        .container {
            padding: 0 !important;
            margin: 0 !important;
        }
        /* Target the header div to center its content */
        .flex.flex-col.sm\:flex-row.justify-between.items-center.bg-white.p-6.rounded-xl.shadow-md.mb-8 {
            display: block !important; /* Override flex display */
            text-align: center !important; /* Center content within this block */
            padding: 10px !important;
            margin-bottom: 10px !important;
            box-shadow: none !important;
            border: 1px solid #eee;
        }
    }
</style>
<div class="container mx-auto px-4 py-10">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-center bg-white p-6 rounded-xl shadow-md mb-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">Daftar Bahan Kimia</h2>
        <div class="flex items-center space-x-3 mt-4 sm:mt-0 print:hidden">
            @if(Auth::user()->role === 'staff')
            <a href="{{ route('staff.daftar_bahan_kimia.create') }}"
               class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg shadow hover:bg-indigo-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6v12m6-6H6"/>
                </svg>
                Tambah Bahan
            </a>
            @endif
            <button onclick="window.print()"
                    class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg shadow hover:bg-blue-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6m4 0H9m7 0v-4m-7 4v-4m7 4h1a2 2 0 002-2V9a2 2 0 00-2-2H8a2 2 0 00-2 2v7a2 2 0 002 2h1"/>
                </svg>
                Cetak
            </button>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="mb-6 flex items-center justify-between p-4 bg-green-100 text-green-800 rounded-lg shadow-sm transition">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0a9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <button @click="show = false" class="text-green-600 hover:text-green-900">
                ✕
            </button>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="mb-6 flex items-center justify-between p-4 bg-red-100 text-red-800 rounded-lg shadow-sm transition">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0a9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            <button @click="show = false" class="text-red-600 hover:text-red-900">
                ✕
            </button>
        </div>
    @endif

    <!-- Tabel -->
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-gray-700">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold border-b">
                    <tr>
                        <th class="px-6 py-4 text-left">Nomor</th>
                        <th class="px-6 py-4 text-left">Nama Bahan</th>
                        <th class="px-6 py-4 text-left">Rumus Kimia</th>
                        <th class="px-6 py-4 text-right">Stok</th>
                        <th class="px-6 py-4 text-left">Satuan</th>
                        <th class="px-6 py-4 text-left">Kemasan</th>
                        <th class="px-6 py-4 text-left">Keterangan</th>
                        @if(Auth::user()->role === 'staff')
                        <th class="px-6 py-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                @forelse($bahans as $bahan)
                    <tr class="hover:bg-gray-50 border-b">
                        <td class="px-6 py-4">{{ $bahan->nomor }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $bahan->nama_bahan }}</td>
                        <td class="px-6 py-4">{{ $bahan->rumus_kimia }}</td>
                        <td class="px-6 py-4 text-right">{{ $bahan->stok }}</td>
                        <td class="px-6 py-4">{{ $bahan->satuan }}</td>
                        <td class="px-6 py-4">{{ $bahan->kemasan }}</td>
                        <td class="px-6 py-4">{{ $bahan->keterangan }}</td>
                        @if(Auth::user()->role === 'staff')
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('staff.bahan.formTambah', $bahan->id) }}"
                                   class="px-3 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700 transition">
                                    + Stok
                                </a>
                                <a href="{{ route('staff.bahan.formKurangi', $bahan->id) }}"
                                   class="px-3 py-1 text-xs bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                                    - Stok
                                </a>
                                <form action="{{ route('staff.bahan.destroy', $bahan->id) }}" method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus bahan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-6 text-center text-gray-500">
                            Tidak ada data bahan kimia.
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
