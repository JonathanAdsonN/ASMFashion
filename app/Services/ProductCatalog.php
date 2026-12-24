<?php

namespace App\Services;

use App\Enums\ProductCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ProductCatalog
{
    public function filter(?ProductCategory $category, string $search): Collection
    {
        return collect(config('products'))
            ->when($category, fn (Collection $products) => $products->where('category', $category->value))
            ->when($search !== '', fn (Collection $products) => $products->filter(
                fn (array $product) => $this->matches($product, $search)
            ));
    }

    private function matches(array $product, string $search): bool
    {
        return Str::contains("{$product['name']} {$product['brand']}", $search, ignoreCase: true);
    }
}
