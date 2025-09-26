<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use Illuminate\Http\Request;
use App\Models\FinanceCategory;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class FinanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $finances = Finance::all();
        $financeCategories = FinanceCategory::all();
        return view('dashboard.Keuangan.index', compact('finances', 'financeCategories'));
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
            'nama' => 'required|string|min:3',
            'category_id' => 'required|integer|exists:finance_categories,id',
            'nominal' => 'required|integer',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $foto  = $request->file('foto');
            $fotoName = time() . '-' . $validatedData['nama'] . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('img_finance_upload'), $fotoName);
            $validatedData['foto'] = $fotoName;
        }

        Finance::create($validatedData);

        Alert::success('Berhasil', 'Transaksi berhasil ditambahkan');

        return redirect()->route('finance.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Finance $finance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Finance $finance) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Finance $finance)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|min:10',
            'category_id' => 'required|integer|exists:finance_categories,id',
            'nominal' => 'required|integer',
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $foto  = $request->file('foto');
            $fotoName = time() . '-' . $validatedData['nama'] . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('img_finance_upload'), $fotoName);
            $validatedData['foto'] = $fotoName;
        }

        $finance->update($validatedData);

        toast('Transaksi berhasil diubah', 'success');

        return redirect()->route('finance.index');
    }

    public function ExportPDF()
    {
        $finances = Finance::all();
        $pdf = Pdf::loadView('dashboard.Keuangan.print-pdf', compact('finances'));
        toast('PDF berhasil diunduh', 'success');
        return $pdf->download('laporan-pencatan-keuangan.pdf');
    }

    public function print()
    {
        $finances = Finance::all();

        return view('dashboard.Keuangan.print-pdf', compact('finances'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Finance $finance)
    {
        $finance->delete();
        return redirect()->route('finance.index')->with('success', 'Transaksi berhasil dihapus');
    }
}
