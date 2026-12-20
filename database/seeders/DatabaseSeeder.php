<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Tester',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        $staff = User::factory()->create([
            'name' => 'Staff Tester',
            'email' => 'staff@example.com',
            'role' => 'staff',
        ]);

        $this->call([CategorySeeder::class, BookSeeder::class]);
        Book::factory()->count(30)->create();

        // A few sample loans so the dashboard has something to show
        $books = Book::orderBy('id')->take(4)->get();

        // currently borrowed, still on time
        Borrowing::create([
            'book_id'     => $books[0]->id,
            'user_id'     => $staff->id,
            'borrowed_at' => now()->subDays(2),
            'due_at'      => now()->addDays(5),
        ]);

        // currently borrowed and OVERDUE
        Borrowing::create([
            'book_id'     => $books[1]->id,
            'user_id'     => $staff->id,
            'borrowed_at' => now()->subDays(20),
            'due_at'      => now()->subDays(13),
        ]);

        // already returned (counts towards "most borrowed")
        Borrowing::create([
            'book_id'     => $books[2]->id,
            'user_id'     => $staff->id,
            'borrowed_at' => now()->subDays(15),
            'due_at'      => now()->subDays(8),
            'returned_at' => now()->subDays(10),
        ]);
        Borrowing::create([
            'book_id'     => $books[3]->id,
            'user_id'     => $staff->id,
            'borrowed_at' => now()->subDays(30),
            'due_at'      => now()->subDays(23),
            'returned_at' => now()->subDays(25),
        ]);
    }
}
