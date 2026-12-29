<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SertifikatSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = $request->query('q');

        if (! is_string($query) || mb_strlen(trim($query)) < 3) {
            return response()->json([
                'message' => 'Masukkan minimal 3 huruf untuk mencari.',
            ], 422);
        }

        $sertifikat = Sertifikat::query()
            ->terbit()
            ->where('nama_kegiatan', 'like', '%'.trim($query).'%')
            ->limit(20)
            ->get(['nama_kegiatan', 'link_drive']);

        return response()->json(['data' => $sertifikat]);
    }
}
