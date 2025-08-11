<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LanguageController extends Controller
{

    public function changeLanguage(Request $request)
    {
        $locale = $request->input('lang');
        
        if (in_array($locale, ['en', 'al'])) {
            session()->put('lang', $locale);
        }

        return redirect()->back();
    }
}
