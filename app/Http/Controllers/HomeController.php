<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        $counts = Product::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        // Nilai awal jika API cuaca gagal
        $suhu = null;
        $kecepatanAngin = null;

        try {
            $res = Http::timeout(10)
                ->withOptions([
                    'verify' => 'C:/laragon/etc/ssl/cacert.pem',
                ])
                ->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => -6.21,
                    'longitude' => 106.85,
                    'current' => 'temperature_2m,wind_speed_10m',
                ]);

            if ($res->successful()) {
                $suhu = $res->json('current.temperature_2m');
                $kecepatanAngin = $res->json('current.wind_speed_10m');
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mengambil data cuaca: ' . $e->getMessage());
        }

        return view('home', [
            'featured' => $featured,
            'counts' => $counts,
            'totalProducts' => Product::count(),
            'suhu' => $suhu,
            'kecepatanAngin' => $kecepatanAngin,
        ]);
    }
}

