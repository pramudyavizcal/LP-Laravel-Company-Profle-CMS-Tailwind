<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title_id' => 'Pengembangan Website',
                'title_en' => 'Web Development',
                'description_id' => 'Kami membangun website modern, responsif, dan berkinerja tinggi yang disesuaikan dengan kebutuhan bisnis Anda.',
                'description_en' => 'We build modern, responsive, and high-performance websites tailored to your business needs.',
                'icon' => 'fa-solid fa-code',
                'order' => 1,
            ],
            [
                'title_id' => 'Aplikasi Mobile',
                'title_en' => 'Mobile Applications',
                'description_id' => 'Solusi aplikasi mobile iOS dan Android yang intuitif untuk menjangkau pelanggan Anda di mana saja.',
                'description_en' => 'Intuitive iOS and Android mobile app solutions to reach your customers anywhere.',
                'icon' => 'fa-solid fa-mobile-screen',
                'order' => 2,
            ],
            [
                'title_id' => 'Pemasaran Digital',
                'title_en' => 'Digital Marketing',
                'description_id' => 'Strategi pemasaran berbasis data untuk meningkatkan visibilitas online dan konversi penjualan.',
                'description_en' => 'Data-driven marketing strategies to increase online visibility and sales conversions.',
                'icon' => 'fa-solid fa-chart-line',
                'order' => 3,
            ],
            [
                'title_id' => 'Desain UI/UX',
                'title_en' => 'UI/UX Design',
                'description_id' => 'Menciptakan pengalaman pengguna yang menarik dan desain antarmuka yang estetis.',
                'description_en' => 'Creating engaging user experiences and aesthetic interface designs.',
                'icon' => 'fa-solid fa-paintbrush',
                'order' => 4,
            ],
            [
                'title_id' => 'Konsultasi IT',
                'title_en' => 'IT Consulting',
                'description_id' => 'Saran ahli untuk mengoptimalkan infrastruktur teknologi dan proses bisnis Anda.',
                'description_en' => 'Expert advice to optimize your technology infrastructure and business processes.',
                'icon' => 'fa-solid fa-handshake',
                'order' => 5,
            ],
            [
                'title_id' => 'Cloud Solutions',
                'title_en' => 'Cloud Solutions',
                'description_id' => 'Implementasi layanan cloud yang aman dan scalable untuk efisiensi operasional.',
                'description_en' => 'Secure and scalable cloud service implementation for operational efficiency.',
                'icon' => 'fa-solid fa-cloud',
                'order' => 6,
            ],
        ];

        foreach ($services as $service) {
            \App\Models\Service::create($service);
        }
    }
}
