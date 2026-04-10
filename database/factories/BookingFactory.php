<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Booking;
use App\Models\Customer;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = Carbon::now()->addDays(rand(1, 30))->addHours(rand(8, 20));
        $end = $start->copy()->addHours(rand(1, 3));

        $statuses = ['pending', 'confirmed', 'cancelled'];

        return [
            'customer_id' => Customer::factory(),
            'field_name' => $this->faker->randomElement(['Lapangan Futsal A', 'Lapangan Futsal B', 'Lapangan Basket 1', 'Lapangan Tenis', 'Lapangan Badminton 1', 'Lapangan Badminton 2']),
            'start_time' => $start,
            'end_time' => $end,
            'total_price' => rand(50000, 250000),
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}

