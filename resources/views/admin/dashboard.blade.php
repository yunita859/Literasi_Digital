<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Buku</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('admin.book.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Buku</a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow sm:rounded-lg p-6">
            <table class="w-full border border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 border">Judul</th>
                        <th class="p-2 border">Penulis</th>
                        <th class="p-2 border">Penerbit</th>
                        <th class="p-2 border">Tahun</th>
                        <th class="p-2 border">Isi Artikel</th>
                        <th class="p-2 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td class="p-2 border">{{ $book->judul }}</td>
                            <td class="p-2 border">{{ $book->penulis }}</td>
                            <td class="p-2 border">{{ $book->penerbit }}</td>
                            <td class="p-2 border">{{ $book->tahun_terbit }}</td>
                            <td class="p-2 border">{{ Str::limit($book->isi_artikel, 60) }}</td>
                            <td class="p-2 border text-center">
                                <a href="{{ route('admin.book.edit', $book->id) }}" class="bg-yellow-400 px-2 py-1 rounded">Edit</a>
                                <form action="{{ route('admin.book.destroy', $book->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-gray-500">Belum ada buku</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>



