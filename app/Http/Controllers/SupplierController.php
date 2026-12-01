<?php

namespace App\Http\Controllers;

use App\Models\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        return view('supplier.index', [
            'title' => 'Supplier',
            'suppliers' => Supplier::withCount('straps')->latest()->get(),
        ]);
    }
}
