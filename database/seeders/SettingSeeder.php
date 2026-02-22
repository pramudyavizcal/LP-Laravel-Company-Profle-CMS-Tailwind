<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_title', 'value_id' => 'Company Profile', 'value_en' => 'Company Profile', 'group' => 'general'],
            ['key' => 'site_logo', 'value_id' => 'logo.png', 'group' => 'general', 'type' => 'image'],
            ['key' => 'footer_description', 'value_id' => 'Membangun solusi teknologi definitif untuk memberdayakan pertumbuhan bisnis dan perjalanan transformasi digital Anda.', 'value_en' => 'Building definitive technology solutions to empower your business growth and digital transformation journey.', 'group' => 'general', 'type' => 'textarea'],

            // Contact
            ['key' => 'company_name', 'value_id' => 'PT. Teknologi Masa Depan', 'value_en' => 'Future Tech Corp', 'group' => 'contact'],
            ['key' => 'company_address', 'value_id' => 'Jl. Jendral Sudirman No. 123, Jakarta Selatan, Indonesia', 'value_en' => 'Jl. Jendral Sudirman No. 123, South Jakarta, Indonesia', 'group' => 'contact'],
            ['key' => 'company_email', 'value_id' => 'info@companyprofile.com', 'group' => 'contact'],
            ['key' => 'company_phone', 'value_id' => '+62 21 1234 5678', 'group' => 'contact'],

            // Social Media
            ['key' => 'social_facebook', 'value_id' => 'https://facebook.com', 'group' => 'social'],
            ['key' => 'social_instagram', 'value_id' => 'https://instagram.com', 'group' => 'social'],
            ['key' => 'social_linkedin', 'value_id' => 'https://linkedin.com', 'group' => 'social'],
            ['key' => 'social_twitter', 'value_id' => 'https://twitter.com', 'group' => 'social'],

            // About Us
            ['key' => 'about_title', 'value_id' => 'Tentang Kami', 'value_en' => 'About Us', 'group' => 'about'],
            ['key' => 'about_image', 'value_id' => 'about.jpg', 'group' => 'about', 'type' => 'image'],
            [
                'key' => 'about_text',
                'value_id' => '<p class="mb-4">Kami adalah perusahaan berorientasi masa depan yang berdedikasi untuk menyediakan solusi terbaik bagi bisnis modern. Dengan pengalaman bertahun-tahun dan tim profesional yang bersemangat, kami membantu Anda menavigasi lanskap digital dengan percaya diri.</p><p>Misi kami adalah memberdayakan organisasi melalui teknologi inovatif dan strategi kreatif. Kami percaya dalam membangun hubungan jangka panjang berdasarkan kepercayaan, kualitas, dan hasil.</p>',
                'value_en' => '<p class="mb-4">We are a forward-thinking company dedicated to providing top-notch solutions for modern businesses. With years of experience and a team of passionate professionals, we help you navigate the digital landscape with confidence.</p><p>Our mission is to empower organizations through innovative technology and creative strategy. We believe in building lasting relationships based on trust, quality, and results.</p>',
                'group' => 'about',
                'type' => 'textarea'
            ],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
