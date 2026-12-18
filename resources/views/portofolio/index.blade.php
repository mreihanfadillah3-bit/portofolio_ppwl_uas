    @extends('layouts.portfolio')

     @section('title', 'Daftar Karya — Portofolio Kelompok')

     @section('content')
     <h1 class="text-2xl font-bold text-slate-800 mb-6">Katalog Portofolio</h1>

     <form method="GET" action="{{ route('items.index') }}"
           class="bg-white border border-slate-200 rounded-xl p-5 mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">
         <div>
             <label class="block text-xs font-medium text-slate-600 mb-1">Cari Kata Kunci</label>
             <input type="text" name="search" value="{{ request('search') }}" placeholder="Judul atau deskripsi..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
         </div>

         <div>
             <label class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
             <select name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                 <option value="">Semua Kategori</option>
                 @foreach ($categories as $category)
                     <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                         {{ $category->name }}
                     </option>
                 @endforeach
             </select>
         </div>

         <div>
             <label class="block text-xs font-medium text-slate-600 mb-1">Tag</label>
             <select name="tag" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                 <option value="">Semua Tag</option>
                 @foreach ($tags as $tag)
                     <option value="{{ $tag->slug }}" @selected(request('tag') === $tag->slug)>
                         {{ $tag->name }}
                     </option>
                 @endforeach
             </select>
         </div>

         <div>
             <label class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal Proyek</label>
             <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
         </div>

         <div>
             <label class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal Proyek</label>
             <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
         </div>

         <div>
             <label class="block text-xs font-medium text-slate-600 mb-1">Urutkan</label>
             <select name="sort" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                 <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                 <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                 <option value="title" @selected(request('sort') === 'title')>Judul (A-Z)</option>
                 <option value="tanggal" @selected(request('sort') === 'tanggal')>Tanggal Proyek Terbaru</option>
             </select>
         </div>

         <div class="md:col-span-3 flex flex-wrap gap-3">
             <button type="submit"
                     class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm">
                 Terapkan Filter
             </button>
             <a href="{{ route('items.index') }}"
                class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-lg text-sm">
                 Reset
             </a>
         </div>
     </form>

     <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
         @forelse ($projects as $project)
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
                     <div class="flex items-center justify-between gap-2 mb-2">
                         <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full">
                             {{ $project->category?->name ?? 'Tanpa Kategori' }}
                         </span>
                         <span class="text-xs text-slate-500">
                             {{ $project->project_date?->format('d M Y') ?? '-' }}
                         </span>
                     </div>

                     <h2 class="font-bold text-lg text-slate-800 mb-2">
                         <a href="{{ route('items.show', $project->slug) }}" class="hover:text-blue-600">
                             {{ $project->title }}
                         </a>
                     </h2>

                     <p class="text-sm text-slate-600 mb-4 flex-1">{{ $project->short_description }}</p>

                     <div class="flex flex-wrap gap-1.5 mb-4">
                         @foreach ($project->tags as $tag)
                             <span class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded">
                                 #{{ $tag->name }}
                             </span>
                         @endforeach
                     </div>

                     <div class="flex items-center justify-between text-xs pt-3 border-t border-slate-100">
                         <a href="{{ route('items.show', $project->slug) }}" class="font-semibold text-blue-600 hover:underline">
                             Lihat Detail &rarr;
                         </a>
                         @if ($project->project_url)
                             <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer"
                                class="text-slate-500 hover:text-slate-800">
                                 Demo URL
                             </a>
                         @endif
                     </div>
                 </div>
             </article>
         @empty
             <div class="col-span-3 bg-white border border-slate-200 rounded-xl p-8 text-center text-slate-500">
                 Tidak ada karya yang cocok dengan pencarian/filter.
             </div>
         @endforelse
     </div>

     <div>
         {{ $projects->links() }}
     </div>
     @endsection