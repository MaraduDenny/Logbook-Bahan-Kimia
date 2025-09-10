<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Dashboard Staff</h1>

    {{-- Daftar Bahan Kimia --}}
    <div class="mb-6">
        <h2 class="text-xl font-semibold mb-2">Stok Bahan Kimia</h2>
        <table class="table-auto w-full border">
            <thead>
                <tr>
                    <th class="border px-2 py-1">Nama Bahan</th>
                    <th class="border px-2 py-1">Stok</th>
                    <th class="border px-2 py-1">Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bahans as $bahan)
                <tr>
                    <td class="border px-2 py-1">{{ $bahan->nama_bahan }}</td>
                    <td class="border px-2 py-1">{{ $bahan->stok }}</td>
                    <td class="border px-2 py-1">{{ $bahan->satuan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tombol Tambah Logbook --}}
    <div class="mb-6">
        <a href="{{ route('logbook.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
            + Tambah Catatan Logbook
        </a>
    </div>

    {{-- Riwayat Staff Sendiri --}}
    <div>
        <h2 class="text-xl font-semibold mb-2">Riwayat Anda</h2>
        <table class="table-auto w-full border">
            <thead>
                <tr>
                    <th class="border px-2 py-1">Tanggal</th>
                    <th class="border px-2 py-1">Bahan</th>
                    <th class="border px-2 py-1">Tipe</th>
                    <th class="border px-2 py-1">Jumlah</th>
                    <th class="border px-2 py-1">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayat as $log)
                <tr>
                    <td class="border px-2 py-1">{{ $log->created_at->format('d-m-Y H:i') }}</td>
                    <td class="border px-2 py-1">{{ $log->bahan->nama_bahan }}</td>
                    <td class="border px-2 py-1">{{ ucfirst($log->tipe) }}</td>
                    <td class="border px-2 py-1">{{ $log->jumlah }} {{ $log->bahan->satuan }}</td>
                    <td class="border px-2 py-1">{{ $log->keterangan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>