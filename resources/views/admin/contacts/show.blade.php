@extends('layouts.portfolio')

@section('title', 'Detail Pesan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Detail Pesan
        </h1>
        <p class="text-slate-500 mt-1">
            Informasi lengkap pesan dari pengunjung.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-5">

        <div>
            <p class="text-sm text-slate-500">Nama Pengirim</p>
            <p class="font-semibold text-slate-800">{{ $contact->name }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Email</p>
            <p class="font-semibold text-slate-800">{{ $contact->email }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Subjek</p>
            <p class="font-semibold text-slate-800">
                {{ $contact->subject ?? '-' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Tanggal Pesan</p>
            <p class="font-semibold text-slate-800">
                {{ $contact->created_at->format('d F Y, H:i') }}
            </p>
        </div>

        <div>
            <p class="text-sm text-slate-500 mb-2">Isi Pesan</p>
            <div class="bg-slate-50 rounded-lg p-4 text-slate-700 whitespace-pre-line">
                {{ $contact->message }}
            </div>
        </div>

        <div>
            <p class="text-sm text-slate-500 mb-2">Status</p>

            @if ($contact->is_read)
                <span class="text-green-600 font-medium">
                    Sudah dibaca
                </span>
            @else
                <span class="text-orange-600 font-medium">
                    Belum dibaca
                </span>
            @endif
        </div>

        <div class="flex flex-wrap gap-3 pt-4 border-t">

            @if (!$contact->is_read)
                <form action="{{ route('admin.contacts.read', $contact) }}" method="POST">
                    @csrf
<button type="submit"
    style="background-color: #16a34a; color: white; padding: 10px 16px; border-radius: 8px; font-weight: 600; cursor: pointer;">
    Tandai Sudah Dibaca
</button>                    @method('PATCH')

                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                        Tandai Sudah Dibaca
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.contacts.index') }}"
               class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-4 py-2 rounded-lg">
                Kembali
            </a>

        </div>

    </div>
</div>
@endsection
