@php
    $isEdit = isset($project) && $project !== null;

    $selectedTags = session()->hasOldInput()
        ? (array) old('tags', [])
        : ($isEdit ? $project->tags->pluck('id')->all() : []);
@endphp

<div class="space-y-5">

    {{-- Judul --}}
    <div>

        <label class="block text-sm font-medium text-slate-700 mb-1">
            Judul Proyek *
        </label>

        <input
            type="text"
            name="title"
            value="{{ old('title', $project?->title) }}"
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
        >

        @error('title')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror

    </div>

    {{-- Kategori dan Status --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>

            <label class="block text-sm font-medium text-slate-700 mb-1">
                Kategori *
            </label>

            <select
                name="category_id"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            >

                <option value="">-- Pilih Kategori --</option>

                @foreach ($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id', $project?->category_id) == $category->id)
                    >

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

            @error('category_id')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror

        </div>

        <div>

            <label class="block text-sm font-medium text-slate-700 mb-1">
                Status *
            </label>

            <select
                name="status"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            >

                <option
                    value="published"
                    @selected(old('status', $project?->status ?? 'published') === 'published')
                >

                    Published

                </option>

                <option
                    value="draft"
                    @selected(old('status', $project?->status) === 'draft')
                >

                    Draft

                </option>

            </select>

            @error('status')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror

        </div>

    </div>

    {{-- Ringkasan --}}
    <div>

        <label class="block text-sm font-medium text-slate-700 mb-1">
            Ringkasan Singkat
        </label>

        <input
            type="text"
            name="short_description"
            value="{{ old('short_description', $project?->short_description) }}"
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
        >

        @error('short_description')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror

    </div>

    {{-- Deskripsi --}}
    <div>

        <label class="block text-sm font-medium text-slate-700 mb-1">
            Deskripsi Lengkap *
        </label>

        <textarea
            name="description"
            rows="5"
            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
        >{{ old('description', $project?->description) }}</textarea>

        @error('description')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror

    </div>

    {{-- Field Khusus Domain --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div>

            <label class="block text-sm font-medium text-slate-700 mb-1">
                Tanggal Proyek
            </label>

            <input
                type="date"
                name="project_date"
                value="{{ old('project_date', $project?->project_date?->format('Y-m-d')) }}"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            >

            @error('project_date')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror

        </div>

        <div>

            <label class="block text-sm font-medium text-slate-700 mb-1">
                URL Demo Proyek
            </label>

            <input
                type="url"
                name="project_url"
                value="{{ old('project_url', $project?->project_url) }}"
                placeholder="https://example.com"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            >

            @error('project_url')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror

        </div>

        <div>

            <label class="block text-sm font-medium text-slate-700 mb-1">
                URL Repository
            </label>

            <input
                type="url"
                name="repository_url"
                value="{{ old('repository_url', $project?->repository_url) }}"
                placeholder="https://github.com/..."
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            >

            @error('repository_url')
                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
            @enderror

        </div>

    </div>

    {{-- Tag --}}
    <div>

        <label class="block text-sm font-medium text-slate-700 mb-2">
            Tag Proyek
        </label>

        <div class="flex flex-wrap gap-3">

            @foreach ($tags as $tag)

                <label class="inline-flex items-center gap-2 text-sm">

                    <input
                        type="checkbox"
                        name="tags[]"
                        value="{{ $tag->id }}"
                        @checked(in_array($tag->id, $selectedTags))
                    >

                    {{ $tag->name }}

                </label>

            @endforeach

        </div>

        @error('tags')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror

        @error('tags.*')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror

    </div>

    {{-- Thumbnail --}}
    <div>

        <label class="block text-sm font-medium text-slate-700 mb-2">
            Thumbnail (JPG, JPEG, PNG, WEBP — maksimal 2 MB)
        </label>

        @if ($isEdit && $project->thumbnail)

            <img
                src="{{ asset('storage/' . $project->thumbnail) }}"
                alt="{{ $project->title }}"
                class="w-40 h-28 object-cover rounded-lg border mb-3"
            >

            <label class="flex items-center gap-2 text-sm text-red-600 mb-3">

                <input
                    type="checkbox"
                    name="remove_thumbnail"
                    value="1"
                    @checked(old('remove_thumbnail'))
                >

                Hapus thumbnail saat ini

            </label>

            <p class="text-xs text-slate-500 mb-2">
                Pilih gambar baru untuk mengganti thumbnail lama.
            </p>

        @endif

        <input
            type="file"
            name="thumbnail"
            accept=".jpg,.jpeg,.png,.webp"
            class="w-full text-sm text-slate-600"
        >

        @error('thumbnail')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror

        @error('remove_thumbnail')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror

    </div>

    {{-- Featured --}}
    <input type="hidden" name="is_featured" value="0">

    <label class="inline-flex items-center gap-2 text-sm text-slate-700">

        <input
            type="checkbox"
            name="is_featured"
            value="1"
            @checked(old('is_featured', $project?->is_featured ?? false))
        >

        Tampilkan di Karya Unggulan (Beranda)

    </label>

    @error('is_featured')
        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
    @enderror

</div>