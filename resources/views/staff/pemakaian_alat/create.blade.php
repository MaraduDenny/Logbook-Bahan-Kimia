 @extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 sm:px-8 lg:px-10 mt-10">
    <h2 class="text-4xl font-extrabold text-blue-800 mb-6 text-center">Catat Pemakaian Alat</h2>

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
        <form action="{{ route('staff.pemakaian_alat.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="nama_alat" class="block text-sm font-medium text-gray-700">Nama Alat <span
                        class="text-red-500">*</span></label>
                <input type="text" name="nama_alat" id="nama_alat" value="{{ old('nama_alat') }}"
                    class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('nama_alat') border-red-500 @enderror"
                    required>
                @error('nama_alat')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah <span
                        class="text-red-500">*</span></label>
                <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}"
                    class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('jumlah') border-red-500 @enderror"
                    required min="1">
                @error('jumlah')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tanggal_pemakaian" class="block text-sm font-medium text-gray-700">Tanggal Pemakaian <span
                        class="text-red-500">*</span></label>
                <input type="date" name="tanggal_pemakaian" id="tanggal_pemakaian" value="{{ old('tanggal_pemakaian', date('Y-m-d')) }}"
                    class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2 @error('tanggal_pemakaian') border-red-500 @enderror"
                    required>
                @error('tanggal_pemakaian')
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
                <a href="{{ route('staff.pemakaian_alat.index') }}"
                    class="inline-flex items-center px-6 py-3 bg-gray-500 text-white font-semibold text-md rounded-lg shadow-md hover:bg-gray-600 transition duration-300 transform hover:-translate-y-1">
                    Kembali
                </a>
                <button type="submit"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white text-md font-semibold rounded-lg shadow-md hover:bg-blue-700 transition duration-300 transform hover:-translate-y-1">
                    Catat Penggunaan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
