<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
      public function language()
    {
        return view('settings.language');
    }

    public function updateLanguage(Request $request)
    {
        $request->validate([
            'language' => 'required|in:id,en',
        ]);

        // Simpan ke session sementara
        session(['locale' => $request->language]);

        // Jika mau disimpan permanen di user:
        // Auth::user()->update(['locale' => $request->language]);

        return redirect()->back()->with('success', 'Bahasa berhasil diubah.');
    }

}
