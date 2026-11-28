@extends('layouts.app-superadmin')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
    <h3 class="text-xl md:text-2xl uppercase font-medium mb-6">Pengaturan Profil</h3>

    @if (session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- CARD INFO AKUN -->
        <div class="bg-white rounded-2xl shadow p-6 col-span-1 md:col-span-1 h-fit">
            <div class="flex flex-col items-center mb-4">
                <div class="w-24 h-24 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-12">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-gray-800">{{ auth()->user()->nama }}</h4>
                <p class="text-sm text-gray-500 uppercase">{{ auth()->user()->role }}</p>
            </div>
            <div class="border-t border-gray-200 pt-4 flex flex-col gap-3 text-sm">
                <div>
                    <p class="text-gray-500 text-xs">Username</p>
                    <p class="font-medium text-gray-800">{{ auth()->user()->username }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-xs">ID Akun</p>
                    <p class="font-medium text-gray-800">{{ auth()->user()->id_akun }}</p>
                </div>
            </div>
        </div>

        <!-- CARD UBAH PASSWORD -->
        <div class="bg-white rounded-2xl shadow p-6 col-span-1 md:col-span-2">
            <h4 class="text-lg font-medium text-gray-800 mb-4 border-b border-gray-200 pb-3">Ubah Password</h4>
            
            <form action="{{ route('profile.password') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-2">
                    <label for="current_password" class="text-sm text-gray-600">Password Lama :</label>
                    <input type="password" id="current_password" name="current_password" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="password" class="text-sm text-gray-600">Password Baru :</label>
                    <input type="password" id="password" name="password" required minlength="8"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <span class="text-xs text-gray-500">Minimal 8 karakter.</span>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="password_confirmation" class="text-sm text-gray-600">Konfirmasi Password Baru :</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex justify-end mt-4">
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors cursor-pointer">
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection