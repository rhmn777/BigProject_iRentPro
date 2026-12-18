@extends('layouts.guest')
@section('title', 'Login — iRentHub')

@section('content')
    <h1 class="text-xl font-extrabold tracking-tight text-zinc-900">Masuk ke iRentHub</h1>
    <p class="text-xs text-zinc-500 mt-1 mb-6">Gunakan akun Anda untuk mengelola unit, penyewa, dan transaksi sewa.</p>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-xs font-semibold text-zinc-700 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="admin@irenthub.test"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-zinc-700 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required
                   placeholder="••••••••"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="inline-flex items-center gap-2 text-zinc-600">
                <input type="checkbox" name="remember" class="rounded border-zinc-300 text-indigo-600">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white shadow-sm transition">
            Login
        </button>
    </form>

    <p class="text-center text-xs text-zinc-500 mt-6 pt-4 border-t border-zinc-100">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Daftar sekarang</a>
    </p>
@endsection