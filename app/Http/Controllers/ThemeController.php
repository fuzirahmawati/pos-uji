<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ThemeController extends Controller
{
    public function index()
    {
        return view('theme.index');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'theme' => ['required', Rule::in(['light', 'dark'])],
        ]);

        $request->user()->update([
            'theme' => $validated['theme'],
        ]);

        return back()->with(
            'success',
            'Mode tampilan berhasil diubah.'
        );
    }
}