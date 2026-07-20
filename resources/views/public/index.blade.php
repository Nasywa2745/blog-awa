@php
    use Illuminate\Support\Facades\Storage;
@endphp

<x-public-layout>

    <div class="bg-gradient-to-br from-blush-purple via-blush-pink to-blush-blue rounded-3xl p-10 text-center text-white mb-10 shadow-lg">
        <h1 class="font-heading text-4xl font-bold mb-2">Cerita, Ide & Semua Tulisanku ✨</h1>
        <p class="text-white/90">Tempat aku berbagi pemikiran, satu artikel setiap waktu.</p>
    </div>

    <form action="{{ route('public.index') }}" method="GET" class="mb-8 flex flex-col sm:flex-row gap-3 bg-white p-3 rounded-2xl shadow-sm">
        <input type="text" name="search" placeholder="🔍 Cari judul artikel..." value="{{ request('search') }}" class="border-0 focus:ring-0 rounded-xl flex-1 bg-blush-pink/10">

        <select name="category" class="border-0 focus:ring-0 rounded-xl bg-blush-pink/10">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="bg-blush-rose text-white px-6 py-2 rounded-xl font-medium hover:opacity-90">Cari</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse ($articles as $article)
            <a href="{{ route('public.show', $article->slug) }}" class="bg-white rounded-2xl shadow-sm hover:shadow-md transition overflow-hidden group">
                @if ($article->thumbnail)
                    <img src="{{ Storage::url($article->thumbnail) }}" class="w-full h-44 object-cover group-hover:scale-105 transition duration-300">
                @else
                    <div class="w-full h-44 bg-gradient-to-br from-blush-purple to-blush-blue"></div>
                @endif

                <div class="p-5">
                    <span class="inline-block bg-blush-pink/40 text-blush-rose text-xs font-medium px-3 py-1 rounded-full mb-2">
                        {{ $article->category->name }}
                    </span>
                    <h2 class="font-heading font-semibold text-lg leading-snug">{{ $article->title }}</h2>
                    <p class="text-xs text-gray-400 mt-2">
                        {{ $article->user->name }} &middot; {{ $article->created_at->format('d M Y') }}
                    </p>
                </div>
            </a>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-4xl mb-2">📭</p>
                <p class="text-gray-500">Belum ada artikel yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>

</x-public-layout>