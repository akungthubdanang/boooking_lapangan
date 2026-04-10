<?php

use App\Models\Customer;
use App\Models\Booking;
use App\Models\Reservation;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Booking Lapangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-100 via-emerald-100 to-teal-100">
    <div class="min-h-screen">
        <nav class="bg-white/90 backdrop-blur shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <span class="text-xl font-bold text-gray-800">Booking Lapangan</span>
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
            <div class="bg-gradient-to-r from-green-400 to-emerald-500 rounded-2xl p-8 text-white mb-8 shadow-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold">Halo, {{ Auth::user()->name }}! 👋</h1>
                        <p class="text-green-100 mt-1">Selamat datang di sistem booking lapangan</p>
                    </div>
                    <div class="text-6xl opacity-50">⚽</div>
                </div>
            </div>

            <?php
                $customerCount = Customer::count();
                $bookingCount = Booking::count();
                $reservationCount = Reservation::count();
                $pendingCount = Booking::where('status', 'pending')->count();
            ?>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-gradient-to-br from-green-400 to-green-600 p-6 rounded-2xl text-white shadow-lg">
                    <div class="text-3xl mb-2">👥</div>
                    <div class="text-sm opacity-80">Customers</div>
                    <div class="text-3xl font-bold">{{ $customerCount }}</div>
                </div>
                <div class="bg-gradient-to-br from-emerald-400 to-emerald-600 p-6 rounded-2xl text-white shadow-lg">
                    <div class="text-3xl mb-2">📋</div>
                    <div class="text-sm opacity-80">Bookings</div>
                    <div class="text-3xl font-bold">{{ $bookingCount }}</div>
                </div>
                <div class="bg-gradient-to-br from-teal-400 to-teal-600 p-6 rounded-2xl text-white shadow-lg">
                    <div class="text-3xl mb-2">📅</div>
                    <div class="text-sm opacity-80">Reservasi</div>
                    <div class="text-3xl font-bold">{{ $reservationCount }}</div>
                </div>
                <div class="bg-gradient-to-br from-yellow-400 to-orange-500 p-6 rounded-2xl text-white shadow-lg">
                    <div class="text-3xl mb-2">⏳</div>
                    <div class="text-sm opacity-80">Pending</div>
                    <div class="text-3xl font-bold">{{ $pendingCount }}</div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <a href="{{ url('/customers') }}" class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl hover:-translate-y-1 transition-all group">
                    <div class="text-4xl mb-2 group-hover:scale-110 transition">👥</div>
                    <div class="font-semibold text-gray-700">Customers</div>
                </a>
                <a href="{{ url('/bookings') }}" class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl hover:-translate-y-1 transition-all group">
                    <div class="text-4xl mb-2 group-hover:scale-110 transition">📋</div>
                    <div class="font-semibold text-gray-700">Bookings</div>
                </a>
                <a href="{{ url('/reservations') }}" class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl hover:-translate-y-1 transition-all group">
                    <div class="text-4xl mb-2 group-hover:scale-110 transition">📅</div>
                    <div class="font-semibold text-gray-700">Reservasi</div>
                </a>
                <a href="{{ url('/bookings') }}" class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl hover:-translate-y-1 transition-all group">
                    <div class="text-4xl mb-2 group-hover:scale-110 transition">⏳</div>
                    <div class="font-semibold text-gray-700">Pending</div>
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4">📊 Informasi Cepat</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                        <div class="text-4xl mr-4">🏟️</div>
                        <div>
                            <p class="text-sm text-green-600">Lapangan Tersedia</p>
                            <p class="text-xl font-bold text-gray-700">5 Lapangan</p>
                        </div>
                    </div>
                    <div class="flex items-center p-4 bg-gradient-to-r from-emerald-50 to-teal-50 rounded-xl border border-emerald-100">
                        <div class="text-4xl mr-4">💰</div>
                        <div>
                            <p class="text-sm text-emerald-600">Total Pendapatan</p>
                            <p class="text-xl font-bold text-gray-700">Rp {{ number_format(Booking::sum('total_price'), 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>