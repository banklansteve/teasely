<?php

namespace Database\Seeders;

use App\Models\Interest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InterestSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Travel',
            'Cooking',
            'Fitness',
            'Music',
            'Reading',
            'Photography',
            'Gaming',
            'Art',
            'Hiking',
            'Coffee shops',
            'Nightlife',
            'Wellness',
            'Podcasts',
            'Dogs',
            'Cats',
            'Fashion',
            'Sports',
            'Movies',
            'Dancing',
            'Foodie adventures',
            'Board games',
            'Yoga',
            'Running',
            'Tech',
            'Volunteering',
        ];

        foreach ($names as $name) {
            Interest::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'category' => 'lifestyle', 'is_active' => true],
            );
        }
    }
}
