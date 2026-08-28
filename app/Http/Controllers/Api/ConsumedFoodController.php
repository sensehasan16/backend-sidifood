<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ConsumedFood;
use App\Models\Food;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ConsumedFoodController extends Controller
{
    // GET /api/consumed?date=2026-06-30 — daftar makanan dikonsumsi user di tanggal tertentu
    public function index(Request $request)
    {
        $date = $request->filled('date')
            ? Carbon::parse($request->date)
            : Carbon::today();

        $items = ConsumedFood::where('user_id', $request->user()->id)
            ->whereDate('consumed_date', $date)
            ->orderByDesc('created_at')
            ->get();

        $total = [
            'calories'     => $items->sum('calories'),
            'carbohydrate' => $items->sum('carbohydrate'),
            'protein'      => $items->sum('protein'),
            'fat'          => $items->sum('fat'),
            'fiber'        => $items->sum('fiber'),
            'sugar'        => $items->sum('sugar'),
            'sodium'       => $items->sum('sodium'),
        ];

        return response()->json([
            'success' => true,
            'data'    => [
                'items' => $items,
                'total' => $total,
                'date'  => $date->format('Y-m-d'),
            ],
        ]);
    }

    // POST /api/consumed — tambah makanan yang dikonsumsi
    // Bisa dari food_id (pilih dari database) ATAU input manual (name + nutrisi)
    public function store(Request $request)
    {
        $request->validate([
            'food_id'       => 'nullable|exists:food,id',
            'name'          => 'required_without:food_id|string|max:100',
            'calories'      => 'required_without:food_id|numeric|min:0',
            'carbohydrate'  => 'nullable|numeric|min:0',
            'protein'       => 'nullable|numeric|min:0',
            'fat'           => 'nullable|numeric|min:0',
            'fiber'         => 'nullable|numeric|min:0',
            'sugar'         => 'nullable|numeric|min:0',
            'sodium'        => 'nullable|numeric|min:0',
            'consumed_date' => 'nullable|date',
        ], [
            'name.required_without'     => 'Nama makanan wajib diisi.',
            'calories.required_without' => 'Kalori wajib diisi.',
        ]);

        // Jika pilih dari database food, ambil data nutrisinya otomatis
        if ($request->filled('food_id')) {
            $food = Food::findOrFail($request->food_id);
            $data = [
                'user_id'      => $request->user()->id,
                'food_id'      => $food->id,
                'name'         => $food->name,
                'calories'     => $food->calories,
                'carbohydrate' => $food->carbohydrate,
                'protein'      => $food->protein,
                'fat'          => $food->fat,
                'fiber'        => $food->fiber,
                'sugar'        => $food->sugar,
                'sodium'       => $food->sodium,
            ];
        } else {
            // Input manual
            $data = [
                'user_id'      => $request->user()->id,
                'food_id'      => null,
                'name'         => $request->name,
                'calories'     => $request->calories,
                'carbohydrate' => $request->carbohydrate ?? 0,
                'protein'      => $request->protein ?? 0,
                'fat'          => $request->fat ?? 0,
                'fiber'        => $request->fiber ?? 0,
                'sugar'        => $request->sugar ?? 0,
                'sodium'       => $request->sodium ?? 0,
            ];
        }

        $data['consumed_date'] = $request->filled('consumed_date')
            ? $request->consumed_date
            : Carbon::today();

        $item = ConsumedFood::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Makanan berhasil ditambahkan!',
            'data'    => $item,
        ], 201);
    }

    // DELETE /api/consumed/{id}
    public function destroy(Request $request, $id)
    {
        $deleted = ConsumedFood::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->delete();

        if (! $deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil dihapus.',
        ]);
    }
}