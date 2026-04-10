<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Customer - Booking Lapangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-100 via-emerald-100 to-teal-100">
    <div class="min-h-screen">
        <nav class="bg-white/90 backdrop-blur shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('dashboard') }}" class="text-xl font-bold text-gray-800">Booking Lapangan</a>
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 text-gray-700 hover:text-green-600">Dashboard</a>
                        <a href="{{ url('/customers') }}" class="px-4 py-2 bg-green-100 text-green-700 rounded">Customers</a>
                        <a href="{{ url('/bookings') }}" class="px-4 py-2 text-gray-700 hover:text-green-600">Bookings</a>
                        <a href="{{ url('/reservations') }}" class="px-4 py-2 text-gray-700 hover:text-green-600">Reservasi</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-500">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto py-6 px-4">
            <div class="bg-gradient-to-r from-green-400 to-emerald-500 rounded-2xl p-6 text-white mb-6 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Tambah Customer 👥</h1>
                        <p class="text-green-100 mt-1">Tambah data pelanggan baru</p>
                    </div>
                    <a href="{{ route('customers.index') }}" class="bg-white text-green-600 px-4 py-2 rounded-lg font-semibold hover:bg-green-50 transition">
                        ← Kembali
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <form action="{{ route('customers.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Nama</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan nama">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan email">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan nomor telepon">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Alamat</label>
                            <textarea name="address" rows="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan alamat">{{ old('address') }}</textarea>
                            @error('address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <a href="{{ route('customers.index') }}" class="mr-4 px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Batal</a>
                        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition font-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>