<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class PesananController extends Controller
{
    private string $baseUrl =
        'https://emsifa.github.io/api-wilayah-indonesia/api';

    private function apiWilayah(string $url)
    {
        return Http::timeout(15)
            ->withOptions([
                'verify' => 'C:/laragon/etc/ssl/cacert.pem',
            ])
            ->get($url);
    }

    public function create()
    {
        $res = $this->apiWilayah(
            "{$this->baseUrl}/provinces.json"
        );

        $provinsi = $res->successful() ? $res->json() : [];

        return view('pesan', compact('provinsi'));
    }

    public function kota($idProvinsi)
    {
        $res = $this->apiWilayah(
            "{$this->baseUrl}/regencies/{$idProvinsi}.json"
        );

        return response()->json(
            $res->successful() ? $res->json() : []
        );
    }
}
