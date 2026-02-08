<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Data Guru Saya') }}
            </h2>
            <a href="{{ route('teacher.profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Profil
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Profile Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 h-32"></div>
                        <div class="relative px-6 pb-6">
                            <div class="-mt-16 mb-4">
                                <img src="{{ $user->getProfilePhotoUrl() }}" alt="{{ $user->name }}" class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover mx-auto">
                            </div>
                            <div class="text-center">
                                <h3 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h3>
                                <p class="text-indigo-600 font-medium">{{ $user->jabatan ?? 'Guru' }}</p>
                                @if($user->golongan)
                                    <span class="inline-block mt-2 px-3 py-1 bg-indigo-100 text-indigo-700 text-sm rounded-full">
                                        Gol. {{ $user->golongan }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Details -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Personal Info -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Informasi Pribadi
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Nama Lengkap</p>
                                <p class="font-medium text-gray-900">{{ $user->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="font-medium text-gray-900">{{ $user->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Tempat, Tanggal Lahir</p>
                                <p class="font-medium text-gray-900">{{ $user->tempat_tanggal_lahir }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Jabatan</p>
                                <p class="font-medium text-gray-900">{{ $user->jabatan ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Golongan</p>
                                <p class="font-medium text-gray-900">{{ $user->golongan ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Bergabung Sejak</p>
                                <p class="font-medium text-gray-900">{{ $user->created_at->format('d F Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Career History -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-semibold text-gray-900 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                                Jenjang Karir
                            </h4>
                            <a href="{{ route('teacher.career.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                Lihat Semua →
                            </a>
                        </div>

                        @if($user->careerHistories->count() > 0)
                            <div class="space-y-4">
                                @foreach($user->careerHistories->take(3) as $career)
                                    <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-lg">
                                        <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h5 class="font-semibold text-gray-900">{{ $career->jabatan }}</h5>
                                            <p class="text-sm text-gray-600">{{ $career->unit_kerja ?? 'Unit kerja tidak disebutkan' }}</p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $career->tanggal_mulai->format('M Y') }} - 
                                                {{ $career->tanggal_selesai ? $career->tanggal_selesai->format('M Y') : 'Sekarang' }}
                                                @if($career->golongan)
                                                    • Gol. {{ $career->golongan }}
                                                @endif
                                            </p>
                                        </div>
                                        @if($career->isActive())
                                            <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">Aktif</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p>Belum ada riwayat jabatan</p>
                                <a href="{{ route('teacher.career.create') }}" class="mt-2 inline-block text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                    + Tambah Riwayat Jabatan
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
