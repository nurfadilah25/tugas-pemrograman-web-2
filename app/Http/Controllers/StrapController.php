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
        Strap::create($request->validate($this->rules()));

        return to_route('strap.index')->with('success', 'Data strap berhasil ditambahkan.');
    }
}
