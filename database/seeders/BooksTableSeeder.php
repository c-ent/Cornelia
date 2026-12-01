<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BooksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'description' => 'A portrait of the Jazz Age in all of its decadence and excess, following Jay Gatsby\'s pursuit of Daisy Buchanan.',
                'isbn' => 9780743273565,
                'copies' => 5,
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'description' => 'A classic novel of justice, empathy, and moral courage in the American South seen through young Scout Finch.',
                'isbn' => 9780061120084,
                'copies' => 3,
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'description' => 'A chilling dystopian vision of surveillance, propaganda, and the struggle to preserve independent thought.',
                'isbn' => 9780451524935,
                'copies' => 4,
            ],
            [
                'title' => 'Braiding Sweetgrass',
                'author' => 'Robin Wall Kimmerer',
                'description' => 'Indigenous wisdom, scientific knowledge, and the teachings of plants woven into reflections on reciprocity with nature.',
                'isbn' => 9781571313560,
                'copies' => 6,
            ],
            [
                'title' => 'The Overstory',
                'author' => 'Richard Powers',
                'description' => 'An interconnected tale of nine strangers brought together by trees to defend the last remaining old-growth forests.',
                'isbn' => 9780393356687,
                'copies' => 2,
            ],
            [
                'title' => 'Piranesi',
                'author' => 'Susanna Clarke',
                'description' => 'Inside an endless House of classical halls and imprisoned oceans, a solitary explorer uncovers a hidden truth.',
                'isbn' => 9781635575637,
                'copies' => 1,
            ],
            [
                'title' => 'The Secret Garden',
                'author' => 'Frances Hodgson Burnett',
                'description' => 'A neglected Yorkshire estate blooms back to life as two children tend a locked, forgotten walled garden.',
                'isbn' => 9780141321066,
                'copies' => 4,
            ],
            [
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'description' => 'On the desert planet Arrakis, politics, ecology, and prophecy collide around the galaxy\'s most precious resource.',
                'isbn' => 9780441172719,
                'copies' => 0,
            ],
            [
                'title' => 'The Left Hand of Darkness',
                'author' => 'Ursula K. Le Guin',
                'description' => 'An envoy journeys to the frozen world of Gethen to bridge cultures and understand a society unlike any other.',
                'isbn' => 9780441478125,
                'copies' => 3,
            ],
            [
                'title' => 'Designing Data-Intensive Applications',
                'author' => 'Martin Kleppmann',
                'description' => 'The big ideas behind reliable, scalable, and maintainable distributed systems and modern data architecture.',
                'isbn' => 9781449373320,
                'copies' => 2,
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas & Andrew Hunt',
                'description' => 'Timeless practices for software craftsmanship, adaptability, and building resilient systems.',
                'isbn' => 9780135957059,
                'copies' => 5,
            ],
            [
                'title' => 'Walden',
                'author' => 'Henry David Thoreau',
                'description' => 'Reflections on simple living in natural surroundings during two years spent beside Walden Pond.',
                'isbn' => 9780140390445,
                'copies' => 0,
            ],
        ];

        foreach ($books as $book) {
            DB::table('books')->updateOrInsert(
                ['isbn' => $book['isbn']],
                array_merge($book, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
