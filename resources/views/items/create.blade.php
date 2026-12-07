<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Tambah Barang</h1>

        <form action="{{ route('items.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label>Kode Barang</label>
                <input type="text" name="kode" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label>Nama Barang</label>
                <input type="text" name="nama" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label>Kategori</label>
                <input type="text" name="kategori" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label>Satuan</label>
                <input type="text" name="satuan" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label>Stok</label>
                <input type="number" name="stok" class="w-full border rounded p-2" min="0" required>
            </div>

            <div class="mb-4">
                <label>Stok Minimum</label>
                <input type="number" name="stok_minimum" class="w-full border rounded p-2" min="0" required>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan Barang
            </button>
        </form>
    </div>
</x-app-layout>
