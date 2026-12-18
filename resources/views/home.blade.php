@extends('layouts.portfolio')

@section('title', 'Beranda — Portofolio Kelompok')

@section('content')
<section class="bg-gradient-to-r from-blue-700 to-indigo-700 text-white rounded-2xl p-8 mb-10">
    <h1 class="text-3xl font-bold mb-3">Katalog Portofolio Karya Tim</h1>
    <p class="text-blue-100 max-w-2xl mb-6">
        Kumpulan proyek web, aplikasi mobile, REST API, dan desain antarmuka yang dibangun oleh Reihan, Farrel, dan Esqi.
    </p>
    <a href="{{ route('items.index') }}"
    class="inline-block bg-white text-blue-700 font-semibold px-5 py-2.5 rounded-lg text-sm hover:bg-blue-50 transition">
        Jelajahi Semua Karya
    </a>
</section>

<section class="mb-12">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold text-slate-800">Karya Unggulan</h2>
        <a href="{{ route('items.index') }}" class="text-sm text-blue-600 hover:underline">Lihat semua &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse ($featured as $project)
            <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm flex flex-col">
                @if ($project->thumbnail)
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                        class="w-full h-44 object-cover">
                @else
                    <div class="w-full h-44 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
                        Tanpa Thumbnail
                    </div>
                @endif

                <div class="p-5 flex-1 flex flex-col">
                    <span class="inline-block self-start text-xs font-semibold bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full mb-2">
                        {{ $project->category?->name ?? 'Tanpa Kategori' }}
                    </span>
                    <h3 class="font-bold text-slate-800 text-lg mb-2">
                        <a href="{{ route('items.show', $project->slug) }}" class="hover:text-blue-600">
                            {{ $project->title }}
                        </a>
                    </h3>
                    <p class="text-sm text-slate-600 flex-1 mb-4">{{ $project->short_description }}</p>
                    <div class="text-xs text-slate-500">
                        Tanggal: {{ $project->project_date?->format('d M Y') ?? '-' }}
                    </div>
                </div>
            </article>
        @empty
            <p class="text-slate-500 col-span-3">Belum ada karya unggulan.</p>
        @endforelse
    </div>
</section>

<section>
    <h2 class="text-xl font-bold text-slate-800 mb-4">Kategori Proyek</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach ($categories as $category)
            <a href="{{ route('items.index', ['category' => $category->slug]) }}"
            class="bg-white border border-slate-200 rounded-xl p-4 hover:border-blue-400 transition">
                <div class="font-semibold text-slate-800">{{ $category->name }}</div>
                <div class="text-xs text-slate-500 mt-1">{{ $category->projects_count }} proyek</div>
            </a>
        @endforeach
    </div>
</section>
@endsection