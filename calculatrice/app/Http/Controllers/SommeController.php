<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SommeController extends Controller
{
    public function index()
    {
        return view('somme');
    }

    public function calculer(Request $request)
    {
        $validated = $request->validate([
            'x' => 'required|numeric',
            'y' => 'required|numeric',
        ]);

        $x = $validated['x'];
        $y = $validated['y'];

        $somme = $x + $y;

        return view('somme', compact('x', 'y', 'somme'));
    }
}
