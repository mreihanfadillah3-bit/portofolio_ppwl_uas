@extends('layouts.portfolio')

@section('title', 'Dashboard Admin')

@section('content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">

    <h1 class="text-2xl font-bold text-slate-800">
        Dashboard Admin
    </h1>

    <div class="flex flex-wrap gap-2">

        @if (Route::has('post.items.create'))
            <a href="{{ route('post.items.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">

                + Tambah Item

            </a>
        @endif

        @if (Route::has('post.categories.index'))
            <a href="{{ route('post.categories.index') }}"
                class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2 rounded-lg">

                Kelola Kategori

            </a>
        @endif

        @if (Route::has('post.statistics'))
            <a href="{{ route('post.statistics') }}"
                class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2 rounded-lg">

                Lihat Statistik

            </a>
        @endif

    </div>

</div>

{{-- 5 Card Wajib Dashboard Admin --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">

    <x-stat-card
        label="Total Item"
        :value="$totalItems"
        color="text-blue-600"
    />

    <x-stat-card
        label="Total Kategori"
        :value="$totalCategories"
        color="text-indigo-600"
    />

    <x-stat-card
        label="Total Tag"
        :value="$totalTags"
        color="text-emerald-600"
    />

    <x-stat-card
        label="Item Terbaru"
        :value="$latestItems->count()"
        color="text-amber-600"
    />

    <x-stat-card
        label="Pesan Belum Dibaca"
        :value="$unreadMessages"
        color="text-rose-600"
    />

</div>

{{-- Tabel 5 Item Terbaru --}}
<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">

        <h2 class="font-bold text-slate-800">
            5 Item Terbaru
        </h2>

        @if (Route::has('post.items.index'))
            <a href="{{ route('post.items.index') }}"
                class="text-sm text-blue-600 hover:underline">

                Lihat semua &rarr;

            </a>
        @endif

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-slate-50 text-slate-600">

                <tr>
                    <th class="px-5 py-3">Judul</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Tanggal</th>
                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse ($latestItems as $item)

                    <tr>

                        <td class="px-5 py-3 font-medium text-slate-800">
                            {{ $item->title }}
                        </td>

                        <td class="px-5 py-3 text-slate-600">
                            {{ $item->category?->name ?? '-' }}
                        </td>

                        <td class="px-5 py-3">

                            <span class="px-2 py-0.5 rounded text-xs font-semibold
                                {{ $item->status === 'published'
                                    ? 'bg-emerald-100 text-emerald-700'
                                    : 'bg-amber-100 text-amber-700' }}">

                                {{ $item->status }}

                            </span>

                        </td>

                        <td class="px-5 py-3 text-slate-500">

                            {{ $item->project_date?->format('d M Y') ?? '-' }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="px-5 py-6 text-center text-slate-500">

                            Belum ada item.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection