<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Foto Profil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Upload foto profil Anda. Foto akan ditampilkan di navbar dan halaman profil.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.photo.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="flex items-center gap-6">
            <!-- Current Photo Preview -->
            <div class="shrink-0">
                <img class="h-20 w-20 object-cover rounded-full border-4 border-indigo-200 dark:border-indigo-800 shadow-lg" 
                     src="{{ $user->getProfilePhotoUrl() }}" 
                     alt="{{ $user->name }}">
            </div>

            <!-- Upload Input -->
            <div class="flex-1">
                <label class="block">
                    <span class="sr-only">Pilih foto profil</span>
                    <input type="file" 
                           name="profile_photo" 
                           accept="image/*"
                           class="block w-full text-sm text-gray-500 dark:text-gray-400
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-indigo-50 file:text-indigo-700
                                  hover:file:bg-indigo-100
                                  dark:file:bg-indigo-900 dark:file:text-indigo-300
                                  dark:hover:file:bg-indigo-800
                                  cursor-pointer">
                </label>
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">PNG, JPG, atau GIF. Maksimal 2MB.</p>
                <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Simpan Foto') }}</x-primary-button>

            @if (session('status') === 'profile-photo-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Foto berhasil diperbarui.') }}</p>
            @endif
        </div>

        @if($user->profile_photo)
        <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
            <button type="button" 
                    onclick="document.getElementById('delete-photo-form').submit()"
                    class="text-sm text-red-600 hover:text-red-500 dark:text-red-400">
                {{ __('Hapus Foto Profil') }}
            </button>
        </div>
        @endif
    </form>

    @if($user->profile_photo)
    <form id="delete-photo-form" method="post" action="{{ route('profile.photo.destroy') }}" class="hidden">
        @csrf
        @method('delete')
    </form>
    @endif
</section>
