@extends('layouts.auth')

@section('content')
    <div class="wrapper p-7 flex flex-col rounded-2xl bg-[#ffffff] w-125 capitalize shadow-xl">
        <div class="flex flex-col justify-center items-center mb-10 mt-8 gap-2">
            <div class="p-3 bg-blue-200 rounded-4xl">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-8 text-blue-900">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                </svg>
            </div>
            <span class="capitalize text-3xl font-bold">login</span>
        </div>

        <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-3">
            @csrf

            @if ($errors->any())
                <div class="p-3 mb-2 rounded-lg bg-red-100 text-red-700 text-sm normal-case">
                    {{ $errors->first() }}
                </div>
            @endif

            <label for="username" class="text-base font-semibold">username</label>
            <input type="text" name="username" id="username" value="{{ old('username') }}" placeholder="Input Username"
                required autofocus class="p-2 border-2 border-gray-400 mb-4 rounded-lg normal-case">

            <label for="password" class="text-base font-semibold">password</label>
            <div class="relative mb-4">
                <input type="password" name="password" id="password" placeholder="Input Password" required
                    class="w-full p-2 pr-10 border-2 border-gray-400 rounded-lg normal-case">

                <button type="button" id="togglePassword" aria-label="Tampilkan password"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-800 cursor-pointer">

                    <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>

                    <svg id="iconEyeSlash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="size-5 hidden">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>

            <button type="submit"
                class="cursor-pointer capitalize bg-[#3345df] py-3 rounded-xl text-lg text-[#ffffff] hover:bg-[#142088] mb-5">
                log in
            </button>
        </form>
    </div>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const tampil = input.type === 'password';

            input.type = tampil ? 'text' : 'password';
            document.getElementById('iconEye').classList.toggle('hidden', tampil);
            document.getElementById('iconEyeSlash').classList.toggle('hidden', !tampil);
            this.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        });
    </script>
@endsection