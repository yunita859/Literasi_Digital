<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#f7f8fa]">
        <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
            <h2 class="text-3xl font-bold text-center text-[#1a1a1a] mb-6">Daftar Akun</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- NAMA --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                    <input type="text" name="name" required autofocus
                        class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1a73e8]"
                        value="{{ old('name') }}">
                </div>

                {{-- EMAIL --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email" required
                        class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1a73e8]"
                        value="{{ old('email') }}">
                </div>

                {{-- PASSWORD --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1a73e8]">
                </div>

                {{-- CONFIRM PASSWORD --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1a73e8]">
                </div>

                {{-- ROLE PICKER --}}
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Pilih Role</label>
                    <select name="role" required
                        class="w-full p-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#1a73e8]">
                        <option value="pengguna">Pengguna</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                {{-- SUBMIT --}}
                <button type="submit"
                    class="w-full bg-[#1a73e8] text-white font-semibold p-3 rounded-xl hover:bg-[#1669c1] transition">
                    Daftar Sekarang
                </button>

                <p class="text-center text-sm text-gray-600 mt-4">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-[#1a73e8] font-medium hover:underline">Masuk</a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>

