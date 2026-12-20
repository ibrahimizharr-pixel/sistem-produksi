<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductionStage;
use App\Models\ProductRouting;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::withCount('routings')->orderByDesc('id')->get();
        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        Product::create($data);
        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load('routings.stage');
        $stages = ProductionStage::orderBy('id')->get();
        $totalWeight = $product->routings->sum('weight_pct');

        return view('products.show', compact('product', 'stages', 'totalWeight'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku,' . $product->id],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $product->update($data);
        return back()->with('success', 'Data produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        try {
            $product->delete();
            return redirect()->route('products.index')->with('success', 'Produk dihapus.');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Produk tidak bisa dihapus karena sudah dipakai di work order.']);
        }
    }

    public function storeRouting(Request $request, Product $product)
    {
        $data = $request->validate([
            'stage_id' => ['required', 'exists:production_stages,id'],
            'sequence_no' => ['required', 'integer', 'min:1'],
            'weight_pct' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $exists = ProductRouting::where('product_id', $product->id)
            ->where('sequence_no', $data['sequence_no'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['error' => 'Nomor urut tahapan sudah dipakai di produk ini.']);
        }

        $product->routings()->create($data);
        return back()->with('success', 'Tahapan routing berhasil ditambahkan.');
    }

    public function destroyRouting(Product $product, ProductRouting $routing)
    {
        if ($routing->product_id === $product->id) {
            $routing->delete();
        }
        return back()->with('success', 'Tahapan routing dihapus.');
    }
}