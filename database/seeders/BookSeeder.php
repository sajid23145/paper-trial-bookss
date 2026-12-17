<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $books = [
            ['The Silent Patient', 'Alex Michaelides', 1800],
            ['Atomic Habits', 'James Clear', 2200],
            ['The Alchemist', 'Paulo Coelho', 1500],
            ['Rich Dad Poor Dad', 'Robert Kiyosaki', 1900],
            ['Clean Code', 'Robert C. Martin', 3500],
            ['The Psychology of Money', 'Morgan Housel', 2100],
            ['Think and Grow Rich', 'Napoleon Hill', 1700],
            ['Deep Work', 'Cal Newport', 2300],
            ['The Great Gatsby', 'F. Scott Fitzgerald', 1400],
            ['To Kill a Mockingbird', 'Harper Lee', 1600],
            ['1984', 'George Orwell', 1800],
            ['Pride and Prejudice', 'Jane Austen', 1500],
            ['The Hobbit', 'J.R.R. Tolkien', 2400],
            ['Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', 2800],
            ['The Book Thief', 'Markus Zusak', 1900],
            ['Introduction to Algorithms', 'Thomas H. Cormen', 4500],
            ['The Pragmatic Programmer', 'David Thomas', 3800],
            ['PHP and MySQL Web Development', 'Luke Welling', 3200],
            ['Learning Laravel', 'M. S. N. Khan', 2900],
            ['JavaScript: The Good Parts', 'Douglas Crockford', 2600],
            ['A Brief History of Time', 'Stephen Hawking', 2200],
            ['The Selfish Gene', 'Richard Dawkins', 2500],
            ['Cosmos', 'Carl Sagan', 2300],
            ['The Origin of Species', 'Charles Darwin', 2700],
            ['Sapiens', 'Yuval Noah Harari', 3000],
            ['Zero to One', 'Peter Thiel', 2400],
            ['The Lean Startup', 'Eric Ries', 2600],
            ['Good to Great', 'Jim Collins', 2800],
            ['The 7 Habits of Highly Effective People', 'Stephen Covey', 2500],
            ['Start With Why', 'Simon Sinek', 2300],
            ['A Short History of Nearly Everything', 'Bill Bryson', 2900],
            ['The Art of War', 'Sun Tzu', 1200],
            ['The Diary of a Young Girl', 'Anne Frank', 1700],
            ['Wings of Fire', 'A.P.J. Abdul Kalam', 2100],
            ['Long Walk to Freedom', 'Nelson Mandela', 3200],
            ['The Power of Now', 'Eckhart Tolle', 2000],
            ['Mindset', 'Carol S. Dweck', 2200],
            ['The Four Agreements', 'Don Miguel Ruiz', 1800],
            ['The Girl with the Dragon Tattoo', 'Stieg Larsson', 2400],
            ['Gone Girl', 'Gillian Flynn', 2200],
            ['The Adventures of Tom Sawyer', 'Mark Twain', 1400],
            ['Charlotte\'s Web', 'E. B. White', 1300],
            ['Matilda', 'Roald Dahl', 1500],
            ['The Little Prince', 'Antoine de Saint-Exupery', 1600],
            ['The Very Hungry Caterpillar', 'Eric Carle', 1100],
            ['The Notebook', 'Nicholas Sparks', 1900],
            ['Me Before You', 'Jojo Moyes', 2100],
            ['The Fault in Our Stars', 'John Green', 1800],
            ['It Ends with Us', 'Colleen Hoover', 2200],
            ['The Love Hypothesis', 'Ali Hazelwood', 2300],
        ];

        $categoryIds = Category::pluck('id')->all();

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['title' => $book[0]],
                [
                    'category_id' => $categoryIds[array_rand($categoryIds)],
                    'title' => $book[0],
                    'author' => $book[1],
                    'price' => $book[2],
                    'stock' => rand(5, 100),
                ]
            );
        }
    }
}
