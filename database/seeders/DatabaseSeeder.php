<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Post;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // $this->call([
        //     PostSeeder::class
        // ]);

        // Post::factory()->create([
        //     "title" => "First Post",
        //     "description" => "First Post Description bla bla bla bla bla bla bla bla bla bla bla bla bla bla bla"
        // ]);

        Post::factory(50)->create();
    }
}
