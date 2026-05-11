<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_id' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'date_of_birth' => fake()->dateTimeBetween('-45 years', '-21 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['female', 'male', 'non-binary']),
            'postcode' => fake()->postcode(),
            'country_code' => 'GB',
            'city' => fake()->city(),
            'intention' => fake()->randomElement([
                'Long-term partnership',
                'Casual dating',
                'Friendship first',
                'Open to possibilities',
            ]),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
