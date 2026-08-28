<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Food;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // GET /api/favorites — daftar favorit user
    public function index(Request $request)
    {
        $favorites = Favorite::where('user_id', $request->user()->id)
            ->with('food')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($f) => [
                'id'         => $f->id,
                'food'       => $f->food,
                'saved_at'   => $f->created_at->format('d M, H:i'),
            ]);

        return response()->json(['success' => true, 'data' => $favorites]);
    }

    // POST /api/favorites — tambah favorit
    public function store(Request $request)
    {
        $request->validate(['food_id' => 'required|exists:food,id']);

        $exists = Favorite::where('user_id', $request->user()->id)
            ->where('food_id', $request->food_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Sudah ada di favorit.',
            ], 409);
        }

        $favorite = Favorite::create([
            'user_id' => $request->user()->id,
            'food_id' => $request->food_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil ditambahkan ke favorit!',
            'data'    => $favorite,
        ], 201);
    }

    // DELETE /api/favorites/{food_id} — hapus favorit
    public function destroy(Request $request, $foodId)
    {
        $deleted = Favorite::where('user_id', $request->user()->id)
            ->where('food_id', $foodId)
            ->delete();

        if (! $deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil dihapus dari favorit.',
        ]);
    }

    // GET /api/favorites/check/{food_id} — cek apakah sudah difavorit
    public function check(Request $request, $foodId)
    {
        $isFav = Favorite::where('user_id', $request->user()->id)
            ->where('food_id', $foodId)
            ->exists();

        return response()->json(['success' => true, 'is_favorite' => $isFav]);
    }
}