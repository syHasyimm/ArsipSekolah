<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Riwayat Jenjang Karir') }}
            </h2>
            <a href="{{ route('teacher.career.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Tambah Riwayat
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    @if($careers->count() > 0)
                        <div class="relative">
                            <!-- Timeline line -->
                            <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-indigo-200"></div>
                            
                            <div class="space-y-8">
                                @foreach($careers as $career)
                                    <div class="relative flex items-start gap-6">
                                        <!-- Timeline dot -->
                                        <div class="flex-shrink-0 w-16 h-16 bg-gradient-to-br {{ $career->isActive() ? 'from-green-400 to-emerald-600' : 'from-indigo-400 to-purple-600' }} rounded-full flex items-center justify-center text-white shadow-lg z-10">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        
                                        <!-- Content -->
                                        <div class="flex-1 bg-gray-50 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <h3 class="text-xl font-bold text-gray-900">{{ $career->jabatan }}</h3>
                                                    <p class="text-indigo-600 font-medium">{{ $career->unit_kerja ?? 'Unit kerja tidak disebutkan' }}</p>
                                                </div>
                                                @if($career->isActive())
                                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-sm font-medium rounded-full">Aktif</span>
                                                @endif
                                            </div>
                                            
                                            <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                                <div>
                                                    <p class="text-gray-500">Periode</p>
                                                    <p class="font-medium text-gray-900">
                                                        {{ $career->tanggal_mulai->format('d M Y') }} - 
                                                        {{ $career->tanggal_selesai ? $career->tanggal_selesai->format('d M Y') : 'Sekarang' }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-500">Golongan</p>
                                                    <p class="font-medium text-gray-900">{{ $career->golongan ?? '-' }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-500">No. SK</p>
                                                    <p class="font-medium text-gray-900">{{ $career->sk_nomor ?? '-' }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-500">Tanggal SK</p>
                                                    <p class="font-medium text-gray-900">{{ $career->sk_tanggal ? $career->sk_tanggal->format('d M Y') : '-' }}</p>
                                                </div>
                                            </div>

                                            @if($career->keterangan)
                                                <div class="mt-4">
                                                    <p class="text-gray-500 text-sm">Keterangan</p>
                                                    <p class="text-gray-700">{{ $career->keterangan }}</p>
                                                </div>
                                            @endif

                                            <div class="mt-4 flex gap-2">
                                                <a href="{{ route('teacher.career.edit', $career) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition text-sm">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                    Edit
                                                </a>
                                                <button type="button" 
                                                    onclick="openDeleteCareerModal('{{ route('teacher.career.destroy', $career) }}', '{{ $career->jabatan }}')"
                                                    data-modal-target="delete-career-modal" 
                                                    data-modal-toggle="delete-career-modal"
                                                    class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition text-sm">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <h3 class="mt-4 text-lg font-semibold text-gray-900">Belum ada riwayat jabatan</h3>
                            <p class="mt-2 text-gray-500">Mulai catat perjalanan karir Anda sebagai guru.</p>
                            <a href="{{ route('teacher.career.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Tambah Riwayat Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4 text-center">
                <a href="{{ route('teacher.profile.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                    ← Kembali ke Profil
                </a>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <x-delete-modal id="delete-career-modal" title="Hapus Riwayat Karir" message="Apakah Anda yakin ingin menghapus riwayat karir ini? Tindakan ini tidak dapat dibatalkan." />

    <script>
        function openDeleteCareerModal(action, jabatan) {
            const form = document.getElementById('delete-career-modal-form');
            if (form) {
                form.action = action;
            }
        }
    </script>
</x-app-layout>
