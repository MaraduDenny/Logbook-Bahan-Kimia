@extends('staff.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-lg border-t-4 border-red-500">
        <h2 class="text-3xl font-extrabold text-gray-900 mb-6 text-center">Kurangi Stok untuk <span class="text-red-600">{{ $bahan->nama_bahan }}</span></h2>

        <form action="{{ route('staff.bahan.kurangi', $bahan->id) }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah yang dikurangi</label>
                <input type="number" name="jumlah" id="jumlah" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-300 focus:ring focus:ring-red-200 focus:ring-opacity-50 p-2"
                       required min="1">
                @error('jumlah')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700">Petugas</label>
                <textarea name="keterangan" id="keterangan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-300 focus:ring focus:ring-red-200 focus:ring-opacity-50 p-2"
                          rows="3" required>{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center justify-end space-x-4">
                <a href="{{ route('staff.daftar_bahan_kimia.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 active:bg-gray-700 focus:outline-none focus:border-gray-700 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                    Kembali
                </a>
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                    Kurangi Stok
                </button>
            </div>
        </form>
    </div>
</div>
@endsection