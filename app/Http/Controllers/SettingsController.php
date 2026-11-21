<?php

namespace App\Http\Controllers;

use App\Support\AppSettings;
use App\Support\PaperFonts;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    // Remembers the last selected fonts so new papers open with them.
    public function fonts(Request $request)
    {
        [$bangla, $english] = PaperFonts::resolve($request->input('bangla'), $request->input('english'));

        AppSettings::set('fonts', ['bangla' => $bangla, 'english' => $english]);

        return response()->json(['ok' => true]);
    }
}