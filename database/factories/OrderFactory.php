<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'user_id' => User::factory(),
            'total_price' => fake()->numberBetween(20000, 300000),
            'status' => Order::STATUS_MENUNGGU,
            'shipping_phone' => fake()->numerify('08##########'),
            'shipping_address' => fake()->address(),
            'payment_method' => 'COD',
        ];
    }

    /**
     * Set the order status to "menunggu".
     */
    public function menunggu(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Order::STATUS_MENUNGGU,
        ]);
    }

    /**
     * Set the order status to "diproses".
     */
    public function diproses(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Order::STATUS_DIPROSES,
        ]);
    }

    /**
     * Set the order status to "dikirim".
     */
    public function dikirim(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Order::STATUS_DIKIRIM,
        ]);
    }

    /**
     * Set the order status to "selesai".
     */
    public function selesai(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Order::STATUS_SELESAI,
        ]);
    }

    /**
     * Set the order status to "dibatalkan".
     */
    public function dibatalkan(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Order::STATUS_DIBATALKAN,
        ]);
    }
}
