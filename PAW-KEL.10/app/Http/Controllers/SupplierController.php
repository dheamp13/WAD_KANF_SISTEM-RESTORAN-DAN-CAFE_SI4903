<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    private function ensureAdmin(): void
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengelola data supplier.');
        }
    }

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
        $this->ensureAdmin();
        return view('suppliers.form', ['supplier' => new Supplier()]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();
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
        $this->ensureAdmin();
        return view('suppliers.form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $this->ensureAdmin();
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
        $this->ensureAdmin();
        $supplier->delete();
        return redirect()->route('suppliers.index');
    }
}