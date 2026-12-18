@extends('layouts.portfolio')

@section('title', 'Pesan Masuk')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Pesan Masuk
        </h1>
        <p class="text-slate-500 mt-1">
            Kelola pesan yang dikirim melalui formulir kontak.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Subjek</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    @forelse ($contacts as $contact)
                        <tr>
                            <td class="px-5 py-4 font-medium">
                                {{ $contact->name }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $contact->email }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $contact->subject ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                @if ($contact->is_read)
                                    <span class="text-green-600 font-medium">Sudah dibaca</span>
                                @else
                                    <span class="text-orange-600 font-medium">Belum dibaca</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                {{ $contact->created_at->format('d/m/Y H:i') }}
                            </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.contacts.show', $contact) }}"
                            class="text-blue-600 hover:underline font-medium">
                                Detail
                            </a>

                            <form action="{{ route('admin.contacts.destroy', $contact) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="background-color: #dc2626; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 600;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-500">
                                Belum ada pesan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4">
            {{ $contacts->links() }}
        </div>
    </div>
</div>
@endsection
