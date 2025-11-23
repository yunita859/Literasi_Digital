<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Buku</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <form action="{{ route('admin.book.update', $book->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label>Judul</label>
                    <input type="text" name="judul" class="w-full border-gray-300 rounded" value="{{ $book->judul }}" required>
                </div>

                <div class="mb-4">
                    <label>Penulis</label>
                    <input type="text" name="penulis" class="w-full border-gray-300 rounded" value="{{ $book->penulis }}" required>
                </div>

                <div class="mb-4">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" class="w-full border-gray-300 rounded" value="{{ $book->penerbit }}" required>
                </div>

                <div class="mb-4">
                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="w-full border-gray-300 rounded" value="{{ $book->tahun_terbit }}" required>
                </div>

                <div class="mb-4">
                    <label>Isi Artikel</label>
                    <textarea name="isi_artikel" rows="6" class="w-full border-gray-300 rounded" required>{{ $book->isi_artikel }}</textarea>
                </div>

                <div class="flex justify-end">
                    <x-primary-button>Perbarui</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

