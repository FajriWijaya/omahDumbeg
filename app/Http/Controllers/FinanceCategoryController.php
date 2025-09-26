<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FinanceCategory;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class FinanceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = FinanceCategory::all();
        return view('dashboard.Keuangan.kategori.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $validatedData = $request->validate([
            'name' => 'required|string|min:3',
            'type' => 'required|in:pengeluaran,pemasukan',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048'
        ]);


      if ($request->hasFile('icon')) {
            $foto  = $request->file('icon');
            $fotoName =  time() . '-' . $validatedData['name'] .'-' . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('img_finance_category_upload'), $fotoName);
            $validatedData['icon'] = $fotoName;
        }
        FinanceCategory::create($validatedData);

        Alert::success('Berhasil', 'Kategori keuangan berhasil ditambahkan');
        return redirect()->route('finance.category.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(FinanceCategory $financeCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FinanceCategory $financeCategory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FinanceCategory $financeCategory)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|min:3',
            'type' => 'required|in:pengeluaran,pemasukan',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048'
        ]);

        if ($request->hasFile('icon')) {
            $foto  = $request->file('icon');
            $fotoName =  time() . '-' . $validatedData['name'] .'-' . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('img_finance_category_upload'), $fotoName);
            $validatedData['icon'] = $fotoName;
        }

        $financeCategory->update($validatedData);
        toast('Kategori keuangan berhasil diubah', 'success');
        return redirect()->route('finance.category.index');   
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FinanceCategory $financeCategory)
    {
        $financeCategory->delete();
        return redirect()->route('finance.category.index')->with('success', 'Kategori keuangan berhasil dihapus');
    }
}
