<x-app-layout>
<div class="max-w-6xl mx-auto mt-10">
    <h2 class="text-2xl font-bold mb-6 text-orange-600">Koleksi Buku</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($books as $book)
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg overflow-hidden border border-gray-200">
            <img src="{{ asset('storage/'.$book->image) }}" class="w-full h-60 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-lg text-gray-800">{{ $book->title }}</h3>
                <p class="text-gray-500">{{ $book->author }}</p>
                <p class="text-orange-600 font-bold mt-2">${{ $book->price }}</p>
                <a href="{{ route('book.show', $book) }}" class="mt-3 inline-block bg-orange-500 text-white px-4 py-2 rounded-md">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
</x-app-layout>
