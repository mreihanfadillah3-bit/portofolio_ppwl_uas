<div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">

    <div class="flex items-center justify-between mb-5">

        <h2 class="text-xl font-bold text-slate-800">
            Galeri Gambar Proyek
        </h2>

        <span class="text-sm text-slate-500">
            {{ $project->images->count() }} gambar
        </span>

    </div>

    {{-- Daftar gambar galeri --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mb-6">

        @forelse ($project->images as $image)

            <div class="border border-slate-200 rounded-lg overflow-hidden">

                <img
                    src="{{ asset('storage/' . $image->image) }}"
                    alt="{{ $image->caption ?? $project->title }}"
                    class="w-full h-40 object-cover"
                >

                <div class="p-3 space-y-2">

                    <p class="text-sm text-slate-700">

                        {{ $image->caption ?? 'Tanpa caption' }}

                    </p>

                    <form
                        method="POST"
                        action="{{ route('post.items.images.destroy', [$project, $image]) }}"
                        onsubmit="return confirm('Yakin ingin menghapus gambar galeri ini?')"
                    >

                        @csrf

                        @method('DELETE')

                        <button
                            type="submit"
                            class="text-sm font-medium text-red-600 hover:underline"
                        >

                            Hapus Gambar

                        </button>

                    </form>

                </div>

            </div>

        @empty

            <div class="col-span-full rounded-lg bg-slate-50 border border-slate-200 p-6 text-center">

                <p class="text-sm text-slate-500">
                    Belum ada gambar galeri untuk proyek ini.
                </p>

            </div>

        @endforelse

    </div>

    {{-- Form upload galeri --}}
    <div class="border-t border-slate-200 pt-5">

        <h3 class="font-semibold text-slate-800 mb-4">
            Tambah Gambar Galeri
        </h3>

        <form
            method="POST"
            action="{{ route('post.items.images.store', $project) }}"
            enctype="multipart/form-data"
            class="space-y-4"
        >

            @csrf

            <div>

                <label class="block text-sm font-medium text-slate-700 mb-2">

                    Pilih Gambar

                </label>

                <input
                    type="file"
                    name="images[]"
                    multiple
                    accept=".jpg,.jpeg,.png,.webp"
                    class="w-full text-sm text-slate-600"
                >

                <p class="text-xs text-slate-500 mt-2">

                    Maksimal 10 gambar per upload.
                    Format JPG, JPEG, PNG, atau WEBP.
                    Maksimal 4 MB per gambar.

                </p>

                @error('images')

                    <p class="text-red-600 text-xs mt-1">
                        {{ $message }}
                    </p>

                @enderror

                @error('images.*')

                    <p class="text-red-600 text-xs mt-1">
                        {{ $message }}
                    </p>

                @enderror

            </div>

            <div>

                <label class="block text-sm font-medium text-slate-700 mb-1">

                    Caption (Opsional)

                </label>

                <input
                    type="text"
                    name="caption"
                    value="{{ old('caption') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                    placeholder="Contoh: Tampilan halaman utama"
                >

                @error('caption')

                    <p class="text-red-600 text-xs mt-1">
                        {{ $message }}
                    </p>

                @enderror

            </div>

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg"
            >

                Upload Gambar

            </button>

        </form>

    </div>

</div>