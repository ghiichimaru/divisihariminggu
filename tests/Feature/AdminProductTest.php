<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Size;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set('admin.username', 'admin');
        Setting::set('admin.password', bcrypt('admin123'));
    }

    private function loginAsAdmin(): void
    {
        $this->post(route('admin.authenticate'), [
            'username' => 'admin',
            'password' => 'admin123',
        ]);
    }

    public function test_admin_can_create_product(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.products.store'), [
            'name' => 'Rompi Refleksi',
            'price' => 149000,
            'stock' => 12,
            'description' => 'Rompi dengan reflektor untuk lari malam.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Rompi Refleksi',
            'slug' => 'rompi-refleksi',
            'price' => 149000,
            'stock' => 12,
            'is_active' => 1,
        ]);
    }

    public function test_admin_can_update_product(): void
    {
        $product = Product::create([
            'name' => 'Topi Run Shield',
            'slug' => 'topi-run-shield',
            'price' => 129000,
            'stock' => 20,
            'is_active' => true,
        ]);

        $this->loginAsAdmin();

        $this->put(route('admin.products.update', $product), [
            'name' => 'Topi Run Shield Pro',
            'slug' => 'topi-run-shield-pro',
            'price' => 139000,
            'stock' => 15,
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Topi Run Shield Pro',
            'slug' => 'topi-run-shield-pro',
            'price' => 139000,
            'stock' => 15,
        ]);
    }

    public function test_admin_can_deactivate_and_delete_product(): void
    {
        $product = Product::create([
            'name' => 'Botol Soft Flask',
            'slug' => 'botol-soft-flask',
            'price' => 85000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->loginAsAdmin();

        $this->put(route('admin.products.update', $product), [
            'name' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertFalse($product->fresh()->is_active);

        $this->delete(route('admin.products.destroy', $product))->assertRedirect();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_manage_categories(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.categories.store'), ['name' => 'Sweater Lari'])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['name' => 'Sweater Lari', 'slug' => 'sweater-lari']);

        $category = Category::where('slug', 'sweater-lari')->first();

        $this->put(route('admin.categories.update', $category), ['name' => 'Sweater'])
            ->assertRedirect();

        $category->refresh();

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'sweater']);

        $this->delete(route('admin.categories.destroy', $category))->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_product_slug_must_be_unique(): void
    {
        Product::create([
            'name' => 'Topi Run Shield',
            'slug' => 'topi-run-shield',
            'price' => 129000,
            'stock' => 20,
            'is_active' => true,
        ]);

        $this->loginAsAdmin();

        $this->post(route('admin.products.store'), [
            'name' => 'Topi Lari',
            'slug' => 'topi-run-shield',
            'price' => 100000,
            'stock' => 5,
        ])->assertSessionHasErrors('slug');
    }

    public function test_admin_can_manage_sizes(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.sizes.store'), ['name' => 'XXXL'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertDatabaseHas('sizes', ['name' => 'XXXL']);

        $size = Size::where('name', 'XXXL')->first();

        $this->put(route('admin.sizes.update', $size), ['name' => '3XL'])->assertRedirect();

        $this->assertDatabaseHas('sizes', ['id' => $size->id, 'name' => '3XL']);

        $this->delete(route('admin.sizes.destroy', $size))->assertRedirect();

        $this->assertDatabaseMissing('sizes', ['id' => $size->id]);
    }

    public function test_admin_can_attach_sizes_to_product_with_stock(): void
    {
        $s = Size::create(['name' => 'S']);
        $l = Size::create(['name' => 'L']);

        $this->loginAsAdmin();

        $this->post(route('admin.products.store'), [
            'name' => 'Rompi Refleksi',
            'price' => 149000,
            'stock' => 12,
            'sizes' => [$s->id, $l->id],
            'size_stock' => [$s->id => 5, $l->id => 7],
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'rompi-refleksi')->first();

        $this->assertSame(2, $product->sizes()->count());
        $this->assertSame(5, $product->sizes()->whereKey($s->id)->first()->pivot->stock);
        $this->assertSame(7, $product->sizes()->whereKey($l->id)->first()->pivot->stock);
        $this->assertSame(12, $product->fresh()->stock);
    }

    public function test_admin_can_upload_multiple_product_photos(): void
    {
        Storage::fake('products');

        $this->loginAsAdmin();

        $this->post(route('admin.products.store'), [
            'name' => 'Jaket Running Wind',
            'price' => 349000,
            'stock' => 10,
            'photos' => [
                UploadedFile::fake()->image('depan.jpg'),
                UploadedFile::fake()->image('belakang.jpg'),
            ],
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'jaket-running-wind')->first();

        $this->assertSame(2, $product->images()->count());
        $this->assertSame(2, count(Storage::disk('products')->allFiles()));
        $this->assertNotNull($product->coverImageUrl());
    }

    public function test_admin_can_delete_product_photo(): void
    {
        Storage::fake('products');

        $product = Product::create([
            'name' => 'Jaket Running Wind',
            'slug' => 'jaket-running-wind',
            'price' => 349000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $photo = $product->images()->create([
            'path' => 'foto-lama.jpg',
            'sort_order' => 0,
        ]);

        Storage::disk('products')->put('foto-lama.jpg', 'dummy');

        $this->loginAsAdmin();

        $this->put(route('admin.products.update', $product), [
            'name' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
            'delete_photos' => [$photo->id],
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('product_images', ['id' => $photo->id]);
        $this->assertFalse(Storage::disk('products')->exists('foto-lama.jpg'));
    }
}
