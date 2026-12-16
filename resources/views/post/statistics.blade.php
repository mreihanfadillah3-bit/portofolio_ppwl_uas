@extends('layouts.portfolio')

@section('title', 'Statistik Portofolio')

@section('content')

{{-- Judul halaman --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">

    <h1 class="text-2xl font-bold text-slate-800">

        Statistik Portofolio

    </h1>

    <a href="{{ route('post.dashboard') }}"
       class="text-sm text-blue-600 hover:underline">

        &larr; Kembali ke Dashboard

    </a>

</div>

{{-- Card Statistik --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">

    <x-stat-card
        label="Proyek Published"
        :value="$totalPublished"
        color="text-emerald-600"
    />

    <x-stat-card
        label="Proyek Draft"
        :value="$totalDraft"
        color="text-amber-600"
    />

    <x-stat-card
        label="Total Pesan"
        :value="$totalContacts"
        color="text-blue-600"
    />

    <x-stat-card
        label="Pesan Belum Dibaca"
        :value="$unreadContacts"
        color="text-rose-600"
    />

    <x-stat-card
        label="Pesan Sudah Dibaca"
        :value="$readContacts"
        color="text-slate-700"
    />

</div>

{{-- Menentukan nilai maksimum untuk visualisasi --}}
@php
    $maxCategoryCount = max(
        1,
        (int) $categories->max('projects_count')
    );

    $maxTagCount = max(
        1,
        (int) $tags->max('projects_count')
    );
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Statistik per kategori --}}
    <section class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">

        <h2 class="font-bold text-slate-800 mb-5">

            Jumlah Proyek per Kategori

        </h2>

        <div class="space-y-5">

            @forelse ($categories as $category)

                <div>

                    <div class="flex items-center justify-between gap-3 mb-2">

                        <span class="text-sm text-slate-700 font-medium">

                            {{ $category->name }}

                        </span>

                        <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-1 rounded-full">

                            {{ $category->projects_count }} item

                        </span>

                    </div>

                    <div class="w-full bg-slate-100 rounded-full h-2.5">

                        <div
                            class="bg-blue-600 h-2.5 rounded-full"
                            style="width: {{ ($category->projects_count / $maxCategoryCount) * 100 }}%"
                        ></div>

                    </div>

                </div>

            @empty

                <p class="text-sm text-slate-500">

                    Belum ada data kategori.

                </p>

            @endforelse

        </div>

    </section>

    {{-- Statistik per tag --}}
    <section class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">

        <h2 class="font-bold text-slate-800 mb-5">

            Jumlah Proyek per Tag

        </h2>

        <div class="space-y-5">

            @forelse ($tags as $tag)

                <div>

                    <div class="flex items-center justify-between gap-3 mb-2">

                        <span class="text-sm text-slate-700 font-medium">

                            #{{ $tag->name }}

                        </span>

                        <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">

                            {{ $tag->projects_count }} item

                        </span>

                    </div>

                    <div class="w-full bg-slate-100 rounded-full h-2.5">

                        <div
                            class="bg-emerald-500 h-2.5 rounded-full"
                            style="width: {{ ($tag->projects_count / $maxTagCount) * 100 }}%"
                        ></div>

                    </div>

                </div>

            @empty

                <p class="text-sm text-slate-500">

                    Belum ada data tag.

                </p>

            @endforelse

        </div>

    </section>

</div>

@endsection