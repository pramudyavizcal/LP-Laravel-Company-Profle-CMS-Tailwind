<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            [
                'title_id' => 'Solusi Digital Masa Depan',
                'title_en' => 'Future Digital Solutions',
                'subtitle_id' => 'Transformasi bisnis Anda dengan teknologi terkini dan strategi inovatif.',
                'subtitle_en' => 'Transform your business with cutting-edge technology and innovative strategies.',
                'image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1920&q=80',
                'button_text_id' => 'Mulai Sekarang',
                'button_text_en' => 'Get Started',
                'button_link' => '#contact',
                'order' => 1,
            ],
            [
                'title_id' => 'Kreativitas Tanpa Batas',
                'title_en' => 'Limitless Creativity',
                'subtitle_id' => 'Desain modern yang memukau untuk meningkatkan identitas brand Anda.',
                'subtitle_en' => 'Stunning modern design to elevate your brand identity.',
                'image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1920&q=80',
                'button_text_id' => 'Lihat Portfolio',
                'button_text_en' => 'View Portfolio',
                'button_link' => '#portfolio',
                'order' => 2,
            ],
            [
                'title_id' => 'Tim Ahli Profesional',
                'title_en' => 'Professional Expert Team',
                'subtitle_id' => 'Didukung oleh talenta terbaik yang siap mewujudkan visi Anda.',
                'subtitle_en' => 'Supported by the best talents ready to realize your vision.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1920&q=80',
                'button_text_id' => 'Tentang Kami',
                'button_text_en' => 'About Us',
                'button_link' => '#about',
                'order' => 3,
            ],
        ];

        foreach ($banners as $banner) {
            \App\Models\Banner::create($banner);
        }
    }
}
