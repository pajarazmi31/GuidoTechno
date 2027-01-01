<?php

namespace Database\Seeders;

use App\Models\Karya;
use App\Models\SiteContent;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            // Hero
            ['group' => 'hero', 'key' => 'hero_title', 'value' => 'Menghadirkan Inovasi Digital, Membangun Solusi Masa Depan.'],
            ['group' => 'hero', 'key' => 'hero_description', 'value' => 'Kami menghadirkan solusi digital inovatif melalui pengembangan website, aplikasi, dan perangkat lunak yang dirancang sesuai kebutuhan untuk membantu bisnis berkembang di era digital.'],
            ['group' => 'hero', 'key' => 'hero_cta_text', 'value' => 'Konsultasi Gratis'],
            ['group' => 'hero', 'key' => 'hero_cta_link', 'value' => '#contact'],

            // Profile (Tentang, Visi & Misi)
            ['group' => 'profile', 'key' => 'about_subtitle', 'value' => 'Mengenal Guido Techno Lebih Dekat'],
            ['group' => 'profile', 'key' => 'about_description', 'value' => 'Guido Techno merupakan perusahaan teknologi informasi (software house) yang berfokus pada pengembangan perangkat lunak dan penyediaan solusi digital inovatif.'],
            ['group' => 'profile', 'key' => 'visi', 'value' => 'Menjadi software house terpercaya yang menghadirkan solusi teknologi inovatif dan berkualitas untuk menunjang transformasi digital di Indonesia.'],
            ['group' => 'profile', 'key' => 'misi_1', 'value' => 'Layanan Profesional'],
            ['group' => 'profile', 'key' => 'misi_2', 'value' => 'Tim Kompeten dan Inovatif'],
            ['group' => 'profile', 'key' => 'misi_3', 'value' => 'Solusi Digital Berkualitas'],
            ['group' => 'profile', 'key' => 'misi_4', 'value' => 'Kemitraan Strategis'],

            // Layanan
            ['group' => 'layanan', 'key' => 'layanan_1_title', 'value' => 'Web Development'],
            ['group' => 'layanan', 'key' => 'layanan_1_desc', 'value' => 'Pembuatan website company profile, toko online, aplikasi web custom, dan sistem informasi internal.'],
            ['group' => 'layanan', 'key' => 'layanan_2_title', 'value' => 'Konsultan Komputer'],
            ['group' => 'layanan', 'key' => 'layanan_2_desc', 'value' => 'Konsultasi pengadaan perangkat IT, instalasi jaringan, dan troubleshooting.'],
            ['group' => 'layanan', 'key' => 'layanan_3_title', 'value' => 'Loket Pembayaran Listrik'],
            ['group' => 'layanan', 'key' => 'layanan_3_desc', 'value' => 'Layanan pembelian token listrik prabayar dan pembayaran tagihan PLN pascabayar.'],
            ['group' => 'layanan', 'key' => 'layanan_4_title', 'value' => 'Penjualan ATK'],
            ['group' => 'layanan', 'key' => 'layanan_4_desc', 'value' => 'Menyediakan berbagai kebutuhan Alat Tulis Kantor untuk sekolah, kantor, dan pribadi.'],

            // FAQ
            ['group' => 'faq', 'key' => 'faq_1_q', 'value' => 'Berapa lama waktu pembuatan sebuah website?'],
            ['group' => 'faq', 'key' => 'faq_1_a', 'value' => 'Waktu pengerjaan bergantung pada kompleksitas fitur. Untuk landing page umumnya 1–2 minggu.'],
            ['group' => 'faq', 'key' => 'faq_2_q', 'value' => 'Apakah ada pendampingan atau garansi setelah website rilis?'],
            ['group' => 'faq', 'key' => 'faq_2_a', 'value' => 'Ya, kami tetap mendampingi setelah rilis dengan garansi perbaikan bug serta panduan penggunaan.'],

            // Kontak
            ['group' => 'kontak', 'key' => 'kontak_alamat', 'value' => 'Jl. Simpar Banjarwaru, Panjalu, Kec. Panjalu, Kabupaten Ciamis, Jawa Barat 46264'],
            ['group' => 'kontak', 'key' => 'kontak_telepon', 'value' => '+62 859-6261-7177'],
            ['group' => 'kontak', 'key' => 'kontak_email', 'value' => 'panimudigital@gmail.com'],
            ['group' => 'kontak', 'key' => 'kontak_jam', 'value' => 'Senin – Sabtu, 08:00 – 17:00 WIB'],
        ];

    }
}