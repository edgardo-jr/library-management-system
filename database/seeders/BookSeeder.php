<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $category = fn (string $name) => Category::where('name', $name)->value('id');

        $books = [
            ['Noli Me Tangere', 'Jose Rizal', 1887, 'Filipiniana'],
            ['El Filibusterismo', 'Jose Rizal', 1891, 'Filipiniana'],
            ['Florante at Laura', 'Francisco Balagtas', 1838, 'Filipiniana'],
            ['Ibong Adarna', 'Anonymous', 1800, 'Filipiniana'],
            ['The Hobbit', 'J.R.R. Tolkien', 1937, 'Fantasy'],
            ['Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', 1997, 'Fantasy'],
            ['1984', 'George Orwell', 1949, 'Fiction'],
            ['To Kill a Mockingbird', 'Harper Lee', 1960, 'Fiction'],
            ['The Great Gatsby', 'F. Scott Fitzgerald', 1925, 'Fiction'],
            ['Pride and Prejudice', 'Jane Austen', 1813, 'Fiction'],
            ['A Brief History of Time', 'Stephen Hawking', 1988, 'Science'],
            ['Cosmos', 'Carl Sagan', 1980, 'Science'],
            ['The Selfish Gene', 'Richard Dawkins', 1976, 'Science'],
            ['Sapiens', 'Yuval Noah Harari', 2011, 'History'],
            ['Guns, Germs, and Steel', 'Jared Diamond', 1997, 'History'],
            ['Clean Code', 'Robert C. Martin', 2008, 'Technology'],
            ['The Pragmatic Programmer', 'Andrew Hunt', 1999, 'Technology'],
            ['Introduction to Algorithms', 'Thomas H. Cormen', 1990, 'Technology'],
            ['Merriam-Webster Dictionary', 'Merriam-Webster', 2016, 'Reference'],
            ['World Atlas', 'National Geographic', 2020, 'Reference'],
            ['Atomic Habits', 'James Clear', 2018, 'Non-Fiction'],
            ['Educated', 'Tara Westover', 2018, 'Non-Fiction'],
        ];

        foreach ($books as [$title, $author, $year, $cat]) {
            Book::create([
                'title'       => $title,
                'author'      => $author,
                'year'        => $year,
                'category_id' => $category($cat),
            ]);
        }
    }
}
