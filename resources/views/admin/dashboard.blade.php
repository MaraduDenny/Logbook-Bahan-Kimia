@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">
    <div class="container mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Dashboard Admin</h1>
        <p class="mb-8 text-gray-600 text-lg">Selamat datang kembali, <b class="text-blue-700">{{ auth()->user()->name }}</b>! Anda login sebagai <b class="text-blue-700">Admin</b>.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Card Daftar Bahan -->
            <a href="{{ route('staff.daftar_bahan_kimia.index') }}"
                class="block bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-3 rounded-xl shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="ml-3 text-xl font-bold text-gray-900">Daftar Bahan</h3>
                </div>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Kelola dan lihat semua bahan kimia.
                </p>
                <div class="block w-full text-center py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-md hover:shadow-lg">
                    Lihat Daftar
                </div>
            </a>

            <!-- Card Riwayat Aktivitas -->
            <a href="{{ route('staff.riwayat.index') }}"
                class="block bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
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
                <div class="block w-full text-center py-3 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-purple-700 transition-all duration-200 shadow-md hover:shadow-lg">
                    Lihat Riwayat
                </div>
            </a>

        </div>
    </div>
</div>
@endsection