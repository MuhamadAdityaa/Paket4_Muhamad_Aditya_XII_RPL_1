<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Buku;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bukus')->insert([
        [
            'judul' => 'Filosofi Teras',
            'penulis' => 'Henry Manampiring',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '2017-01-01',
            'stok' => 5,
        ],
        [
            'judul' => 'Atomic Habits',
            'penulis' => 'James Clear',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '2018-10-16',
            'stok' => 3,
        ],
        [
            'judul' => 'The Power of Now',
            'penulis' => 'Eckhart Tolle',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '1997-01-01',
            'stok' => 4,
        ],
        [
            'judul' => 'Sapiens: A Brief History of Humankind',
            'penulis' => 'Yuval Noah Harari',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '2011-01-01',
            'stok' => 2,
        ],
        [
            'judul' => 'The Subtle Art of Not Giving a F*ck',
            'penulis' => 'Mark Manson',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '2016-09-13',
            'stok' => 6,
        ],
        [
            'judul' => 'Thinking, Fast and Slow',
            'penulis' => 'Daniel Kahneman',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '2011-01-01',
            'stok' => 3,
        ],
        [
            'judul' => 'The 7 Habits of Highly Effective People',
            'penulis' => 'Stephen R. Covey',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '1989-01-01',
            'stok' => 4,
        ],
        [
            'judul' => 'Man’s Search for Meaning',
            'penulis' => 'Viktor E. Frankl',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '1946-01-01',
            'stok' => 5,
        ],
        [
            'judul' => 'The Alchemist',
            'penulis' => 'Paulo Coelho',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '1988-01-01',
            'stok' => 7,
        ],
        [
            'judul' => 'The Four Agreements',
            'penulis' => 'Don Miguel Ruiz',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '1997-01-01',
            'stok' => 4,
        ],
        [
            'judul' => 'The Art of War',
            'penulis' => 'Sun Tzu',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '500-01-01',
            'stok' => 3,
        ],
        [
            'judul' => 'The Lean Startup',
            'penulis' => 'Eric Ries',
            'penerbit' => 'Gramedia Pustaka Utama',
            'tahun_terbit' => '2011-01-01',
            'stok' => 5,
        ]
        ]);
    }
}
