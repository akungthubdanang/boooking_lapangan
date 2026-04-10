<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Booking Lapangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-100 via-emerald-100 to-teal-100">
    <div class="min-h-screen">
        <nav class="bg-white/90 backdrop-blur shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-gray-800">Booking Lapangan</a>
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-green-100 text-green-700 rounded">Dashboard</a>
                        <a href="{{ route('admin.fields') }}" class="px-4 py-2 text-gray-700 hover:text-green-600">Cek Lapangan</a>
                        <a href="{{ route('admin.pending') }}" class="px-4 py-2 text-gray-700 hover:text-green-600">Booking Pending</a>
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
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-gradient-to-r from-green-400 to-emerald-500 rounded-2xl p-6 text-white mb-6 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Dashboard Admin ⚙️</h1>
                        <p class="text-green-100 mt-1">Kelola semua booking dan lapangan</p>
                    </div>
                    <div class="text-5xl opacity-50">📊</div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
                    <div class="text-3xl mb-2">📋</div>
                    <div class="text-sm text-gray-500">Total Booking</div>
                    <div class="text-3xl font-bold text-gray-700">{{ $stats['total'] }}</div>
                </div>
                <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl shadow-lg p-6 text-center text-white">
                    <div class="text-3xl mb-2">⏳</div>
                    <div class="text-sm opacity-80">Pending</div>
                    <div class="text-3xl font-bold">{{ $stats['pending'] }}</div>
                </div>
                <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-2xl shadow-lg p-6 text-center text-white">
                    <div class="text-3xl mb-2">✓</div>
                    <div class="text-sm opacity-80">Confirmed</div>
                    <div class="text-3xl font-bold">{{ $stats['confirmed'] }}</div>
                </div>
                <div class="bg-gradient-to-br from-red-400 to-red-600 rounded-2xl shadow-lg p-6 text-center text-white">
                    <div class="text-3xl mb-2">✕</div>
                    <div class="text-sm opacity-80">Cancelled</div>
                    <div class="text-3xl font-bold">{{ $stats['cancelled'] }}</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-4 border-b bg-gradient-to-r from-green-500 to-emerald-500">
                    <h2 class="text-xl font-semibold text-white">Histori Booking</h2>
                </div>
                <table class="min-w-full">
                    <thead class="bg-green-50">
                        <tr>
                            <th class="px-6 py-3 text-left">No</th>
                            <th class="px-6 py-3 text-left">Pelanggan</th>
                            <th class="px-6 py-3 text-left">Lapangan</th>
                            <th class="px-6 py-3 text-left">Waktu</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $index => $booking)
                        <tr class="border-t hover:bg-green-50 transition">
                            <td class="px-6 py-4 text-gray-600">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-700">{{ $booking->customer->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $booking->field_name }}</td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ \Carbon\Carbon::parse($booking->start_time)->format('d/m/Y H:i') }} -
                                {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($booking->status === 'pending')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-sm font-semibold">Pending</span>
                                @elseif($booking->status === 'confirmed')
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-sm font-semibold">Confirmed</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-sm font-semibold">Cancelled</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($booking->status === 'pending')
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
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($bookings->isEmpty())
                    <div class="p-4 text-center text-gray-500">Tidak ada booking</div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>