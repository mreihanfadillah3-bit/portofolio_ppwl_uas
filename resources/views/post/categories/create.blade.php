@extends('layouts.portfolio')

@section('title', 'Tambah Kategori')

@section('content')

<div class="max-w-xl mx-auto bg-white border border-slate-200 rounded-xl p-6 shadow-sm">

    <div class="flex items-center justify-between mb-6">

        <h1 class="text-2xl font-bold text-slate-800">

            Tambah Kategori

        </h1>

        <a href="{{ route('post.categories.index') }}"
           class="text-sm text-blue-600 hover:underline">

            &larr; Kembali

        </a>

    </div>

    <form method="POST"
          action="{{ route('post.categories.store') }}">

        @csrf

        @include('post.categories._form', ['category' => null])

        <div class="pt-5">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm"
            >

                Simpan Kategori

            </button>

        </div>

    </form>

</div>

@endsection