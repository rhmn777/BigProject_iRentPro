<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi — iRentHub')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFC] text-zinc-900 font-sans antialiased min-h-screen flex flex-col justify-center items-center px-4 py-8">
    <div class="mb-6 flex items-center gap-3">
        <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-zinc-900 to-indigo-600 flex items-center justify-center text-white font-extrabold shadow-md">
            iR
        </div>
        <div>
            <span class="font-extrabold text-xl tracking-tight">iRent<span class="text-indigo-600">Hub</span></span>
            <p class="text-xs text-zinc-500">Sistem Informasi Penyewaan iPhone</p>
        </div>
    </div>

    <div class="w-full max-w-md bg-white rounded-3xl border border-zinc-200/80 p-6 sm:p-8 shadow-sm">
        @yield('content')
    </div>
</body>
</html>