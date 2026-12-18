@extends('layouts.portfolio')

@section('title', 'Hubungi Kami')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-slate-800">
            Hubungi Kami
        </h1>
        <p class="mt-2 text-slate-600">
            Punya pertanyaan atau ingin bekerja sama? Kirim pesan kepada kami.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="name" class="block font-medium mb-2">Nama</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name') }}"
                    class="w-full rounded-lg border-slate-300"
                    required maxlength="100">
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="block font-medium mb-2">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    class="w-full rounded-lg border-slate-300"
                    required maxlength="100">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="subject" class="block font-medium mb-2">Subjek</label>
                <input type="text" id="subject" name="subject"
                    value="{{ old('subject') }}"
                    class="w-full rounded-lg border-slate-300"
                    maxlength="200">
                @error('subject')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="message" class="block font-medium mb-2">Pesan</label>
                <textarea id="message" name="message" rows="5"
                    class="w-full rounded-lg border-slate-300"
                    required>{{ old('message') }}</textarea>
                @error('message')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                Kirim Pesan
            </button>
        </form>
    </div>
</div>
@endsection
