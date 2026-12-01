<?php

namespace App\Http\Controllers;

use App\Models\Strap;
use App\Models\Supplier;
use Illuminate\Http\Request;

class StrapController extends Controller
{
    private function rules(): array
    {
        return [
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'name' => ['required', 'string', 'max:255'],
            'material' => ['required', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:100'],
            'width' => ['required', 'integer', 'min:1', 'max:60'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
        ];
    }

    public function index()
    {
        return view('strap.index', [
            'title' => 'Strap',
            'straps' => Strap::with('supplier')->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('strap.create', [
            'title' => 'Tambah Data Strap',
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'name' => 'required',
            'material' => 'required',
            'color' => 'required',
            'width' => 'required|integer|min:1',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required',
        ], [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.',
        ], [
            'supplier_id' => 'Supplier',
            'name' => 'Nama',
            'material' => 'Material',
            'color' => 'Warna',
            'width' => 'Lebar',
            'price' => 'Harga',
            'stock' => 'Stok',
            'description' => 'Deskripsi',
        ]);

        Strap::create($request->validate($this->rules()));

        return to_route('strap.index')->with('success', 'Data strap berhasil ditambahkan.');
    }

    public function show(Strap $strap)
    {
        return view('strap.show', [
            'title' => 'Detail Strap',
            'strap' => $strap->load('supplier'),
        ]);
    }

    public function edit(Strap $strap)
    {
        return view('strap.edit', [
            'title' => 'Edit Data Strap',
            'strap' => $strap,
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Strap $strap)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'name' => 'required',
            'material' => 'required',
            'color' => 'required',
            'width' => 'required|integer|min:1',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required',
        ], [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute yang dipilih tidak valid.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.',
        ], [
            'supplier_id' => 'Supplier',
            'name' => 'Nama',
            'material' => 'Material',
            'color' => 'Warna',
            'width' => 'Lebar',
            'price' => 'Harga',
            'stock' => 'Stok',
            'description' => 'Deskripsi',
        ]);

        $strap->update($validated);

        return to_route('strap.index')->with('success', 'Data strap berhasil diubah.');
    }

    public function destroy(Strap $strap)
    {
        $strap->delete();

        return to_route('strap.index')->with('success', 'Data strap berhasil dihapus.');
    }
}
