<x-app-layout>
<div class="max-w-4xl mx-auto mt-10">
    <img src="{{ asset('storage/'.$book->image) }}" class="w-full rounded-lg mb-6">
    <h2 class="text-3xl font-bold text-orange-600 mb-2">{{ $book->title }}</h2>
    <p class="text-gray-600 mb-4">Oleh: {{ $book->author }}</p>
    <p class="text-gray-700 leading-relaxed">{{ $book->content }}</p>
</div>
</x-app-layout>
