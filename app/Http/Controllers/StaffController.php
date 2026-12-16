<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    private function rules()
    {
        return [
            'nama'    => 'required|string|max:255',
            'pangkat' => 'required',
            'telp'    => 'required',
            'daerah'  => 'required',
            'shift'   => 'required',
            'jam'     => 'required',
        ];
    }

    public function index()
    {
        $staffs = Staff::orderBy('id')->get();
        return view('staff.index', compact('staffs'));
    }

    public function detail()
    {
        $staffs = Staff::orderBy('id')->get();
        return view('staff.detail', compact('staffs'));
    }

    public function store(Request $request)
    {
        Staff::create($request->validate($this->rules()));
        return redirect()->route('staff.index')->with('success', 'Pegawai berhasil ditambahkan!');
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $staff->update($request->validate($this->rules()));
        return redirect()->route('staff.detail')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();
        return redirect()->route('staff.detail')->with('success', 'Data berhasil dihapus!');
    }
}