<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Riwayat Jabatan') }}
            </h2>
            <a href="{{ route('teacher.career.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-8">
                    <form method="POST" action="{{ route('teacher.career.update', $career) }}">
                        @csrf
                        @method('PUT')

                        <!-- Jabatan -->
                        <div class="mb-6">
                            <label for="jabatan" class="block text-sm font-medium text-gray-700 mb-2">
                                Jabatan / Posisi <span class="text-red-500">*</span>
                            </label>
                            <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $career->jabatan) }}" required placeholder="Contoh: Guru Matematika, Kepala Sekolah"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('jabatan') border-red-500 @enderror">
                            @error('jabatan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Golongan -->
                            <div>
                                <label for="golongan" class="block text-sm font-medium text-gray-700 mb-2">
                                    Golongan
                                </label>
                                <input id="golongan" type="text" name="golongan" value="{{ old('golongan', $career->golongan) }}" placeholder="Contoh: III/a"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('golongan') border-red-500 @enderror">
                                @error('golongan')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Unit Kerja -->
                            <div>
                                <label for="unit_kerja" class="block text-sm font-medium text-gray-700 mb-2">
                                    Unit Kerja / Sekolah
                                </label>
                                <input id="unit_kerja" type="text" name="unit_kerja" value="{{ old('unit_kerja', $career->unit_kerja) }}" placeholder="Contoh: SDN 1 Jakarta"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('unit_kerja') border-red-500 @enderror">
                                @error('unit_kerja')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Tanggal Mulai -->
                            <div>
                                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Mulai <span class="text-red-500">*</span>
                                </label>
                                <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $career->tanggal_mulai->format('Y-m-d')) }}" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('tanggal_mulai') border-red-500 @enderror">
                                @error('tanggal_mulai')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tanggal Selesai -->
                            <div>
                                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal Selesai <span class="text-xs text-gray-500">(Kosongkan jika masih aktif)</span>
                                </label>
                                <input id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $career->tanggal_selesai?->format('Y-m-d')) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('tanggal_selesai') border-red-500 @enderror">
                                @error('tanggal_selesai')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- SK Nomor -->
                            <div>
                                <label for="sk_nomor" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor SK
                                </label>
                                <input id="sk_nomor" type="text" name="sk_nomor" value="{{ old('sk_nomor', $career->sk_nomor) }}" placeholder="Contoh: SK/001/2024"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('sk_nomor') border-red-500 @enderror">
                                @error('sk_nomor')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- SK Tanggal -->
                            <div>
                                <label for="sk_tanggal" class="block text-sm font-medium text-gray-700 mb-2">
                                    Tanggal SK
                                </label>
                                <input id="sk_tanggal" type="date" name="sk_tanggal" value="{{ old('sk_tanggal', $career->sk_tanggal?->format('Y-m-d')) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('sk_tanggal') border-red-500 @enderror">
                                @error('sk_tanggal')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-6">
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">
                                Keterangan
                            </label>
                            <textarea id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan..."
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('keterangan') border-red-500 @enderror">{{ old('keterangan', $career->keterangan) }}</textarea>
                            @error('keterangan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end gap-4 mt-8">
                            <a href="{{ route('teacher.career.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-lg hover:from-amber-600 hover:to-orange-600 transition shadow-lg">
                                Update Riwayat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
