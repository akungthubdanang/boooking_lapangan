<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi - Booking Lapangan</title>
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
                        <a href="{{ url('/customers') }}" class="px-4 py-2 text-gray-700 hover:text-green-600">Customers</a>
                        <a href="{{ url('/bookings') }}" class="px-4 py-2 text-gray-700 hover:text-green-600">Bookings</a>
                        <a href="{{ url('/reservations') }}" class="px-4 py-2 bg-green-100 text-green-700 rounded">Reservasi</a>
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
            <div class="bg-gradient-to-r from-teal-400 to-cyan-500 rounded-2xl p-6 text-white mb-6 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Reservasi 📅</h1>
                        <p class="text-teal-100 mt-1">Kelola reservasi lapangan</p>
                    </div>
                    <a href="{{ route('reservations.create') }}" class="bg-white text-teal-600 px-4 py-2 rounded-lg font-semibold hover:bg-teal-50 transition">
                        + Tambah Reservasi
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gradient-to-r from-teal-500 to-cyan-500 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left">Kode Reservasi</th>
                            <th class="px-6 py-3 text-left">Pelanggan</th>
                            <th class="px-6 py-3 text-left">Lapangan</th>
                            <th class="px-6 py-3 text-left">Waktu Booking</th>
                            <th class="px-6 py-3 text-left">Catatan</th>
                            <th class="px-6 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $reservation)
                            <tr class="border-t hover:bg-teal-50 transition">
                                <td class="px-6 py-4 font-semibold text-blue-600">{{ $reservation->reservation_code }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $reservation->booking->customer->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $reservation->booking->field_name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $reservation->booking->start_time->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $reservation->notes ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('reservations.show', $reservation) }}" class="text-blue-600 hover:text-blue-800 mr-2">View</a>
                                    <a href="{{ route('reservations.edit', $reservation) }}" class="text-green-600 hover:text-green-800 mr-2">Edit</a>
                                    <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>