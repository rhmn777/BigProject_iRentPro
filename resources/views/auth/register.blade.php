@extends('layouts.guest')
@section('title', 'Register — iRentHub')

@section('content')
    <h1 class="text-xl font-extrabold tracking-tight text-zinc-900">Buat Akun Baru</h1>
    <p class="text-xs text-zinc-500 mt-1 mb-6">Daftar untuk mengakses dashboard operasional penyewaan iPhone.</p>

    @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                   placeholder="Nama lengkap Anda"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-zinc-700 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   placeholder="nama@email.com"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-zinc-700 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required
                   placeholder="Minimal 6 karakter"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-zinc-700 mb-1.5">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                   placeholder="Ulangi password"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <button type="submit" class="w-full py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white shadow-sm transition">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-center text-xs text-zinc-500 mt-6 pt-4 border-t border-zinc-100">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Login di sini</a>
    </p>
@endsection