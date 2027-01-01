<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use App\Models\SiteContent;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $contents = SiteContent::pluck('value', 'key')->toArray();

        $karyas = Karya::latest()->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->judul,
                'date' => $item->bulan_tahun,
                'desc' => $item->deskripsi,
                'img' => $item->gambar
                    ? (Str::startsWith($item->gambar, ['http://', 'https://'])
                        ? $item->gambar
                        : asset('storage/' . $item->gambar))
                    : 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80',
            ];
        })->values();

        $services = [
            [
                'num' => '01',
                'title' => $contents['layanan_1_title'] ?? 'Web Development',
                'desc' => $contents['layanan_1_desc'] ?? '',
                'img' => asset('assets/images/website.jpeg'),
            ],
            [
                'num' => '02',
                'title' => $contents['layanan_2_title'] ?? 'Konsultan Komputer',
                'desc' => $contents['layanan_2_desc'] ?? '',
                'img' => asset('assets/images/komputer.jpeg'),
            ],
            [
                'num' => '03',
                'title' => $contents['layanan_3_title'] ?? 'Loket Pembayaran Listrik',
                'desc' => $contents['layanan_3_desc'] ?? '',
                'img' => asset('assets/images/listrik.jpeg'),
            ],
            [
                'num' => '04',
                'title' => $contents['layanan_4_title'] ?? 'Penjualan ATK',
                'desc' => $contents['layanan_4_desc'] ?? '',
                'img' => asset('assets/images/atk.jpeg'),
            ],
        ];

        $faqs = [];
        for ($i = 1; $i <= 10; $i++) {
            if (!empty($contents["faq_{$i}_q"])) {
                $faqs[] = [
                    'q' => $contents["faq_{$i}_q"],
                    'a' => $contents["faq_{$i}_a"] ?? '',
                ];
            }
        }

        return view('index', compact('contents', 'karyas', 'services', 'faqs'));
    }
}