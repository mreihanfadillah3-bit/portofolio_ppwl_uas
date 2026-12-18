@extends('layouts.portfolio')

@section('title', 'Kelola Item Portofolio')

@section('content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">

    <h1 class="text-2xl font-bold text-slate-800">
        Daftar Item Portofolio
    </h1>

    <a href="{{ route('post.items.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">

        + Tambah Item

    </a>

</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden mb-6">

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-slate-50 text-slate-600">

                <tr>
                    <th class="px-4 py-3">Thumbnail</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($projects as $project)

                    <tr>

                        <td class="px-4 py-3">

                            @if ($project->thumbnail)

                                <img
                                    src="{{ asset('storage/' . $project->thumbnail) }}"
                                    alt="{{ $project->title }}"
                                    class="w-16 h-12 object-cover rounded"
                                >

                            @else

                                <span class="text-xs text-slate-400">
                                    Tidak ada
                                </span>

                            @endif

                        </td>

                        <td class="px-4 py-3 font-medium text-slate-800">

                            {{ $project->title }}

                        </td>

                        <td class="px-4 py-3 text-slate-600">

                            {{ $project->category?->name ?? '-' }}

                        </td>

                        <td class="px-4 py-3">

                            <span class="px-2 py-0.5 rounded text-xs font-semibold
                                {{ $project->status === 'published'
                                    ? 'bg-emerald-100 text-emerald-700'
                                    : 'bg-amber-100 text-amber-700' }}">

                                {{ $project->status }}

                            </span>

                        </td>

                        <td class="px-4 py-3 text-slate-500">

                            {{ $project->project_date?->format('d M Y') ?? '-' }}

                        </td>

                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">

                            <a href="{{ route('post.items.edit', $project) }}"
                               class="text-blue-600 hover:underline font-medium">

                                Edit

                            </a>

                            <form
                                method="POST"
                                action="{{ route('post.items.destroy', $project) }}"
                                class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus item ini?')"
                            >

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 hover:underline font-medium">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="px-4 py-6 text-center text-slate-500">

                            Belum ada item portofolio.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{ $projects->links() }}

@endsection