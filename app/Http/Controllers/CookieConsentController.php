<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class CookieConsentController extends Controller
{
    public function acceptCookies(Request $request)
    {
        // Set a cookie that expires in 365 days (1 year)
        $cookie = cookie('cookies_accepted', 'true', 525600); // 525600 minutes = 1 year

        // Redirect back to the home page or any other page
        return redirect('/')->cookie($cookie);
    }
}
