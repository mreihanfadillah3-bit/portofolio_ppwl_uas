   <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
       <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
           <a href="{{ url('/') }}" class="text-lg font-bold text-blue-700">
               Portofolio Kelompok
           </a>

           <nav class="flex flex-wrap items-center gap-4 text-sm font-medium text-slate-600">
               <a href="{{ url('/') }}" class="hover:text-blue-600">Beranda</a>

               @if (Route::has('items.index'))
                   <a href="{{ route('items.index') }}" class="hover:text-blue-600">Katalog Karya</a>
               @endif

               @if (Route::has('contact'))
                   <a href="{{ route('contact') }}" class="hover:text-blue-600">Kontak</a>
               @endif

               @auth
                   @if (auth()->user()->role === 'admin')
                       @if (Route::has('post.dashboard'))
                           <a href="{{ route('post.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a>
                       @endif
                       @if (Route::has('post.items.index'))
                           <a href="{{ route('post.items.index') }}" class="hover:text-blue-600">Kelola Item</a>
                       @endif
                       @if (Route::has('post.categories.index'))
                           <a href="{{ route('post.categories.index') }}" class="hover:text-blue-600">Kategori</a>
                       @endif
                       @if (Route::has('post.contacts.index'))
                           <a href="{{ route('post.contacts.index') }}" class="hover:text-blue-600">Pesan</a>
                       @endif
                       @if (Route::has('post.statistics'))
                           <a href="{{ route('post.statistics') }}" class="hover:text-blue-600">Statistik</a>
                       @endif
                   @endif

                   <form method="POST" action="{{ route('logout') }}" class="inline">
                       @csrf
                       <button type="submit" class="text-red-600 hover:underline">Logout</button>
                   </form>
               @else
                   <a href="{{ route('login') }}" class="bg-blue-600 text-white px-3 py-1.5 rounded-lg hover:bg-blue-700">
                       Login
                   </a>
               @endauth
           </nav>
       </div>
   </header>