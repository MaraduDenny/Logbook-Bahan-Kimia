@extends('staff.layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">
    <div class="container mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <!-- Header dengan Tombol Logout -->
        <div class="flex justify-between items-center mb-8">
            <div class="flex items-center space-x-3">
                <div class="bg-indigo-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard Staff</h1>
                    <p class="text-gray-600">Sistem Logbook Bahan Kimia</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg shadow-sm transition-all duration-200 flex items-center space-x-2 hover:shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>

        <!-- Welcome Card -->
        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 mb-8">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-full mb-4">
                    <span class="text-2xl">👋</span>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">
                    Selamat Datang, <span class="text-indigo-600">{{ auth()->user()->name }}</span>
                </h2>
                <p class="text-gray-600 text-lg">
                    Anda login sebagai <span class="font-semibold text-indigo-700">Staff</span>. Kelola inventaris bahan kimia dengan mudah.
                </p>
            </div>
        </div>

        <!-- Fitur Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Fitur 1: Tambah Bahan Baru --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white p-3 rounded-xl shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h3 class="ml-3 text-xl font-bold text-gray-900">Tambah Bahan Baru</h3>
                </div>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Tambahkan bahan kimia baru ke dalam sistem inventaris dengan mudah.
                </p>
                <a href="{{ route('staff.daftar_bahan_kimia.create') }}"
                    class="block w-full text-center py-3 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-xl font-semibold hover:from-indigo-600 hover:to-indigo-700 transition-all duration-200 shadow-md hover:shadow-lg">
                    Tambah Sekarang
                </a>
            </div>

            {{-- Fitur 2: Daftar Bahan Kimia --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-3 rounded-xl shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M3 7h18M3 12h18M3 17h18" />
                        </svg>
                    </div>
                    <h3 class="ml-3 text-xl font-bold text-gray-900">Daftar Bahan Kimia</h3>
                </div>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Lihat dan kelola seluruh data bahan kimia yang tersedia di inventaris.
                </p>
                <a href="{{ route('staff.daftar_bahan_kimia.index') }}"
                    class="block w-full text-center py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-md hover:shadow-lg">
                    Lihat Daftar
                </a>
            </div>

            {{-- Fitur 3: Riwayat Aktivitas --}}
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-3 rounded-xl shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M9 12h6m-3-3v6m6 4H6a2 2 0 01-2-2V6a2 2 0 012-2h6l6 6v10a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="ml-3 text-xl font-bold text-gray-900">Riwayat Aktivitas</h3>
                </div>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Pantau semua aktivitas dan perubahan data bahan kimia secara detail.
                </p>
                <a href="{{ route('staff.riwayat.index') }}"
                    class="block w-full text-center py-3 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-purple-700 transition-all duration-200 shadow-md hover:shadow-lg">
                    Lihat Riwayat
                </a>
            </div>

        </div>
    </div>
</div>
@endsection