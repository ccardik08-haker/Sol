<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $canFilter = $request->user() !== null;

        $filters = $canFilter
            ? $request->only([
                'q', 'category_id', 'subcategory_id', 'size_id', 'manufacturer',
                'price_min', 'price_max', 'in_stock', 'sort',
            ])
            : [];

        $query = Product::query()
            ->with(['category', 'subcategory']);

        if ($canFilter) {
            if (! empty($filters['q'])) {
                $search = '%'.$filters['q'].'%';
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', $search)
                        ->orWhere('description', 'like', $search)
                        ->orWhere('manufacturer', 'like', $search);
                });
            }

            if (! empty($filters['category_id'])) {
                $query->where('category_id', $filters['category_id']);
            }

            if (! empty($filters['subcategory_id'])) {
                $query->where('subcategory_id', $filters['subcategory_id']);
            }

            if (! empty($filters['size_id'])) {
                $query->whereRaw(
                    'COALESCE((stock ->> ?)::int, 0) > 0',
                    [(string) $filters['size_id']]
                );
            }

            if (! empty($filters['manufacturer'])) {
                $query->where('manufacturer', $filters['manufacturer']);
            }

            if (isset($filters['price_min']) && $filters['price_min'] !== '') {
                $query->where('price', '>=', $filters['price_min']);
            }

            if (isset($filters['price_max']) && $filters['price_max'] !== '') {
                $query->where('price', '<=', $filters['price_max']);
            }

            if (! empty($filters['in_stock'])) {
                $query->whereRaw(
                    'COALESCE((SELECT SUM(value::int) FROM jsonb_each_text(stock::jsonb)), 0) > 0'
                );
            }

            match ($filters['sort'] ?? 'name_asc') {
                'name_desc' => $query->orderByDesc('name'),
                'price_asc' => $query->orderBy('price'),
                'price_desc' => $query->orderByDesc('price'),
                'new' => $query->orderByDesc('id'),
                default => $query->orderBy('name'),
            };
        } else {
            $query->orderBy('name');
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::with(['subcategories' => fn ($builder) => $builder->orderBy('name')])
            ->orderBy('name')
            ->get();

        $sizes = Size::orderBy('value')->get();

        $manufacturers = Product::query()
            ->select('manufacturer')
            ->distinct()
            ->orderBy('manufacturer')
            ->pluck('manufacturer');

        return view('catalog.index', compact(
            'products', 'categories', 'sizes', 'manufacturers', 'canFilter', 'filters'
        ));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'subcategory']);

        $sizes = Size::orderBy('value')->get()->keyBy('id');

        $stockItems = collect($product->stock ?? [])
            ->map(function ($quantity, $sizeId) use ($sizes) {
                $size = $sizes->get((int) $sizeId);

                return [
                    'size_id' => (int) $sizeId,
                    'size_label' => $size?->label ?? (string) $sizeId,
                    'size_value' => (float) ($size?->value ?? $sizeId),
                    'quantity' => (int) $quantity,
                ];
            })
            ->sortBy('size_value')
            ->values();

        $totalStock = (int) $stockItems->sum('quantity');

        return view('catalog.show', compact('product', 'stockItems', 'totalStock'));
    }
}
