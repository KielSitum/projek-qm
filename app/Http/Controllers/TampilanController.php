<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TampilanController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tampilan' => ['required', Rule::in(array_keys(config('audit.tampilan')))],
        ]);

        session(['tampilan' => $data['tampilan']]);

        return back();
    }
}
