@php
    use Illuminate\Support\Facades\Storage;
@endphp

<x-public-layout>

    <a href="{{ route('public.index') }}" class="inline-flex items-center gap-1 text-blush-rose font-medium mb-4 text-sm">
        &larr; Kembali ke Beranda
    </a>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        @if ($article->thumbnail)
            <img src="{{ Storage::url($article->thumbnail) }}" class="w-full h-72 object-cover">
        @else
            <div class="w-full h-72 bg-gradient-to-br from-blush-purple to-blush-blue"></div>
        @endif

        <div class="p-8">
            <span class="inline-block bg-blush-pink/40 text-blush-rose text-xs font-medium px-3 py-1 rounded-full mb-3">
                {{ $article->category->name }}
            </span>

            <h1 class="font-heading text-3xl font-bold mb-2">{{ $article->title }}</h1>

            <p class="text-sm text-gray-400 mb-6">
                Ditulis oleh {{ $article->user->name }} &middot; {{ $article->created_at->format('d M Y') }}
            </p>

            <div class="prose max-w-none text-gray-700 leading-relaxed">
                {{ $article->content }}
            </div>

            <div class="mt-10 pt-6 border-t border-dashed border-blush-pink">
                <h3 class="font-heading text-lg font-semibold mb-4">💬 Tinggalkan Komentar</h3>

                <form action="{{ route('comments.store', $article->id) }}" method="POST" class="bg-blush-pink/10 p-5 rounded-2xl">
                    @csrf

                    <div class="mb-3">
                        <input type="text" name="name" placeholder="Nama kamu" value="{{ old('name') }}" class="border-0 rounded-xl w-full bg-white">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <textarea name="content" placeholder="Tulis komentar..." class="border-0 rounded-xl w-full bg-white">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="bg-blush-rose text-white px-5 py-2 rounded-full text-sm font-medium hover:opacity-90">
                        Kirim Komentar
                    </button>
                </form>
            </div>

            <div class="mt-6">
                <h3 class="font-heading text-lg font-semibold mb-4">
                    {{ $article->comments->count() }} Komentar
                </h3>

                @forelse ($article->comments()->latest()->get() as $comment)
                    <div class="flex gap-3 py-3 border-b border-gray-100">
                        <div class="w-9 h-9 rounded-full bg-blush-blue text-white flex items-center justify-center text-sm font-semibold flex-shrink-0">
                            {{ strtoupper(substr($comment->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium text-sm">{{ $comment->name }}</p>
                            <p class="text-gray-600 text-sm">{{ $comment->content }}</p>
                            <p class="text-gray-400 text-xs mt-1">{{ $comment->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Belum ada komentar. Jadilah yang pertama!</p>
                @endforelse
            </div>
        </div>

    </div>

</x-public-layout>