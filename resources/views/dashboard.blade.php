<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<nav class="navbar">
    <div class="navbar-container">
        <a href="{{ route('dashboard') }}" class="navbar-brand">📦 Inventaris TEFA</a>
        <div class="navbar-menu">
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('peminjam.index') }}">Peminjam</a>
                <a href="{{ route('barang.index') }}">Barang</a>
                <a href="{{ route('peminjaman.index') }}">Peminjaman</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: white; cursor: pointer; padding: 0.5rem 1rem;">
                        Logout ({{ Auth::user()->name }})
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>