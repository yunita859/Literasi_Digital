<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Buku</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <form action="{{ route('admin.book.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label>Judul</label>
                    <input type="text" name="judul" class="w-full border-gray-300 rounded" required>
                </div>

                <div class="mb-4">
                    <label>Penulis</label>
                    <input type="text" name="penulis" class="w-full border-gray-300 rounded" required>
                </div>

                <div class="mb-4">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" class="w-full border-gray-300 rounded" required>
                </div>

                <div class="mb-4">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="w-full border-gray-300 rounded" required>
                </div>

                <div class="mb-4">
                    <label>Isi Artikel</label>
                    <textarea name="isi_artikel" rows="6" class="w-full border-gray-300 rounded" required></textarea>
                </div>

                <div class="flex justify-end">
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

