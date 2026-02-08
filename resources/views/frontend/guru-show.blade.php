<x-public-layout>
    <x-slot name="title">{{ $teacher->name }} - Biodata Guru</x-slot>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-indigo-900 to-purple-900 text-white py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <a href="{{ route('guru') }}" class="inline-flex items-center text-indigo-200 hover:text-white mb-6 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar Guru
            </a>
            
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="w-40 h-40 rounded-full overflow-hidden border-4 border-white/30 shadow-2xl">
                    @if($teacher->profile_photo)
                        <img src="{{ asset('storage/' . $teacher->profile_photo) }}" alt="{{ $teacher->name }}" class="w-full h-full object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=6366f1&color=fff&size=256" alt="{{ $teacher->name }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="text-center md:text-left">
                    <h1 class="text-4xl font-bold mb-2">{{ $teacher->name }}</h1>
                    <p class="text-xl text-indigo-200 mb-3">{{ $teacher->jabatan ?? 'Guru Pengajar' }}</p>
                    @if($teacher->golongan)
                        <span class="inline-block px-4 py-1 bg-white/20 rounded-full text-sm">
                            Golongan {{ $teacher->golongan }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Personal Info -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Informasi Pribadi
                        </h3>
                        
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500">Nama Lengkap</p>
                                <p class="font-medium text-gray-900">{{ $teacher->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Tempat, Tanggal Lahir</p>
                                <p class="font-medium text-gray-900">{{ $teacher->tempat_tanggal_lahir }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Jabatan</p>
                                <p class="font-medium text-gray-900">{{ $teacher->jabatan ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Golongan</p>
                                <p class="font-medium text-gray-900">{{ $teacher->golongan ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Career History -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                            Jenjang Karir
                        </h3>

                        @if($teacher->careerHistories->count() > 0)
                            <div class="relative">
                                <!-- Timeline line -->
                                <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-indigo-200"></div>
                                
                                <div class="space-y-6">
                                    @foreach($teacher->careerHistories as $career)
                                        <div class="relative flex items-start gap-4">
                                            <!-- Timeline dot -->
                                            <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br {{ $career->isActive() ? 'from-green-400 to-emerald-600' : 'from-indigo-400 to-purple-600' }} rounded-full flex items-center justify-center text-white shadow-lg z-10">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            
                                            <!-- Content -->
                                            <div class="flex-1 bg-gray-50 rounded-lg p-4">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <h4 class="font-bold text-gray-900">{{ $career->jabatan }}</h4>
                                                        <p class="text-sm text-indigo-600">{{ $career->unit_kerja ?? 'Unit kerja tidak disebutkan' }}</p>
                                                    </div>
                                                    @if($career->isActive())
                                                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">Aktif</span>
                                                    @endif
                                                </div>
                                                
                                                <div class="mt-3 flex flex-wrap gap-4 text-sm text-gray-600">
                                                    <div>
                                                        <span class="text-gray-400">Periode:</span>
                                                        {{ $career->tanggal_mulai->format('M Y') }} - 
                                                        {{ $career->tanggal_selesai ? $career->tanggal_selesai->format('M Y') : 'Sekarang' }}
                                                    </div>
                                                    @if($career->golongan)
                                                        <div>
                                                            <span class="text-gray-400">Golongan:</span> {{ $career->golongan }}
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                                @if($career->keterangan)
                                                    <p class="mt-2 text-sm text-gray-600">{{ $career->keterangan }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p>Belum ada riwayat jenjang karir yang tercatat.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
