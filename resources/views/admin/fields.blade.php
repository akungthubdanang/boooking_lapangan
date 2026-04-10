<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Lapangan - Booking Lapangan</title>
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
                        <a href="{{ route('admin.fields') }}" class="px-4 py-2 bg-green-100 text-green-700 rounded">Cek Lapangan</a>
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
            <div class="bg-gradient-to-r from-green-400 to-emerald-500 rounded-2xl p-6 text-white mb-6 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold">Cek Ketersediaan Lapangan 🏟️</h1>
                        <p class="text-green-100 mt-1">Pilih tanggal dan lapangan untuk melihat booking</p>
                    </div>
                    <div class="text-5xl opacity-50">🏟️</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <form method="GET" action="{{ route('admin.fields') }}" class="flex gap-4 items-end">
                    <div class="flex-1">
                        <label class="block text-sm text-gray-600 mb-1">Pilih Lapangan</label>
                        <select name="field_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">Semua Lapangan</option>
                            @foreach($fields as $field)
                                <option value="{{ $field }}" {{ $fieldName == $field ? 'selected' : '' }}>{{ $field }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm text-gray-600 mb-1">Tanggal</label>
                        <input type="date" name="date" value="{{ $date }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                    <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition font-semibold">
                        Cek
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-4 border-b bg-gradient-to-r from-green-500 to-emerald-500">
                    <h2 class="text-xl font-semibold text-white">Jadwal Booking - {{ \Carbon\Carbon::parse($date)->format('d F Y') }}</h2>
                </div>
                <table class="min-w-full">
                    <thead class="bg-green-50">
                        <tr>
                            <th class="px-6 py-3 text-left">No</th>
                            <th class="px-6 py-3 text-left">Lapangan</th>
                            <th class="px-6 py-3 text-left">Pelanggan</th>
                            <th class="px-6 py-3 text-left">Waktu Mulai</th>
                            <th class="px-6 py-3 text-left">Waktu Selesai</th>
                            <th class="px-6 py-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $index => $booking)
                        <tr class="border-t hover:bg-green-50 transition">
                            <td class="px-6 py-4 text-gray-600">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-700">{{ $booking->field_name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $booking->customer->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</td>
                            <td class="px-6 py-4">
                                @if($booking->status === 'confirmed')
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-sm font-semibold">Sudah Booking</span>
                                @elseif($booking->status === 'pending')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-sm font-semibold">Pending</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-sm font-semibold">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($bookings->isEmpty())
                    <div class="p-4 text-center text-gray-500">Tidak ada booking pada tanggal tersebut</div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>