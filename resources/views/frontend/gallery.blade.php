<x-public-layout>
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-indigo-600 to-purple-600 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Gallery</h1>
            <p class="text-indigo-100 text-lg">Dokumentasi kegiatan dan fasilitas sekolah</p>
        </div>
    </section>

    <div x-data="{ 
        lightboxOpen: false, 
        activeImage: '', 
        activeTitle: '', 
        activeDescription: '',
        openLightbox(image, title, description) {
            this.activeImage = image;
            this.activeTitle = title;
            this.activeDescription = description;
            this.lightboxOpen = true;
            document.body.style.overflow = 'hidden';
        },
        closeLightbox() {
            this.lightboxOpen = false;
            document.body.style.overflow = 'auto';
            setTimeout(() => {
                this.activeImage = '';
                this.activeTitle = '';
                this.activeDescription = '';
            }, 300);
        }
    }" 
    @keydown.escape.window="closeLightbox()">
        
        <!-- Gallery Grid -->
        <section class="py-20 bg-white dark:bg-slate-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Filter Tabs -->
                <div class="flex flex-wrap justify-center gap-3 mb-12">
                    <a href="{{ route('gallery') }}" class="px-6 py-2 rounded-full text-sm font-medium transition-colors {{ !$activeCategory ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-slate-700' }}">Semua</a>
                    <a href="{{ route('gallery', ['category' => 'kegiatan']) }}" class="px-6 py-2 rounded-full text-sm font-medium transition-colors {{ $activeCategory === 'kegiatan' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-slate-700' }}">Kegiatan</a>
                    <a href="{{ route('gallery', ['category' => 'fasilitas']) }}" class="px-6 py-2 rounded-full text-sm font-medium transition-colors {{ $activeCategory === 'fasilitas' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-slate-700' }}">Fasilitas</a>
                    <a href="{{ route('gallery', ['category' => 'prestasi']) }}" class="px-6 py-2 rounded-full text-sm font-medium transition-colors {{ $activeCategory === 'prestasi' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-slate-700' }}">Prestasi</a>
                </div>

                <!-- Gallery Masonry -->
                @php
                    $columns = [[], [], [], []];
                    foreach ($galleries as $index => $gallery) {
                        $columns[$index % 4][] = $gallery;
                    }
                @endphp

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($columns as $column)
                        <div class="grid gap-4 content-start">
                            @foreach ($column as $gallery)
                                <div class="group relative overflow-hidden rounded-xl shadow-lg bg-gray-100 dark:bg-slate-800 cursor-pointer break-inside-avoid"
                                     @click="openLightbox('{{ $gallery->getImageUrl() }}', '{{ $gallery->title }}', '{{ $gallery->description }}')">
                                    <img src="{{ $gallery->getImageUrl() }}" alt="{{ $gallery->title }}" class="h-auto max-w-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-center justify-center p-4 text-center">
                                        <h3 class="text-white font-bold text-base mb-1">{{ $gallery->title }}</h3>
                                        <p class="text-gray-200 text-xs mb-2">{{ ucfirst($gallery->category) }}</p>
                                        <p class="mt-2 text-white text-[10px] bg-white/20 px-2 py-1 rounded-full backdrop-blur-sm border border-white/30">Lihat</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                @if($galleries->isEmpty())
                    <div class="col-span-full text-center py-12">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400 text-lg">Belum ada gambar di kategori ini.</p>
                    </div>
                @endif

                <div class="mt-12">
                    {{ $galleries->links() }}
                </div>
            </div>
        </section>

        <!-- Lightbox Modal -->
        <div x-show="lightboxOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[100] flex items-center justify-center bg-black/95 backdrop-blur-sm p-4"
             style="display: none;">
            
            <!-- Close Button -->
            <button @click="closeLightbox()" class="absolute top-4 right-4 text-white/70 hover:text-white transition-colors z-[101]">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Image Container -->
            <div class="relative max-w-7xl max-h-[90vh] w-full flex flex-col items-center justify-center" @click.outside="closeLightbox()">
                <img :src="activeImage" :alt="activeTitle" 
                     class="max-w-full max-h-[80vh] object-contain rounded-lg shadow-2xl">
                
                <div class="mt-4 text-center max-w-2xl px-4">
                    <h3 class="text-2xl font-bold text-white mb-2" x-text="activeTitle"></h3>
                    <p class="text-gray-300" x-text="activeDescription"></p>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
