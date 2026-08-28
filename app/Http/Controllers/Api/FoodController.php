<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    // GET /api/foods — semua makanan (bisa filter pakai ?search=&category=&healthy=)
    public function index(Request $request)
    {
        $query = Food::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('healthy')) {
            $query->where('is_healthy', $request->healthy == '1');
        }

        $foods = $query->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data'    => $foods,
        ]);
    }

    // GET /api/foods/barcode/{code} — cari makanan berdasarkan barcode
    public function findByBarcode($code)
    {
        $food = Food::where('barcode', $code)->first();

        if (! $food) {
            return response()->json([
                'success' => false,
                'message' => 'Produk dengan barcode ini tidak ditemukan di database.',
            ], 404);
        }

        return response()->json(['success' => true, 'data' => $food]);
    }

    // GET /api/foods/{id} — detail satu makanan
    public function show($id)
    {
        $food = Food::find($id);
        if (! $food) {
            return response()->json(['success' => false, 'message' => 'Makanan tidak ditemukan.'], 404);
        }
        return response()->json(['success' => true, 'data' => $food]);
    }

    // POST /api/foods — tambah makanan baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'barcode'      => 'nullable|string|max:100|unique:food,barcode',
            'category'     => 'required|string|max:100',
            'is_healthy'   => 'nullable|boolean',
            'calories'     => 'required|numeric|min:0',
            'carbohydrate' => 'nullable|numeric|min:0',
            'protein'      => 'nullable|numeric|min:0',
            'fat'          => 'nullable|numeric|min:0',
            'fiber'        => 'nullable|numeric|min:0',
            'sugar'        => 'nullable|numeric|min:0',
            'sodium'       => 'nullable|numeric|min:0',
            'vitamins'     => 'nullable|string|max:255',
            'minerals'     => 'nullable|string|max:255',
            'notes'        => 'nullable|string',
            'image_url'    => 'nullable|url|max:500',
        ]);

        if (!isset($validated['is_healthy'])) {
            $validated['is_healthy'] = (($validated['calories'] ?? 0) <= 300 && ($validated['sugar'] ?? 0) <= 15);
        }

        $food = Food::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Makanan berhasil ditambahkan ke database!',
            'data'    => $food,
        ], 201);
    }

    // POST /api/foods/compare — bandingkan 2 makanan
    public function compare(Request $request)
    {
        $request->validate([
            'food1_id' => 'required|exists:food,id',
            'food2_id' => 'required|exists:food,id',
        ]);

        $food1 = Food::find($request->food1_id);
        $food2 = Food::find($request->food2_id);

        // Hitung selisih dan persentase per nutrisi
        $nutrients = ['calories', 'carbohydrate', 'protein', 'fat', 'fiber', 'sugar', 'sodium'];
        $comparison = [];

        foreach ($nutrients as $key) {
            $val1 = (float) $food1->$key;
            $val2 = (float) $food2->$key;
            $diff = $val2 - $val1;
            $pct  = $val1 > 0 ? round(($diff / $val1) * 100, 1) : 0;

            $comparison[$key] = [
                'food1'      => $val1,
                'food2'      => $val2,
                'difference' => round($diff, 1),
                'percentage' => $pct,
                'better'     => $this->isBetter($key, $val1, $val2),
            ];
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'food1'      => $food1,
                'food2'      => $food2,
                'comparison' => $comparison,
            ],
        ]);
    }

    // Tentukan mana yang lebih baik untuk tiap nutrisi
    private function isBetter(string $nutrient, float $val1, float $val2): string
    {
        $lowerIsBetter = ['calories', 'fat', 'sugar', 'sodium'];
        $higherIsBetter = ['protein', 'fiber'];

        if (in_array($nutrient, $lowerIsBetter)) {
            if ($val1 < $val2) return 'food1';
            if ($val2 < $val1) return 'food2';
        }
        if (in_array($nutrient, $higherIsBetter)) {
            if ($val1 > $val2) return 'food1';
            if ($val2 > $val1) return 'food2';
        }
        return 'equal';
    }
}