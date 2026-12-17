<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_active_products(): void
    {
        Category::create(['name' => 'Jersey', 'slug' => 'jersey']);
        $active = Product::create([
            'name' => 'Jersey Running Aero',
            'slug' => 'jersey-running-aero',
            'price' => 249000,
            'stock' => 10,
            'is_active' => true,
        ]);
        Product::create([
            'name' => 'Hidden Product',
            'slug' => 'hidden-product',
            'price' => 1000,
            'stock' => 10,
            'is_active' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee($active->name)
            ->assertDontSee('Hidden Product');
    }

    public function test_inactive_product_returns_404(): void
    {
        $product = Product::create([
            'name' => 'Hidden',
            'slug' => 'hidden-product',
            'price' => 1000,
            'stock' => 10,
            'is_active' => false,
        ]);

        $this->get("/products/{$product->slug}")->assertNotFound();
    }

    public function test_cart_add_update_and_remove(): void
    {
        $product = Product::create([
            'name' => 'Kaos Kaki Blister Guard',
            'slug' => 'kaos-kaki-blister-guard',
            'price' => 59000,
            'stock' => 40,
            'is_active' => true,
        ]);

        $this->post("/cart/{$product->slug}", ['quantity' => 2])->assertRedirect();
        $this->get('/cart')
            ->assertOk()
            ->assertSee('Kaos Kaki Blister Guard')
            ->assertSee('118.000');

        $this->patch("/cart/{$product->slug}", ['quantity' => 3])->assertRedirect();
        $this->get('/cart')->assertSee('177.000');

        $this->delete("/cart/{$product->slug}")->assertRedirect();
        $this->get('/cart')->assertDontSee('Kaos Kaki Blister Guard');
    }

    public function test_quantity_cannot_exceed_stock(): void
    {
        $product = Product::create([
            'name' => 'Topi Run Shield',
            'slug' => 'topi-run-shield',
            'price' => 129000,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->post("/cart/{$product->slug}", ['quantity' => 99]);

        $this->get('/cart')->assertSee('value="3"', false);
    }

    public function test_cart_keeps_separate_lines_for_different_sizes(): void
    {
        $m = Size::create(['name' => 'M']);
        $l = Size::create(['name' => 'L']);

        $product = Product::create([
            'name' => 'Jersey Running Aero',
            'slug' => 'jersey-running-aero',
            'price' => 249000,
            'stock' => 20,
            'is_active' => true,
        ]);

        $product->sizes()->attach([
            $m->id => ['stock' => 10],
            $l->id => ['stock' => 10],
        ]);

        $this->post("/cart/{$product->slug}", ['quantity' => 1, 'size' => 'M']);
        $this->post("/cart/{$product->slug}", ['quantity' => 2, 'size' => 'L']);

        $this->get('/cart')
            ->assertOk()
            ->assertSee('Ukuran M')
            ->assertSee('Ukuran L')
            ->assertSee('747.000');

        $this->delete("/cart/{$product->slug}", ['size' => 'M'])->assertRedirect();

        $this->get('/cart')
            ->assertDontSee('Ukuran M')
            ->assertSee('Ukuran L')
            ->assertSee('498.000');
    }

    public function test_cart_caps_quantity_by_per_size_stock(): void
    {
        $s = Size::create(['name' => 'S']);

        $product = Product::create([
            'name' => 'Singlet Race Day',
            'slug' => 'singlet-race-day',
            'price' => 199000,
            'stock' => 3,
            'is_active' => true,
        ]);

        $product->sizes()->attach([$s->id => ['stock' => 3]]);

        $this->post("/cart/{$product->slug}", ['quantity' => 99, 'size' => 'S']);

        $this->get('/cart')->assertSee('value="3"', false);
    }

    public function test_cart_page_shows_per_size_stock_max(): void
    {
        $m = Size::create(['name' => 'M']);
        $l = Size::create(['name' => 'L']);

        $product = Product::create([
            'name' => 'Jersey Marathon Race',
            'slug' => 'jersey-marathon-race',
            'price' => 229000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $product->sizes()->attach([
            $m->id => ['stock' => 2],
            $l->id => ['stock' => 13],
        ]);

        $this->post("/cart/{$product->slug}", ['quantity' => 1, 'size' => 'M']);

        $this->get('/cart')
            ->assertOk()
            ->assertSee('max="2"', false)
            ->assertSee('Sisa stok: 2');
    }

    public function test_home_page_shows_new_products_section(): void
    {
        Product::create([
            'name' => 'Produk Lama',
            'slug' => 'produk-lama',
            'price' => 1000,
            'stock' => 5,
            'is_active' => true,
        ]);
        $newest = Product::create([
            'name' => 'Produk Terbaru',
            'slug' => 'produk-terbaru',
            'price' => 2000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('PRODUK BARU')
            ->assertSee($newest->name);
    }
}
