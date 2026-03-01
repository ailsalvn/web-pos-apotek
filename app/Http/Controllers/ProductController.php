<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorSVG;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('search') && $request->get('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && $request->get('category')) {
            $query->where('category_id', $request->get('category'));
        }

        $products = $query->latest()->paginate(10);
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $lastProduct = Product::latest()->first();
        $newSku = 'OB-' . str_pad(($lastProduct ? $lastProduct->id + 1 : 1), 3, '0', STR_PAD_LEFT);
        return view('products.create', compact('categories', 'newSku'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'            => 'required|unique:products,sku',
            'name'           => 'required',
            'category_id'    => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric',
            'selling_price'  => 'required|numeric',
            'stock'          => 'required|integer',
            'minimum_stock'  => 'required|integer',
            'unit'           => 'required',
            'expired_date'   => 'nullable|date',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($validated);

        return redirect()->route('products.barcode', $product->id)
            ->with('success', 'Produk berhasil ditambahkan! Silakan print barcode.');
    }

    
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku'            => 'required|unique:products,sku,' . $product->id,
            'name'           => 'required',
            'category_id'    => 'required|exists:categories,id',
            'purchase_price' => 'required|numeric',
            'selling_price'  => 'required|numeric',
            'stock'          => 'required|integer',
            'minimum_stock'  => 'required|integer',
            'unit'           => 'required',
            'expired_date'   => 'nullable|date',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->has('remove_image') && $product->image) {
            Storage::disk('public')->delete($product->image);
            $validated['image'] = null;
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function lowStock()
    {
        $products = Product::with('category')->lowStock()->paginate(10);
        return view('products.low-stock', compact('products'));
    }

    public function expiringSoon()
    {
        $products = Product::with('category')->expiringSoon()->paginate(10);
        return view('products.expiring', compact('products'));
    }

    /**
     * Halaman barcode detail (view + print form)
     */
    public function barcode(Request $request, Product $product)
    {
        $generator    = new BarcodeGeneratorSVG();
        $barcodeImage = $generator->getBarcode($product->sku, $generator::TYPE_CODE_128, 2, 60);

        // Kalau request dari modal (AJAX/JSON), kembalikan SVG saja
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['svg' => $barcodeImage]);
        }

        return view('products.barcode', compact('product', 'barcodeImage'));
    }

    public function barcodeSvg(Product $product)
    {
        $generator = new BarcodeGeneratorSVG();
        $svg = $generator->getBarcode($product->sku, $generator::TYPE_CODE_128, 2, 60);
        
        return response($svg)->header('Content-Type', 'image/svg+xml');
    }

    /**
     * Halaman print barcode (buka tab baru)
     */
    public function printBarcode(Request $request, Product $product)
    {
        $qty          = max(1, min(100, (int) $request->get('qty', 1)));
        $generator    = new BarcodeGeneratorSVG();
        $barcodeImage = $generator->getBarcode($product->sku, $generator::TYPE_CODE_128, 2, 60);

        return view('products.print-barcode', compact('product', 'barcodeImage', 'qty'));
    }
}