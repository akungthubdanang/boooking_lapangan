<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Reservasi - Booking Lapangan</title>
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
                        <h1 class="text-2xl font-bold">Detail Reservasi 📅</h1>
                        <p class="text-teal-100 mt-1">Informasi lengkap reservasi</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('reservations.edit', $reservation) }}" class="bg-white text-teal-600 px-4 py-2 rounded-lg font-semibold hover:bg-teal-50 transition">
                            Edit
                        </a>
                        <a href="{{ route('reservations.index') }}" class="bg-white/20 text-white px-4 py-2 rounded-lg font-semibold hover:bg-white/30 transition">
                            ← Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Informasi Reservasi</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 bg-teal-50 rounded-lg col-span-2">
                        <p class="text-sm text-teal-600">Kode Reservasi</p>
                        <p class="text-xl font-bold text-blue-600">{{ $reservation->reservation_code }}</p>
                    </div>
                    <div class="p-4 bg-teal-50 rounded-lg">
                        <p class="text-sm text-teal-600">Pelanggan</p>
                        <p class="text-lg font-semibold text-gray-700">{{ optional(optional($reservation->booking)->customer)->name ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-teal-50 rounded-lg">
                        <p class="text-sm text-teal-600">Email Pelanggan</p>
                        <p class="text-lg font-semibold text-gray-700">{{ optional(optional($reservation->booking)->customer)->email ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-teal-50 rounded-lg">
                        <p class="text-sm text-teal-600">Telepon Pelanggan</p>
                        <p class="text-lg font-semibold text-gray-700">{{ optional(optional($reservation->booking)->customer)->phone ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-teal-50 rounded-lg">
                        <p class="text-sm text-teal-600">Lapangan</p>
                        <p class="text-lg font-semibold text-gray-700">{{ optional($reservation->booking)->field_name ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-teal-50 rounded-lg">
                        <p class="text-sm text-teal-600">Waktu Mulai</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $reservation->booking && $reservation->booking->start_time ? $reservation->booking->start_time->format('d M Y, H:i') : '-' }}</p>
                    </div>
                    <div class="p-4 bg-teal-50 rounded-lg">
                        <p class="text-sm text-teal-600">Waktu Selesai</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $reservation->booking && $reservation->booking->end_time ? $reservation->booking->end_time->format('d M Y, H:i') : '-' }}</p>
                    </div>
                    <div class="p-4 bg-teal-50 rounded-lg">
                        <p class="text-sm text-teal-600">Total Harga</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $reservation->booking && $reservation->booking->total_price ? 'Rp ' . number_format($reservation->booking->total_price, 0, ',', '.') : '-' }}</p>
                    </div>
                    <div class="p-4 bg-teal-50 rounded-lg">
                        <p class="text-sm text-teal-600">Status Booking</p>
                        @php $status = optional($reservation->booking)->status ?? 'unknown'; @endphp
                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $status === 'confirmed' ? 'bg-green-100 text-green-700' : ($status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                            {{ ucfirst($status) }}
                        </span>
                    </div>
                </div>
            </div>

            @if($reservation->notes)
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Catatan</h3>
                <div class="p-4 bg-teal-50 rounded-lg">
                    <p class="text-gray-700">{{ $reservation->notes }}</p>
                </div>
            </div>
            @endif

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Aksi Cepat</h3>
                <div class="flex flex-wrap gap-3">
                    @if($reservation->booking && $reservation->booking->customer)
                        <a href="{{ route('customers.show', $reservation->booking->customer) }}" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg font-semibold transition">
                            Lihat Customer
                        </a>
                    @endif
                    @if($reservation->booking)
                        <a href="{{ route('bookings.show', $reservation->booking) }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg font-semibold transition">
                            Lihat Booking
                        </a>
                    @endif
                    <button onclick="window.print()" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg font-semibold transition">
                        Cetak Reservasi
                    </button>
                </div>
            </div>
        </main>
    </div>
</body>
</html>