<?php

namespace App\Http\Controllers;

use App\Models\Serviceprovider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        if (Auth::user()) {
            //Check for Onboarding Request Pending
            $onboardingRequest = Serviceprovider::where('provider_id', auth()->user()->id)
            ->where('is_active', 1)
            ->first();
        } else {
            $onboardingRequest = null;
        }
        

        // If Onboarding Request Pending, redirect to Onboarding Page
        // if ($onboardingRequest) {
        //     return redirect()->route('onboarding.index');
        // }

        // If Onboarding Request Not Pending, Display Homepage with Onboarding Link
        // Assuming 'onboarding.index' is the route for the Onboarding Page
        // Replace it with your actual route name.
        // Note: This is just a sample implementation and may require modifications based on your application's structure.
        return view('app.index')->with('onboardingRequest', $onboardingRequest);


        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
