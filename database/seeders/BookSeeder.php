<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title'          => 'Pengantar Akuntansi 1',
                'isbn'           => '978-602-1234-01-1',
                'author'         => 'Soemarso S.R.',
                'category'       => 'Akuntansi & Keuangan',
                'publisher'      => 'Salemba Empat',
                'published_year' => 2020,
                'copies'         => ['AKT-001-A', 'AKT-001-B', 'AKT-001-C'],
            ],
            [
                'title'          => 'Manajemen Strategik',
                'isbn'           => '978-602-1234-02-2',
                'author'         => 'Fred R. David',
                'category'       => 'Manajemen & Bisnis',
                'publisher'      => 'Salemba Empat',
                'published_year' => 2019,
                'copies'         => ['MNJ-001-A', 'MNJ-001-B'],
            ],
            [
                'title'          => 'Sistem Informasi Manajemen',
                'isbn'           => '978-602-1234-03-3',
                'author'         => 'Kenneth C. Laudon',
                'category'       => 'Teknologi Informasi',
                'publisher'      => 'Salemba Empat',
                'published_year' => 2021,
                'copies'         => ['TI-001-A', 'TI-001-B', 'TI-001-C'],
            ],
            [
                'title'          => 'Dasar-Dasar Pemrograman Web',
                'isbn'           => '978-602-1234-04-4',
                'author'         => 'Budi Raharjo',
                'category'       => 'Teknologi Informasi',
                'publisher'      => 'Informatika',
                'published_year' => 2022,
                'copies'         => ['TI-002-A', 'TI-002-B'],
            ],
            [
                'title'          => 'Pengantar Pariwisata',
                'isbn'           => '978-602-1234-05-5',
                'author'         => 'Happy Marpaung',
                'category'       => 'Pariwisata & Hospitality',
                'publisher'      => 'Alfabeta',
                'published_year' => 2018,
                'copies'         => ['PAR-001-A', 'PAR-001-B'],
            ],
            [
                'title'          => 'Ekonomi Mikro Teori & Aplikasi',
                'isbn'           => '978-602-1234-06-6',
                'author'         => 'Sadono Sukirno',
                'category'       => 'Ekonomi',
                'publisher'      => 'RajaGrafindo',
                'published_year' => 2020,
                'copies'         => ['EKO-001-A', 'EKO-001-B'],
            ],
            [
                'title'          => 'Kewirausahaan: Teori dan Praktik',
                'isbn'           => '978-602-1234-07-7',
                'author'         => 'Geoffrey Meredith',
                'category'       => 'Manajemen & Bisnis',
                'publisher'      => 'PPM',
                'published_year' => 2019,
                'copies'         => ['MNJ-002-A', 'MNJ-002-B', 'MNJ-002-C'],
            ],
            [
                'title'          => 'Biologi Sel dan Molekuler',
                'isbn'           => '978-602-1234-08-8',
                'author'         => 'Gerald Karp',
                'category'       => 'Sains & Biologi',
                'publisher'      => 'Erlangga',
                'published_year' => 2021,
                'copies'         => ['SBI-001-A', 'SBI-001-B'],
            ],
        ];

        foreach ($books as $data) {
            $category = Category::where('name', $data['category'])->first();
            if (!$category) continue;

            $book = Book::firstOrCreate(
                ['isbn' => $data['isbn']],
                [
                    'title'          => $data['title'],
                    'author'         => $data['author'],
                    'category_id'    => $category->id,
                    'publisher'      => $data['publisher'],
                    'published_year' => $data['published_year'],
                ]
            );

            foreach ($data['copies'] as $copyCode) {
                BookCopy::firstOrCreate(
                    ['copy_code' => $copyCode],
                    [
                        'book_id'   => $book->id,
                        'condition' => 'baik',
                        'status'    => 'tersedia',
                    ]
                );
            }
        }
    }
}
