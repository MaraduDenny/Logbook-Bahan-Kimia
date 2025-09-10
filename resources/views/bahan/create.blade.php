@extends('staff.layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-4xl font-extrabold text-blue-800 mb-6 text-center">Tambah Bahan Kimia Baru</h2>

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

        <div class="bg-white shadow-lg rounded-lg p-8 border-b-4 border-blue-500 max-w-2xl mx-auto">
            <form action="{{ route('staff.daftar_bahan_kimia.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="nomor" class="block text-sm font-medium text-gray-700">Nomor</label>
                    <input type="text" name="nomor" id="nomor" value="{{ old('nomor') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('nomor') border-red-500 @enderror">
                    @error('nomor')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_bahan" class="block text-sm font-medium text-gray-700">Nama Bahan <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_bahan" id="nama_bahan" value="{{ old('nama_bahan') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('nama_bahan') border-red-500 @enderror"
                        required>
                    @error('nama_bahan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="rumus_kimia" class="block text-sm font-medium text-gray-700">Rumus Kimia</label>
                    <input type="text" name="rumus_kimia" id="rumus_kimia" value="{{ old('rumus_kimia') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('rumus_kimia') border-red-500 @enderror">
                    @error('rumus_kimia')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="stok" class="block text-sm font-medium text-gray-700">Stok Awal <span
                                class="text-red-500">*</span></label>
                        <input type="number" name="stok" id="stok" value="{{ old('stok', 0) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('stok') border-red-500 @enderror"
                            required min="0">
                        @error('stok')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="satuan" class="block text-sm font-medium text-gray-700">Satuan <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="satuan" id="satuan" value="{{ old('satuan') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('satuan') border-red-500 @enderror"
                            required>
                        @error('satuan')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="kemasan" class="block text-sm font-medium text-gray-700">Kemasan</label>
                    <input type="text" name="kemasan" id="kemasan" value="{{ old('kemasan') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('kemasan') border-red-500 @enderror">
                    @error('kemasan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                    <textarea name="keterangan" id="keterangan"
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('keterangan') border-red-500 @enderror"
                        rows="4">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end mt-8 space-x-4">
                    <a href="{{ route('staff.daftar_bahan_kimia.index') }}"
                        class="inline-flex items-center px-6 py-3 bg-gray-500 text-white font-semibold text-md rounded-lg shadow-md hover:bg-gray-600 transition duration-300 transform hover:-translate-y-1">
                        Kembali
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white text-md font-semibold rounded-lg shadow-md hover:bg-blue-700 transition duration-300 transform hover:-translate-y-1">
                        Simpan Bahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
