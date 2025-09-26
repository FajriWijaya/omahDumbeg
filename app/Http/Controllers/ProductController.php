<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

use function Laravel\Prompts\alert;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('dashboard.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

      
        

        $validatedData = $request->validate([
            'kode' => 'required|unique:products,kode',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jumlah' => 'nullable|integer|min:0',
            'berat' => 'nullable|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'status' => 'nullable|in:tersedia,tidak tersedia',
            'tanggal_produksi' => 'required|date',
            'kategori' => 'nullable|in:paket,satuan',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $foto  = $request->file('foto');
            $fotoName = time(). '-' . $validatedData['nama'] . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('img_product_upload'), $fotoName);
            $validatedData['foto'] = $fotoName;
        }

        Product::create($validatedData);
        Alert::success('Success', 'Product created successfully.');
        return redirect()->route('product.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('dashboard.product.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
    $validatedData = $request->validate([
        'kode' => 'required|unique:products,kode,' . $product->id,
        'nama' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'jumlah' => 'nullable|integer|min:0',
        'harga' => 'required|numeric|min:0',
        'status' => 'nullable|in:tersedia,tidak tersedia',
        'tanggal_produksi' => 'required|date',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        $foto  = $request->file('foto');
        $fotoName = time() . '.' . $foto->getClientOriginalExtension();
        $foto->move(public_path('img_product_upload'), $fotoName);
        $validatedData['foto'] = $fotoName;
    }

    $product->update($validatedData);
    toast('Product updated successfully.', 'success');
    return redirect()->route('product.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }
}
