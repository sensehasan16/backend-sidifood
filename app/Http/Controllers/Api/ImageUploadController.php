<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ConsumedFood;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageUploadController extends Controller
{
    /**
     * POST /api/upload/food-image
     * Upload food image and update image_url in product/scan table if product_id or scan_id provided.
     */
    public function uploadFoodImage(Request $request)
    {
        $request->validate([
            'image'      => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
            'product_id' => 'nullable|integer',
            'food_id'    => 'nullable|integer',
            'scan_id'    => 'nullable|integer',
        ]);

        $file = $request->file('image');

        // Simpan file ke storage/app/public/food-images/
        $path = $file->store('food-images', 'public');

        // URL publik hasil upload
        $imageUrl = asset(Storage::url($path));

        // Update kolom image_url pada tabel produk/scan terkait jika ID diberikan
        $productId = $request->input('product_id') ?? $request->input('food_id');
        if ($productId) {
            $food = Food::find($productId);
            if ($food) {
                $food->image_url = $imageUrl;
                $food->save();
            }
        }

        $scanId = $request->input('scan_id');
        if ($scanId) {
            $consumed = ConsumedFood::find($scanId);
            if ($consumed) {
                $consumed->image_url = $imageUrl;
                $consumed->save();
            } else {
                $food = Food::find($scanId);
                if ($food && !$productId) {
                    $food->image_url = $imageUrl;
                    $food->save();
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil diunggah',
            'data'    => [
                'image_url' => $imageUrl,
            ],
        ], 200);
    }
}
