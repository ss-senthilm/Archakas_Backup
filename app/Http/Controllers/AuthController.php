<?php
namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        // return response()->json(['message' => 'User registered successfully.']);
        return redirect()->route('home');
    }

    public function index(Request $request) {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|string|email',
        'password' => 'required|string',
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {
        // Successful login
        $subscription = Subscription::where('user_id', Auth::id())
            ->where('subscription_ends_at', '>', Carbon::now())
            ->first();

        $request->session()->put('subscription', $subscription);

        return redirect()->route('home');
    }

    // Failed login → redirect back with errors
    return redirect()->back()
        ->withErrors(['email' => 'Invalid credentials.'])
        ->withInput();
}

public function profile(Request $request)
{
    return response()->json([
        'success' => true,
        'user' => $request->user()
    ]);
}


    public function logout(Request $request) {
        Auth::logout();

        $request->session()->forget('subscription');

        // return response()->json(['message' => 'Logged out successfully.']);
        return redirect()->route('home');
    }
}
