<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class Cart
{
    public const SESSION_KEY = 'cart.items';

    public function items(): Collection
    {
        $items = collect();

        foreach (session()->get(self::SESSION_KEY, []) as $key => $entry) {
            $product = Product::find($entry['product_id']);

            if ($product === null || ! $product->is_active) {
                $this->removeById($key);

                continue;
            }

            $items->push([
                'product' => $product,
                'quantity' => $entry['quantity'],
                'size' => $entry['size'] ?? null,
                'size_id' => $entry['size_id'] ?? null,
            ]);
        }

        return $items;
    }

    public function add(Product $product, int $quantity, ?string $size = null): void
    {
        $quantity = max(1, $quantity);
        $current = session()->get(self::SESSION_KEY, []);
        $key = $this->key($product, $size);
        $entry = $current[$key] ?? [
            'product_id' => $product->id,
            'size' => $size,
            'size_id' => $size ? $product->sizes()->where('sizes.name', $size)->value('id') : null,
            'quantity' => 0,
        ];
        $entry['quantity'] = min($this->maxFor($product, $size), $entry['quantity'] + $quantity);
        $current[$key] = $entry;

        if ($entry['quantity'] < 1) {
            unset($current[$key]);
        }

        session()->put(self::SESSION_KEY, $current);
    }

    public function update(Product $product, int $quantity, ?string $size = null): void
    {
        if ($quantity < 1) {
            $this->remove($product, $size);

            return;
        }

        $current = session()->get(self::SESSION_KEY, []);
        $key = $this->key($product, $size);
        $entry = [
            'product_id' => $product->id,
            'size' => $size,
            'size_id' => $size ? $product->sizes()->where('sizes.name', $size)->value('id') : null,
            'quantity' => min($this->maxFor($product, $size), $quantity),
        ];

        if ($entry['quantity'] < 1) {
            unset($current[$key]);
        } else {
            $current[$key] = $entry;
        }

        session()->put(self::SESSION_KEY, $current);
    }

    public function remove(Product $product, ?string $size = null): void
    {
        $this->removeById($this->key($product, $size));
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum(array_column(session()->get(self::SESSION_KEY, []), 'quantity'));
    }

    public function total(): int
    {
        return $this->items()->sum(fn (array $item) => $item['product']->price * $item['quantity']);
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    private function key(Product $product, ?string $size): string
    {
        return $product->id.':'.($size ?? '');
    }

    private function maxFor(Product $product, ?string $size): int
    {
        return $size !== null ? $product->stockForSizeName($size) : $product->stock;
    }

    private function removeById(string $key): void
    {
        $current = session()->get(self::SESSION_KEY, []);
        unset($current[$key]);
        session()->put(self::SESSION_KEY, $current);
    }
}
