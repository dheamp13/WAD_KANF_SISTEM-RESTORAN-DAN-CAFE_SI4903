<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->get('cari');
        $suppliers = Supplier::when($cari, function ($query, $cari) {
            return $query->where('nama_supplier', 'like', "%{$cari}%");
        })->latest()->get();

        return view('suppliers.index', compact('suppliers', 'cari'));
    }

    public function create()
    {
        return view('suppliers.form', ['supplier' => new Supplier()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required',
            'jenis_pasokan' => 'required',
            'alamat'        => 'required',
            'no_telepon'    => 'nullable',
            'keterangan'    => 'nullable',
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index');
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required',
            'jenis_pasokan' => 'required',
            'alamat'        => 'required',
            'no_telepon'    => 'nullable',
            'keterangan'    => 'nullable',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index');
    }
}