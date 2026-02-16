<?php

namespace App\Http\Controllers;

use App\Models\Serviceprovider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Get the list of pending requests
        $pendingRequests = Serviceprovider::with(['provider'])->where('is_active', 1)
        ->where('is_approved', 0)
        ->get();

        if (Auth::user()) {
            //Check for Onboarding Request Pending
            $onboardingRequest = Serviceprovider::where('provider_id', auth()->user()->id)
            ->where('is_active', 1)
            ->first();
        } else {
            $onboardingRequest = null;
        }

        //Return the view with the pending requests
        return view('app.admin.onboarding')->with('pendingRequests', $pendingRequests)
        ->with('onboardingRequest', $onboardingRequest);
    }

    public function approvedProviders()
    {
        //Get the list of pending requests
        $approvedRequests = Serviceprovider::with(['provider'])->where('is_active', 1)
        ->where('is_approved', 1)
        ->get();

        if (Auth::user()) {
            //Check for Onboarding Request Pending
            $onboardingRequest = Serviceprovider::where('provider_id', auth()->user()->id)
            ->where('is_active', 1)
            ->first();
        } else {
            $onboardingRequest = null;
        }

        //Return the view with the pending requests
        return view('app.admin.approved-providers')->with('approvedRequests', $approvedRequests)
        ->with('onboardingRequest', $onboardingRequest);
    }

    public function onboardingActionView(Request $request, $id) {
        //Get the list of pending requests
        $onbRequests = Serviceprovider::with(['provider'])->where('id', $id)->get();

        if ($request->ajax()) {
            return response()->json($onbRequests, 201);
        }

        if (Auth::user()) {
            //Check for Onboarding Request Pending
            $onboardingRequest = Serviceprovider::where('provider_id', auth()->user()->id)
            ->where('is_active', 1)
            ->first();
        } else {
            $onboardingRequest = null;
        }
        //Return the view with the pending requests
        return view('app.admin.onboarding-view')->with('onbRequests', $onbRequests)
        ->with('onboardingRequest', $onboardingRequest);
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
    public function onboardingActionUpdate(Request $request, string $id)
    {
        // Add authenticated user's ID to the data
        $validatedData['approved_rejected_by_id'] = Auth::user()->id;
        $validatedData['approved_rejected_on'] = Auth::user()->id;
        $validatedData['updated_by_id'] = Auth::user()->id;

        $item = Serviceprovider::findOrFail($id);
        $item->is_approved = $request->input('is_approved'); // Update other fields as needed
        $item->approved_rejected_by_id = Auth::user()->id; // Update other fields as needed
        $item->approved_rejected_on = now();
        $item->updated_by_id = Auth::user()->id; // Update other fields as needed
        $item->save();
        // dd($item);
        return response()->json(['message' => 'Data updated successfully!', 'data' => $item], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

   public function bulkDelete(Request $request)
{
    $request->validate([
        'ids' => 'required|array'
    ]);

    Serviceprovider::whereIn('id', $request->ids)->delete();
    return response()->json(['success' => true]);
}


    public function bulkOnboarding(Request $request) {
        return view('app.admin.bulk-onboarding');
    }
}
