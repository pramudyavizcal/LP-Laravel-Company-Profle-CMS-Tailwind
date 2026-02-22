<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title_id' => 'Tren Teknologi Web di Tahun 2024',
                'title_en' => 'Web Technology Trends in 2024',
                'slug_id' => 'tren-teknologi-web-2024',
                'slug_en' => 'web-technology-trends-2024',
                'excerpt_id' => 'Mengeksplorasi perkembangan terbaru dalam dunia pengembangan web yang akan mendominasi tahun ini.',
                'excerpt_en' => 'Exploring the latest developments in web development that will dominate this year.',
                'content_id' => '<p>Dunia teknologi terus berkembang dengan sangat cepat. Di tahun 2024, kita melihat pergeseran besar menuju teknologi yang lebih cerdas dan efisien.</p><p>Salah satu tren terbesar adalah penggunaan AI dalam pengembangan web...</p>',
                'content_en' => '<p>The tech world is evolving rapidly. In 2024, we see a major shift towards smarter and more efficient technologies.</p><p>One of the biggest trends is the use of AI in web development...</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80',
                'author' => 'Admin',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title_id' => 'Pentingnya Transformasi Digital',
                'title_en' => 'The Importance of Digital Transformation',
                'slug_id' => 'pentingnya-transformasi-digital',
                'slug_en' => 'importance-of-digital-transformation',
                'excerpt_id' => 'Mengapa bisnis perlu beradaptasi dengan era digital untuk tetap kompetitif di pasar global.',
                'excerpt_en' => 'Why businesses need to adapt to the digital era to remain competitive in the global market.',
                'content_id' => '<p>Transformasi digital bukan lagi pilihan, melainkan keharusan. Bisnis yang gagal beradaptasi akan tertinggal.</p><p>Langkah pertama adalah memahami bahwa digitalisasi bukan hanya tentang teknologi, tapi juga budaya kerja...</p>',
                'content_en' => '<p>Digital transformation is no longer an option, but a necessity. Businesses that fail to adapt will be left behind.</p><p>The first step is understanding that digitalization is not just about technology, but also work culture...</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1519389950476-cca58ebb4193?auto=format&fit=crop&w=800&q=80',
                'author' => 'Admin',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title_id' => 'Tips Memilih Jasa Pembuatan Website',
                'title_en' => 'Tips for Choosing Web Development Services',
                'slug_id' => 'tips-memilih-jasa-website',
                'slug_en' => 'tips-choosing-web-development',
                'excerpt_id' => 'Panduan lengkap untuk menemukan partner teknologi yang tepat untuk proyek Anda.',
                'excerpt_en' => 'A complete guide to finding the right technology partner for your project.',
                'content_id' => '<p>Memilih developer yang tepat bisa menjadi tantangan. Ada banyak faktor yang perlu dipertimbangkan mulai dari portofolio hingga biaya.</p><p>Pastikan Anda melihat track record dan testimoni klien sebelumnya...</p>',
                'content_en' => '<p>Choosing the right developer can be challenging. There are many factors to consider from portfolio to cost.</p><p>Make sure you look at their track record and previous client testimonials...</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=800&q=80',
                'author' => 'Admin',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
        ];

        foreach ($posts as $post) {
            \App\Models\Post::create($post);
        }
    }
}
