
<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Daftar Barang</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('items.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Tambah Barang
        </a>

        <table class="w-full mt-6 border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Kode</th>
                    <th class="border p-2">Nama</th>
                    <th class="border p-2">Kategori</th>
                    <th class="border p-2">Satuan</th>
                    <th class="border p-2">Stok</th>
                    <th class="border p-2">Stok Minimum</th>
                </tr>
            </thead>

            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td class="border p-2">{{ $item->kode }}</td>
                        <td class="border p-2">{{ $item->nama }}</td>
                        <td class="border p-2">{{ $item->kategori }}</td>
                        <td class="border p-2">{{ $item->satuan }}</td>
                        <td class="border p-2">{{ $item->stok }}</td>
                        <td class="border p-2">{{ $item->stok_minimum }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center p-4">
                            Belum ada barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
