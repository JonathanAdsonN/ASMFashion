<?php

namespace App\Http\Controllers;

use App\Enums\ProductCategory;
use App\Services\ProductCatalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __invoke(Request $request, ProductCatalog $catalog): View
    {
        $filters = $request->validate([
            'category' => ['nullable', Rule::enum(ProductCategory::class)],
            'search' => ['nullable', 'string', 'max:50'],
        ]);

        $category = ProductCategory::tryFrom($filters['category'] ?? '');
        $search = $filters['search'] ?? '';

        return view('pages.catalog', [
            'title' => 'Katalog | ASMFashion',
            'category' => $category,
            'search' => $search,
            'products' => $catalog->filter($category, $search),
        ]);
    }
}
