<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 15);
        return Product::paginate($perPage);
    }

    public function show(Product $product)
    {
        $product->increment('views');
        return $product;
    }

    public function store(Request $request)
    {
        $this->authorize('create', Product::class);
        $data = $request->validate(['name' => 'required', 'price' => 'required|numeric', 'stock' => 'integer|min:0']);
        $data['vendor_id'] = $request->user()->id;
        $data['sku'] = 'SKU-' . Str::upper(Str::random(8));
        $product = Product::create($data);
        // clear popular cache
        Cache::tags('products')->forget('popular');
        return response($product, 201);
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);
        $product->update($request->only(['name', 'price', 'stock', 'description']));
        Cache::tags('products')->forget('popular');
        return $product;
    }

    public function popular()
    {
        $popular = Cache::tags('products')->remember('popular', 60, function () {
            return Product::orderByDesc('views')->limit(20)->get();
        });
        return $popular;
    }

    public function uploadImage(Request $request, Product $product)
    {
        $this->authorize('update', $product);
        $request->validate(['image' => 'required|image|max:2048']);
        $path = $request->file('image')->store('products', 's3'); // s3 disk
        Storage::disk('s3')->setVisibility($path, 'private');
        $product->update(['image_path' => $path]);
        Cache::tags('products')->forget('popular');
        return ['path' => $path];
    }
}
