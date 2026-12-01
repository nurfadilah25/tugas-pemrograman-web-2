<?php

namespace App\Http\Controllers;

use App\Models\Strap;

class StrapController extends Controller
{
    public function index()
    {
        return view('strap.index', [
            'title' => 'Strap',
            'straps' => Strap::with('supplier')->latest()->get(),
        ]);
    }
}
