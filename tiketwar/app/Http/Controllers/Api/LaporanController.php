<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;

class LaporanController extends Controller
{
     public function index(): JsonResponse
    {
        $jumlahPesanan = Pesanan::count();

        $totalPendapatan = Pesanan::where('status', Pesanan::LUNAS)
            ->sum('total');

        $perStatus = Pesanan::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return response()->json([
            'data' => [
                'jumlah_pesanan' => $jumlahPesanan,
                'total_pendapatan' => (int) $totalPendapatan,
                'per_status' => [
                    Pesanan::MENUNGGU_BAYAR => (int) $perStatus->get(
                        Pesanan::MENUNGGU_BAYAR, 0
                    ),
                    Pesanan::LUNAS => (int) $perStatus->get(
                        Pesanan::LUNAS, 0
                    ),
                    Pesanan::BATAL => (int) $perStatus->get(
                        Pesanan::BATAL, 0
                    ),
                ],
            ],
        ]);
    }
}
