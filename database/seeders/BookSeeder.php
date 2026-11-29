<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Seed the books table with demo data.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Cien años de soledad',
                'author' => 'Gabriel García Márquez',
                'description' => 'La historia de la familia Buendía en el pueblo de Macondo.',
                'published_year' => 1967,
                'category' => 'Novela',
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'description' => 'Una distopía sobre la vigilancia y el control totalitario.',
                'published_year' => 1949,
                'category' => 'Ciencia ficción',
            ],
            [
                'title' => 'Fahrenheit 451',
                'author' => 'Ray Bradbury',
                'description' => 'Un futuro donde los libros están prohibidos.',
                'published_year' => 1953,
                'category' => 'Ciencia ficción',
            ],
            [
                'title' => 'Sapiens: De animales a dioses',
                'author' => 'Yuval Noah Harari',
                'description' => 'Breve historia de la humanidad.',
                'published_year' => 2011,
                'category' => 'Historia',
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'description' => 'Manual de buenas prácticas para escribir código limpio.',
                'published_year' => 2008,
                'category' => 'Tecnología',
            ],
            [
                'title' => 'Veinte poemas de amor y una canción desesperada',
                'author' => 'Pablo Neruda',
                'description' => 'Poemario del autor chileno Pablo Neruda.',
                'published_year' => 1924,
                'category' => 'Poesía',
            ],
        ];

        foreach ($books as $row) {
            $category = Category::firstOrCreate(['name' => $row['category']]);

            Book::firstOrCreate(
                ['title' => $row['title'], 'author' => $row['author']],
                [
                    'description' => $row['description'],
                    'published_year' => $row['published_year'],
                    'category_id' => $category->id,
                ],
            );
        }
    }
}
