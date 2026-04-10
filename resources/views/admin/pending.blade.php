<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Pending - Booking Lapangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-100 via-emerald-100 to-teal-100">
    <div class="min-h-screen">
        <nav class="bg-white/90 backdrop-blur shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-gray-800">Booking Lapangan</a>
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-gray-700 hover:text-green-600">Dashboard</a>
                        <a href="{{ route('admin.fields') }}" class="px-4 py-2 text-gray-700 hover:text-green-600">Cek Lapangan</a>
                        <a href="{{ route('admin.pending') }}" class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded">Booking Pending</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-500">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto py-6 px-4">
            <div class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl p-6 text-white mb-6 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Booking Pending ⏳</h1>
                        <p class="text-yellow-100 mt-1">Kelola booking yang menunggu konfirmasi</p>
                    </div>
                    <span class="bg-white text-yellow-600 px-4 py-2 rounded-lg font-semibold">
                        {{ $bookings->count() }} booking
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left">No</th>
                            <th class="px-6 py-3 text-left">Pelanggan</th>
                            <th class="px-6 py-3 text-left">Lapangan</th>
                            <th class="px-6 py-3 text-left">Waktu</th>
                            <th class="px-6 py-3 text-left">Harga</th>
                            <th class="px-6 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $index => $booking)
                        <tr class="border-t hover:bg-yellow-50 transition">
                            <td class="px-6 py-4 text-gray-600">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-700">{{ $booking->customer->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $booking->field_name }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('d/m/Y H:i') }} -
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <form action="{{ route('admin.booking.confirm', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 text-sm font-semibold">Terima</button>
                                    </form>
                                    <form action="{{ route('admin.booking.reject', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm font-semibold">Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($bookings->isEmpty())
                    <div class="p-4 text-center text-gray-500">Tidak ada booking pending</div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>