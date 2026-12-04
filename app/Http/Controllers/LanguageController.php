<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Switch language between English ('en') and Indonesian ('id').
     */
    public function switch(string $locale)
    {
        if (in_array($locale, ['en', 'id'])) {
            session(['locale' => $locale]);
            app()->setLocale($locale);
        }

        return redirect()->back()->with('success', $locale === 'en' ? 'Language switched to English.' : 'Bahasa diubah ke Bahasa Indonesia.');
    }
}
