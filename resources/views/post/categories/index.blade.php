@extends('layouts.portfolio')

@section('title', 'Kelola Kategori')

@section('content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">

    <h1 class="text-2xl font-bold text-slate-800">
        Kelola Kategori
    </h1>

    <a href="{{ route('post.categories.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">

        + Tambah Kategori

    </a>

</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden mb-6">

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-slate-50 text-slate-600">

                <tr>
                    <th class="px-5 py-3">Nama Kategori</th>
                    <th class="px-5 py-3">Slug</th>
                    <th class="px-5 py-3">Jumlah Item</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($categories as $category)

                    <tr>

                        <td class="px-5 py-4 font-medium text-slate-800">

                            {{ $category->name }}

                        </td>

                        <td class="px-5 py-4 text-slate-500">

                            {{ $category->slug }}

                        </td>

                        <td class="px-5 py-4">

                            <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full">

                                {{ $category->projects_count }} item

                            </span>

                        </td>

                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">

                            <a href="{{ route('post.categories.edit', $category) }}"
                               class="text-blue-600 hover:underline font-medium">

                                Edit

                            </a>

                            <form
                                method="POST"
                                action="{{ route('post.categories.destroy', $category) }}"
                                class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus kategori ini? Item terkait akan kehilangan kategorinya.')"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="text-red-600 hover:underline font-medium"
                                >

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="px-5 py-6 text-center text-slate-500">

                            Belum ada kategori.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{ $categories->links() }}

@endsection