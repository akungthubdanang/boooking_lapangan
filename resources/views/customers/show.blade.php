<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Customer - Booking Lapangan</title>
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
                        <h1 class="text-2xl font-bold">Detail Customer 👥</h1>
                        <p class="text-green-100 mt-1">Informasi lengkap pelanggan</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('customers.edit', $customer) }}" class="bg-white text-green-600 px-4 py-2 rounded-lg font-semibold hover:bg-green-50 transition">
                            Edit
                        </a>
                        <a href="{{ route('customers.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg font-semibold hover:bg-white/30 transition">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Informasi Customer</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-green-50 rounded-lg">
                        <p class="text-sm text-green-600">Nama</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $customer->name }}</p>
                    </div>
                    <div class="p-4 bg-green-50 rounded-lg">
                        <p class="text-sm text-green-600">Email</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $customer->email }}</p>
                    </div>
                    <div class="p-4 bg-green-50 rounded-lg">
                        <p class="text-sm text-green-600">Telepon</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $customer->phone }}</p>
                    </div>
                    <div class="p-4 bg-green-50 rounded-lg">
                        <p class="text-sm text-green-600">Alamat</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $customer->address ?: 'Tidak ada' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Riwayat Booking</h3>
                @if($customer->bookings->count() > 0)
                    <table class="min-w-full">
                        <thead class="bg-gradient-to-r from-green-500 to-emerald-500 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left">Lapangan</th>
                                <th class="px-6 py-3 text-left">Waktu Mulai</th>
                                <th class="px-6 py-3 text-left">Waktu Selesai</th>
                                <th class="px-6 py-3 text-left">Total Harga</th>
                                <th class="px-6 py-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customer->bookings as $booking)
                                <tr class="border-t hover:bg-green-50 transition">
                                    <td class="px-6 py-4 font-semibold text-gray-700">{{ $booking->field_name }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $booking->start_time->format('d M Y, H:i') }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $booking->end_time->format('d M Y, H:i') }}</td>
                                    <td class="px-6 py-4 text-gray-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : ($booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500 text-center py-4">Tidak ada booking untuk customer ini.</p>
                @endif
            </div>
        </main>
    </div>
</body>
</html>