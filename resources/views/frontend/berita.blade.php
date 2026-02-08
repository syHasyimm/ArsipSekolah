<x-public-layout>
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-indigo-600 to-purple-600 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            @if(isset($activeCategory))
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">{{ $activeCategory->name }}</h1>
                <p class="text-indigo-100 text-lg">Berita dalam kategori {{ $activeCategory->name }}</p>
            @else
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Berita & Pengumuman</h1>
                <p class="text-indigo-100 text-lg">Informasi terbaru seputar kegiatan sekolah</p>
            @endif
        </div>
    </section>

    <!-- News Grid -->
    <section class="py-20 bg-white dark:bg-gray-800 transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    @if($posts->count() > 0)
                    <!-- Featured News (First Post) -->
                    @php $featuredPost = $posts->first(); @endphp
                    <article class="bg-white dark:bg-gray-700 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-600 transition-colors duration-200">
                        @if($featuredPost->featured_image)
                        <div class="h-64 overflow-hidden">
                            <img src="{{ $featuredPost->featured_image_url }}" alt="{{ $featuredPost->title }}" class="w-full h-full object-cover">
                        </div>
                        @else
                        <div class="h-64 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <svg class="w-24 h-24 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                            </svg>
                        </div>
                        @endif
                        <div class="p-6">
                            <span class="inline-block px-3 py-1 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 text-xs font-medium rounded-full mb-3">
                                {{ $featuredPost->categoryPost->name ?? 'Berita' }}
                            </span>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">{{ $featuredPost->title }}</h2>
                            <p class="text-gray-600 dark:text-gray-300 mb-4">{{ $featuredPost->excerpt ?? Str::limit($featuredPost->content, 150) }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $featuredPost->published_at->format('d M Y') }}</span>
                                <a href="{{ route('berita.show', $featuredPost->slug) }}" class="text-indigo-600 dark:text-indigo-400 font-medium text-sm hover:text-indigo-700 dark:hover:text-indigo-300">Baca Selengkapnya →</a>
                            </div>
                        </div>
                    </article>

                    <!-- News List (Remaining Posts) -->
                    <div class="space-y-6">
                        @foreach($posts->skip(1) as $post)
                        <article class="flex gap-6 bg-white dark:bg-gray-700 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-600 hover:shadow-md transition-all">
                            @if($post->featured_image)
                            <div class="w-32 h-24 rounded-lg flex-shrink-0 overflow-hidden">
                                <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                            </div>
                            @else
                            @php
                                $gradients = [
                                    'from-emerald-400 to-teal-500',
                                    'from-amber-400 to-orange-500',
                                    'from-pink-400 to-rose-500',
                                    'from-blue-400 to-indigo-500',
                                    'from-purple-400 to-violet-500',
                                ];
                                $gradient = $gradients[$loop->index % count($gradients)];
                            @endphp
                            <div class="w-32 h-24 bg-gradient-to-br {{ $gradient }} rounded-lg flex-shrink-0 flex items-center justify-center">
                                <svg class="w-10 h-10 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                            </div>
                            @endif
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900 dark:text-white mb-1 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    <a href="{{ route('berita.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="text-gray-600 dark:text-gray-300 text-sm mb-2">{{ Str::limit($post->excerpt ?? $post->content, 80) }}</p>
                                <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                                    <span>{{ $post->published_at->format('d M Y') }}</span>
                                    @if($post->categoryPost)
                                    <span class="px-2 py-0.5 bg-gray-100 dark:bg-gray-600 rounded">{{ $post->categoryPost->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $posts->links() }}
                    </div>
                    @else
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-300 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400 text-lg">Belum ada berita yang dipublikasikan</p>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Categories -->
                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-2xl p-6 transition-colors duration-200">
                        <h3 class="font-bold text-gray-900 dark:text-white mb-4">Kategori</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('berita') }}" class="{{ !isset($activeCategory) ? 'text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-600 dark:text-gray-300' }} hover:text-indigo-600 dark:hover:text-indigo-400 flex justify-between transition-colors">
                                    <span>Semua</span>
                                </a>
                            </li>
                            @forelse($categories as $category)
                            <li>
                                <a href="{{ route('berita', ['category' => $category->slug]) }}" class="{{ isset($activeCategory) && $activeCategory->id === $category->id ? 'text-indigo-600 dark:text-indigo-400 font-medium' : 'text-gray-600 dark:text-gray-300' }} hover:text-indigo-600 dark:hover:text-indigo-400 flex justify-between transition-colors">
                                    <span>{{ $category->name }}</span>
                                    <span class="text-gray-400 dark:text-gray-500">({{ $category->posts_count }})</span>
                                </a>
                            </li>
                            @empty
                            <li class="text-gray-400 dark:text-gray-500 text-sm">Belum ada kategori</li>
                            @endforelse
                        </ul>
                    </div>

                    <!-- Quick Links -->
                   
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
