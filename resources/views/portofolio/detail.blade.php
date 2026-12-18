     @extends('layouts.portfolio')

     @section('title', $project->title . ' — Portofolio')

     @section('content')
     <div class="mb-4 text-sm text-slate-500">
         <a href="{{ route('items.index') }}" class="text-blue-600 hover:underline">&larr; Kembali ke Katalog</a>
     </div>

     <article class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
         @if ($project->thumbnail)
             <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                  class="w-full max-h-96 object-cover">
         @endif

         <div class="p-6 md:p-8">
             <div class="flex flex-wrap items-center gap-3 mb-3">
                 <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-3 py-1 rounded-full">
                     {{ $project->category?->name ?? 'Tanpa Kategori' }}
                 </span>
                 <span class="text-xs text-slate-500">
                     Tanggal Proyek: <strong>{{ $project->project_date?->format('d M Y') ?? '-' }}</strong>
                 </span>
             </div>

             <h1 class="text-3xl font-bold text-slate-800 mb-3">{{ $project->title }}</h1>

             @if ($project->short_description)
                 <p class="text-slate-600 text-lg mb-4">{{ $project->short_description }}</p>
             @endif

             <div class="flex flex-wrap gap-2 mb-6">
                 @foreach ($project->tags as $tag)
                     <span class="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md">
                         #{{ $tag->name }}
                     </span>
                 @endforeach
             </div>

             <div class="prose max-w-none text-slate-700 whitespace-pre-line mb-6">
                 {{ $project->description }}
             </div>

             <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 border border-slate-200 rounded-xl p-4 mb-8 text-sm">
                 <div>
                     <span class="text-slate-500 block text-xs">URL Proyek (Field Khusus Domain)</span>
                     @if ($project->project_url)
                         <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer"
                            class="text-blue-600 hover:underline break-all">{{ $project->project_url }}</a>
                     @else
                         <span class="text-slate-400">-</span>
                     @endif
                 </div>
                 <div>
                     <span class="text-slate-500 block text-xs">Repository</span>
                     @if ($project->repository_url)
                         <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer"
                            class="text-blue-600 hover:underline break-all">{{ $project->repository_url }}</a>
                     @else
                         <span class="text-slate-400">-</span>
                     @endif
                 </div>
             </div>

             @if ($project->images->isNotEmpty())
                 <section>
                     <h2 class="text-xl font-bold text-slate-800 mb-4">Galeri Proyek</h2>
                     <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                         @foreach ($project->images as $img)
                             <figure class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                                 <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?? $project->title }}"
                                      class="w-full h-48 object-cover">
                                 @if ($img->caption)
                                     <figcaption class="p-2.5 text-xs text-slate-600">{{ $img->caption }}</figcaption>
                                 @endif
                             </figure>
                         @endforeach
                     </div>
                 </section>
             @endif
         </div>
     </article>
     @endsection