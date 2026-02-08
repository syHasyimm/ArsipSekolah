<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen - Arsip App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-lg w-full">
        @if($isValid)
        <!-- Valid Document -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Success Header -->
            <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-8 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-full mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">Dokumen ASLI</h1>
                <p class="text-green-100">Dokumen ini terverifikasi keasliannya</p>
            </div>

            <!-- Document Details -->
            <div class="p-6">
                <div class="bg-gray-50 rounded-xl p-4 mb-4">
                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Dokumen</label>
                    <h2 class="text-xl font-bold text-gray-900 mt-1">{{ $document->title }}</h2>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="bg-gray-50 rounded-xl p-4">
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</label>
                        <p class="text-gray-900 font-semibold mt-1">{{ $document->category->name ?? '-' }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Upload</label>
                        <p class="text-gray-900 font-semibold mt-1">{{ $document->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>

                @if($document->description)
                <div class="bg-gray-50 rounded-xl p-4 mb-4">
                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</label>
                    <p class="text-gray-700 mt-1">{{ $document->description }}</p>
                </div>
                @endif

                <div class="bg-gray-50 rounded-xl p-4">
                    <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">ID Verifikasi</label>
                    <p class="text-sm font-mono text-gray-600 mt-1 break-all">{{ $document->unique_hash }}</p>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                <p class="text-xs text-gray-500 text-center">
                    Diverifikasi pada {{ now()->format('d F Y, H:i') }} WIB
                </p>
            </div>
        </div>
        @else
        <!-- Invalid Document -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Error Header -->
            <div class="bg-gradient-to-r from-red-500 to-rose-600 px-6 py-8 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white/20 rounded-full mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">Dokumen TIDAK DITEMUKAN</h1>
                <p class="text-red-100">Dokumen tidak valid atau mungkin palsu</p>
            </div>

            <!-- Warning Content -->
            <div class="p-6">
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h3 class="font-semibold text-red-800">Peringatan</h3>
                            <p class="text-red-700 text-sm mt-1">
                                Dokumen dengan kode verifikasi ini tidak ditemukan dalam sistem kami. 
                                Harap berhati-hati karena dokumen ini mungkin tidak sah atau telah dipalsukan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <p class="text-gray-600 text-sm">
                        Jika Anda yakin ini adalah kesalahan, silakan hubungi administrator.
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                <p class="text-xs text-gray-500 text-center">
                    Pemeriksaan dilakukan pada {{ now()->format('d F Y, H:i') }} WIB
                </p>
            </div>
        </div>
        @endif

        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
