<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>@yield('title', 'Portofolio Kelompok')</title>
   @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
   @include('partials.navbar')

   <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
       @include('partials.flash')
       @yield('content')
    </main>

    @include('partials.footer')
    @stack('scripts')
</body>
</html>