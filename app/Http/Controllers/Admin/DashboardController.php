<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\SiteContent;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKarya = Karya::count();
        $totalLayanan = SiteContent::where('group', 'layanan')->where('key', 'like', '%_title')->count();
        $totalFaq = SiteContent::where('group', 'faq')->where('key', 'like', '%_q')->count();

        $karyaTerbaru = Karya::latest()->take(3)->get();

        return view('admin.dashboard', compact(
            'totalKarya',
            'totalLayanan',
            'totalFaq',
            'karyaTerbaru'
        ));
    }
}