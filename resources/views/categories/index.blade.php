<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-xl text-gray-800 leading-tight">
            Kategori Saya 🏷️
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-2xl">

                <a href="{{ route('categories.create') }}" class="inline-block bg-blush-rose text-white px-5 py-2 rounded-full text-sm font-medium hover:opacity-90 mb-4">
                    + Tambah Kategori
                </a>

                <div class="space-y-3">
                    @foreach ($categories as $category)
                        <div class="flex items-center justify-between bg-blush-pink/10 rounded-2xl p-4">
                            <div>
                                <p class="font-medium">{{ $category->name }}</p>
                                <p class="text-sm text-gray-500 mt-1">{{ $category->description }}</p>
                            </div>

                            <div class="flex items-center gap-3 text-sm flex-shrink-0 ml-4">
                                <a href="{{ route('categories.edit', $category->id) }}" class="text-blush-rose font-medium">Edit</a>

                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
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