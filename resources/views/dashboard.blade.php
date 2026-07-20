<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <div class="py-12 bg-gradient-to-b from-blush-pink/20 to-blush-blue/10 min-h-screen -mt-12 pt-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-gradient-to-r from-blush-pink to-blush-blue rounded-2xl shadow p-8 text-white flex items-center gap-4">
                <div class="text-5xl">🦄</div>
                <div>
                    <h1 class="text-2xl font-bold">Halo, {{ Auth::user()->name }} 👋🏻</h1>
                    <p class="mt-1 text-white/90">Selamat datang kembali di Blog Awa.</p>
                    <p class="mt-2 text-white/80 text-sm">Kelola artikel, kategori, dan bagikan tulisan terbaikmu.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blush-pink/40 flex items-center justify-center text-blush-rose text-xl">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">{{ $totalArticles }}</p>
                        <p class="text-sm text-gray-500">Total Artikel</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blush-blue/40 flex items-center justify-center text-blue-500 text-xl">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">{{ $totalCategories }}</p>
                        <p class="text-sm text-gray-500">Total Kategori</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xl">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">{{ $totalPublished }}</p>
                        <p class="text-sm text-gray-500">Artikel Published</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="font-heading font-semibold text-lg mb-4">Artikel Terbaru</h3>

                    @forelse ($latestArticles as $article)
                        <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                            <div>
                                <p class="font-medium">{{ $article->title }}</p>
                                <p class="text-xs text-gray-400">{{ $article->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="text-xs px-3 py-1 rounded-full {{ $article->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                {{ ucfirst($article->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Belum ada artikel. Yuk mulai menulis!</p>
                    @endforelse
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="font-heading font-semibold text-lg mb-4">Quick Menu</h3>
                    <div class="space-y-3">
                        <a href="{{ route('articles.create') }}" class="flex items-center gap-3 bg-blush-pink/10 hover:bg-blush-pink/20 rounded-xl px-4 py-3 text-sm font-medium">
                            <i class="bi bi-pencil-square text-blush-rose"></i> Tambah Artikel
                        </a>
                        <a href="{{ route('categories.create') }}" class="flex items-center gap-3 bg-blush-pink/10 hover:bg-blush-pink/20 rounded-xl px-4 py-3 text-sm font-medium">
                            <i class="bi bi-tag text-blush-rose"></i> Tambah Kategori
                        </a>
                        <a href="{{ route('public.index') }}" class="flex items-center gap-3 bg-blush-pink/10 hover:bg-blush-pink/20 rounded-xl px-4 py-3 text-sm font-medium">
                            <i class="bi bi-eye text-blush-rose"></i> Lihat Blog
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="font-heading font-semibold text-lg mb-4">Aktivitas Terbaru</h3>

                    @forelse ($recentComments as $comment)
                        <div class="flex items-start gap-3 py-3 border-b border-gray-100 last:border-0">
                            <div class="w-8 h-8 rounded-full bg-blush-blue text-white flex items-center justify-center text-xs font-semibold flex-shrink-0">
                                {{ strtoupper(substr($comment->name, 0, 1)) }}
                            </div>
                            <p class="text-sm">
                                <span class="font-medium">{{ $comment->name }}</span> mengomentari
                                <span class="font-medium">{{ $comment->article->title }}</span>
                                <span class="text-gray-400 text-xs block">{{ $comment->created_at->diffForHumans() }}</span>
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Belum ada aktivitas terbaru.</p>
                    @endforelse
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="font-heading font-semibold text-lg mb-4">Informasi Akun</h3>
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 rounded-full bg-blush-purple text-white flex items-center justify-center font-semibold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="text-blush-rose text-sm font-medium">Edit Profil →</a>
                </div>
            </div>

            <footer class="text-center text-gray-400 text-xs py-6">
                Blog Awa — Project UAS Pemrograman Web Lanjut
            </footer>

        </div>
    </div>
</x-app-layout>