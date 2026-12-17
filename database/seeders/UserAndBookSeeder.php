<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Enums\RoleEnum;
use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Str;

class UserAndBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@cravebooks.test'],
            ['name' => 'CraveBooks Admin', 'password' => 'password123']
        );
        $admin->assignRole(RoleEnum::ADMIN->value);

        $author1 = User::firstOrCreate(
            ['email' => 'elena@cravebooks.test'],
            ['name' => 'Elena Vance', 'password' => 'password123']
        );
        $author1->assignRole(RoleEnum::AUTHOR->value);

        $author2 = User::firstOrCreate(
            ['email' => 'marcus@cravebooks.test'],
            ['name' => 'Marcus Cole', 'password' => 'password123']
        );
        $author2->assignRole(RoleEnum::AUTHOR->value);

        $books = [
            [
                'user_id' => $author1->id,
                'title' => 'Shadows of the Crimson Tide',
                'description' => 'A gripping maritime mystery set along the storm-battered coast of Maine, where an archivist uncovers a century-old ledger.',
                'price' => 14.99,
                'is_featured' => true,
            ],
            [
                'user_id' => $author1->id,
                'title' => 'Letters from the Glass Orchard',
                'description' => 'Two generations of botanists connect across decades through hidden notes tucked inside rare seed packets.',
                'price' => 12.50,
                'is_featured' => true,
            ],
            [
                'user_id' => $author2->id,
                'title' => 'The Clockmaker of Prague',
                'description' => 'In 1604, an apprentice horologist discovers that his master’s newest timepiece predicts more than just the hour.',
                'price' => 16.00,
                'is_featured' => true,
            ],
            [
                'user_id' => $author2->id,
                'title' => 'Orbit Zero',
                'description' => 'A hard sci-fi thriller aboard a decommissioned orbital relay station with only 48 hours of oxygen remaining.',
                'price' => 9.99,
                'is_featured' => false,
            ],
        ];

        foreach ($books as $item) {
            Book::firstOrCreate(
                ['slug' => Str::slug($item['title'])],
                $item
            );
        }
    }
}
