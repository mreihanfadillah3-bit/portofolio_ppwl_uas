<div>

    <label class="block text-sm font-medium text-slate-700 mb-2">

        Nama Kategori *

    </label>

    <input
        type="text"
        name="name"
        value="{{ old('name', $category?->name) }}"
        placeholder="Contoh: Web Application"
        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
    >

    @error('name')

        <p class="text-red-600 text-xs mt-2">

            {{ $message }}

        </p>

    @enderror

    <p class="text-xs text-slate-500 mt-2">

        Slug kategori akan dibuat secara otomatis berdasarkan nama kategori.

    </p>

</div>