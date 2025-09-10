<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Tambah Catatan Logbook</h1>

    <form method="POST" action="{{ route('logbook.store') }}">
        @csrf

        <label>Bahan Kimia:</label>
        <select name="bahan_id" class="border p-2 w-full mb-2">
            @foreach($bahans as $bahan)
            <option value="{{ $bahan->id }}">{{ $bahan->nama_bahan }} (Stok: {{ $bahan->stok }} {{ $bahan->satuan }})
            </option>
            @endforeach
        </select>

        <label>Tipe:</label>
        <select name="tipe" class="border p-2 w-full mb-2">
            <option value="tambah">Tambah</option>
            <option value="ambil">Ambil</option>
        </select>

        <label>Jumlah:</label>
        <input type="number" name="jumlah" class="border p-2 w-full mb-2">

        <label>Keterangan:</label>
        <textarea name="keterangan" class="border p-2 w-full mb-2"></textarea>

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</x-app-layout>