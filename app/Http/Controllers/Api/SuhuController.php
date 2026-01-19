<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuhuAir;

class SuhuController extends Controller
{
    // ESP → API
    public function store(Request $request)
    {
         // CEK API KEY
        if ($request->header('X-API-KEY') !== env('API_KEY')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $request->validate([
            'suhu' => 'required|numeric'
        ]);

        SuhuAir::create([
            'suhu' => $request->suhu
        ]);

        return response()->json([
            'status' => 'ok'
        ]);
    }

    // App → API
    public function latest(Request $request)
    {
         // CEK API KEY
        if ($request->header('X-API-KEY') !== env('API_KEY')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return SuhuAir::latest()->first();
    }

    public function history(Request $request)
    {
        // limit default 50 data
        $limit = $request->get('limit', 50);

        // filter tanggal (opsional)
        $query = SuhuAir::query();

        if ($request->has('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $data = $query
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($item) {
                return [
                    'suhu' => $item->suhu,
                    'waktu' => $item->created_at->format('Y-m-d H:i:s')
                ];
            });

        return response()->json($data);
    }

}
