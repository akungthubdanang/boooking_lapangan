<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Booking - Booking Lapangan</title>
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
                        <a href="{{ url('/bookings') }}" class="px-4 py-2 bg-green-100 text-green-700 rounded">Bookings</a>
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
            <div class="bg-gradient-to-r from-emerald-400 to-teal-500 rounded-2xl p-6 text-white mb-6 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Detail Booking 📋</h1>
                        <p class="text-emerald-100 mt-1">Informasi lengkap booking</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('bookings.edit', $booking) }}" class="bg-white text-emerald-600 px-4 py-2 rounded-lg font-semibold hover:bg-emerald-50 transition">
                            Edit
                        </a>
                        <a href="{{ route('bookings.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg font-semibold hover:bg-white/30 transition">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Informasi Booking</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-emerald-50 rounded-lg">
                        <p class="text-sm text-emerald-600">Lapangan</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $booking->field_name }}</p>
                    </div>
                    <div class="p-4 bg-emerald-50 rounded-lg">
                        <p class="text-sm text-emerald-600">Pelanggan</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $booking->customer->name }}</p>
                    </div>
                    <div class="p-4 bg-emerald-50 rounded-lg">
                        <p class="text-sm text-emerald-600">Email Pelanggan</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $booking->customer->email }}</p>
                    </div>
                    <div class="p-4 bg-emerald-50 rounded-lg">
                        <p class="text-sm text-emerald-600">Telepon Pelanggan</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $booking->customer->phone }}</p>
                    </div>
                    <div class="p-4 bg-emerald-50 rounded-lg">
                        <p class="text-sm text-emerald-600">Waktu Mulai</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $booking->start_time->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="p-4 bg-emerald-50 rounded-lg">
                        <p class="text-sm text-emerald-600">Waktu Selesai</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $booking->end_time->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="p-4 bg-emerald-50 rounded-lg">
                        <p class="text-sm text-emerald-600">Total Harga</p>
                        <p class="text-lg font-semibold text-gray-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-4 bg-emerald-50 rounded-lg">
                        <p class="text-sm text-emerald-600">Status</p>
                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : ($booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Reservasi</h3>
                @if($booking->reservations->count() > 0)
                    <table class="min-w-full">
                        <thead class="bg-gradient-to-r from-emerald-500 to-teal-500 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left">Kode Reservasi</th>
                                <th class="px-6 py-3 text-left">Catatan</th>
                                <th class="px-6 py-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->reservations as $reservation)
                                <tr class="border-t hover:bg-emerald-50 transition">
                                    <td class="px-6 py-4 font-semibold text-blue-600">{{ $reservation->reservation_code }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $reservation->notes ?: 'Tidak ada' }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('reservations.show', $reservation) }}" class="text-blue-600 hover:text-blue-800">Lihat</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-center py-4">Tidak ada reservasi untuk booking ini.</p>
                @endif
            </div>
        </main>
    </div>
</body>
</html>