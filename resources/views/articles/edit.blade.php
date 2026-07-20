<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-xl text-gray-800 leading-tight">
            Edit Artikel ✏️
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-2xl">

                <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Judul</label>
                        <input type="text" name="title" value="{{ old('title', $article->title) }}" class="mt-1 block w-full border-0 bg-blush-pink/10 rounded-xl">
                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Konten</label>
                        <textarea name="content" rows="8" class="mt-1 block w-full border-0 bg-blush-pink/10 rounded-xl">{{ old('content', $article->content) }}</textarea>
                        @error('content')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Kategori</label>
                        <select name="category_id" class="mt-1 block w-full border-0 bg-blush-pink/10 rounded-xl">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Thumbnail saat ini</label>
                        @if ($article->thumbnail)
                            <img src="{{ Storage::url($article->thumbnail) }}" class="w-32 h-32 object-cover rounded-xl mb-2">
                        @else
                            <p class="text-gray-500 text-sm">Belum ada thumbnail</p>
                        @endif

                        <label class="block font-medium text-sm text-gray-700 mt-2">Ganti Thumbnail (opsional)</label>
                        <input type="file" name="thumbnail" class="mt-1 block w-full bg-blush-pink/10 rounded-xl">
                        @error('thumbnail')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Status</label>
                        <select name="status" class="mt-1 block w-full border-0 bg-blush-pink/10 rounded-xl">
                            <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>Publikasikan</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-blush-rose text-white px-5 py-2 rounded-full text-sm font-medium hover:opacity-90">Update</button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>