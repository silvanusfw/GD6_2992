<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KonserResource;
use App\Models\Konser;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class KonserController extends Controller
{
    Public function index(Request $request): AnonymousResourceCollection
    {
        
        $kota = $request->query('kota');

        $daftarKonser = Konser::with('promotor')
                        ->when($kota, fn ($q, $nilai) => $q->where('kota', $nilai))
                        ->get();

        return KonserResource::collection($daftarKonser);
    }
    
    public function show(Konser $konser): KonserResource
    {
        return new KonserResource($konser->load('promotor'));
    }

    private function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'sisa' => ['required', 'integer', 'min:0'],
            'tanggal' => ['required', 'date'],
            'promotor_id' => ['required', 'integer', 'exists:App\Models\Promotor,id'],
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        $konser = Konser::create($data);

        return (new KonserResource($konser))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Konser $konser)
    {
        $data = $request->validate($this->aturan());

        $konser->update($data);

        return new KonserResource($konser);
    }

    public function destroy(Konser $konser)
    {
        $memilikiPesanan = Pesanan::where('konser_id', $konser->id)
            ->exists();

        if ($memilikiPesanan) {
            return response()->json([
                'message' => 'Konser tidak dapat dihapus karena sudah memiliki pesanan.',
            ], 409);
        }

        $konser->delete();

        return response()->noContent();
    }
}
