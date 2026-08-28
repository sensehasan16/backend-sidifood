<?php

namespace Tests\Feature;

use App\Models\ConsumedFood;
use App\Models\Food;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FoodImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_requires_authentication()
    {
        $response = $this->postJson('/api/upload/food-image', []);

        $response->assertStatus(401);
    }

    public function test_upload_validates_image_field()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/upload/food-image', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['image']);
    }

    public function test_upload_validates_invalid_file_type()
    {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/upload/food-image', [
                'image' => $file,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['image']);
    }

    public function test_upload_food_image_successfully()
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $food = Food::create([
            'name'       => 'Nasi Goreng',
            'category'   => 'lauk',
            'is_healthy' => true,
            'calories'   => 250,
        ]);

        $file = UploadedFile::fake()->image('food.jpg', 600, 600);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/upload/food-image', [
                'image'      => $file,
                'product_id' => $food->id,
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['image_url'],
            ])
            ->assertJson([
                'success' => true,
                'message' => 'Foto berhasil diunggah',
            ]);

        $imageUrl = $response->json('data.image_url');
        $this->assertNotEmpty($imageUrl);

        // Verify database updated
        $food->refresh();
        $this->assertEquals($imageUrl, $food->image_url);

        // Verify storage file exists
        $path = str_replace(asset('storage/'), '', $imageUrl);
        Storage::disk('public')->assertExists($path);
    }

    public function test_upload_with_scan_id_updates_consumed_food()
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $consumed = ConsumedFood::create([
            'user_id'       => $user->id,
            'name'          => 'Apel',
            'calories'      => 50,
            'consumed_date' => now()->toDateString(),
        ]);

        $file = UploadedFile::fake()->image('apple.webp', 400, 400);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/upload/food-image', [
                'image'   => $file,
                'scan_id' => $consumed->id,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Foto berhasil diunggah',
            ]);

        $consumed->refresh();
        $this->assertNotEmpty($consumed->image_url);
    }
}
