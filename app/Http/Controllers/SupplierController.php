<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    private function rules(?Supplier $supplier = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:suppliers,email,'.$supplier?->id],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
        ];
    }

    public function index()
    {
        return view('supplier.index', [
            'title' => 'Supplier',
            'suppliers' => Supplier::withCount('straps')->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('supplier.create', ['title' => 'Tambah Data Supplier']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email',
            'phone' => 'required',
            'city' => 'required',
            'address' => 'required',
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
        ]);
        Supplier::create($request->validate($this->rules()));

        return to_route('supplier.index')->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function show(Supplier $supplier)
    {
        return view('supplier.show', [
            'title' => 'Detail Supplier',
            'supplier' => $supplier,
        ]);
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', [
            'title' => 'Edit Data Supplier',
            'supplier' => $supplier,
        ]);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email,'.$supplier->id,
            'phone' => 'required',
            'city' => 'required',
            'address' => 'required',
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
        ]);

        $supplier->update($validated);

        return to_route('supplier.index')->with('success', 'Data supplier berhasil diubah.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return to_route('supplier.index')->with('success', 'Data supplier berhasil dihapus.');
    }
}
