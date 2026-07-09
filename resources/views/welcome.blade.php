<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - Kabar Burung</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">

    <header class="border-b border-gray-200 bg-white sticky top-0 z-50 shadow-xs">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-3xl font-black tracking-tight text-red-600"> BERITA - KABAR BURUNG</a>
            <div class="space-x-4">
                <a href="/login" class="text-sm font-semibold text-gray-600 hover:text-gray-900">Log In</a>
                <a href="/register" class="bg-red-600 text-white px-4 py-2 rounded-md text-sm font-semibold hover:bg-red-700 transition">Daftar</a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <div class="border-b border-gray-300 pb-2 mb-6">
            <h2 class="text-xl font-bold uppercase tracking-wider text-gray-700">Berita Utama</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php $posts = \App\Models\Post::all(); @endphp
            
            @forelse($posts as $post)
                <article class="bg-white rounded-lg shadow-xs overflow-hidden border border-gray-100 flex flex-col justify-between">
                    <div>
                        @if($post->image)
                            <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-5">
                            <span class="inline-block bg-red-100 text-red-700 text-xs font-bold uppercase px-2 py-1 rounded mb-3">
                                {{ $post->category }}
                            </span>
                            <h3 class="text-xl font-bold leading-snug hover:text-red-600 mb-2">
                                <a href="#">{{ $post->title }}</a>
                            </h3>
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                                {{ $post->content }}
                            </p>
                        </div>
                    </div>
                    <div class="px-5 pb-5 pt-2 border-t border-gray-50 text-xs text-gray-500 flex justify-between items-center">
                        <span>Oleh: <strong class="text-gray-700">{{ $post->publisher }}</strong></span>
                        <span>{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                </article>
            @empty
                <p class="text-gray-500 col-span-3 text-center py-12">Belum ada berita yang diterbitkan.</p>
            @endforelse
        </div>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-8 mt-12 border-t border-gray-800">
        <div class="max-w-6xl mx-auto px-4 text-center text-sm">
            <p>&copy; 2026 Berita - Kabar Burung. Tugas Praktikum Pemrograman Web.</p>
        </div>
    </footer>

</body>
</html>