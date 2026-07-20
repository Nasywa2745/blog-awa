<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-xl text-gray-800 leading-tight">
            Artikel Saya 📝
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-2xl">

                <a href="{{ route('articles.create') }}" class="inline-block bg-blush-rose text-white px-5 py-2 rounded-full text-sm font-medium hover:opacity-90 mb-4">
                    + Tulis Artikel
                </a>

                <div class="space-y-3">
                    @foreach ($articles as $article)
                        <div class="flex items-center justify-between bg-blush-pink/10 rounded-2xl p-4">
                            <div>
                                <p class="font-medium">{{ $article->title }}</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs bg-blush-blue/30 text-gray-700 px-3 py-1 rounded-full">
                                        {{ $article->category->name }}
                                    </span>
                                    <span class="text-xs px-3 py-1 rounded-full {{ $article->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $article->status === 'published' ? 'Published' : 'Draft' }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 text-sm">
                                <a href="{{ route('articles.edit', $article->id) }}" class="text-blush-rose font-medium">Edit</a>

                                <form action="{{ route('articles.destroy', $article->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin hapus?')" class="text-red-400 font-medium">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</x-app-layout>