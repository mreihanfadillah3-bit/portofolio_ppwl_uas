@extends('layouts.portfolio')

@section('title', 'Edit Item Portofolio')

@section('content')

<div class="max-w-3xl mx-auto space-y-8">

    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">

        <div class="flex items-center justify-between mb-6">

            <h1 class="text-2xl font-bold text-slate-800">

                Edit Item: {{ $project->title }}

            </h1>

            <a href="{{ route('post.items.index') }}"
               class="text-sm text-blue-600 hover:underline">

                &larr; Kembali

            </a>

        </div>

        <form
            method="POST"
            action="{{ route('post.items.update', $project) }}"
            enctype="multipart/form-data"
        >

            @csrf

            @method('PUT')

            @include('post.items._form', ['project' => $project])

            <div class="pt-6">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm"
                >

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

    {{-- Form galeri akan ditambahkan di sini pada tahap berikutnya --}}

</div>

@endsection