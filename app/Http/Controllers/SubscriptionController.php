<?php

namespace App\Http\Controllers;

use App\Models\subscription;
use App\Http\Requests\StoresubscriptionRequest;
use App\Http\Requests\UpdatesubscriptionRequest;
use App\Models\Serviceprovider;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $onboardingRequest = Serviceprovider::where('provider_id', auth()->user()->id)
        ->where('is_active', 1)
        ->first();

        $subscription = Subscription::where('user_id', Auth::user()->id)
                ->where('subscription_ends_at', '>', Carbon::now())->first();
        if ($subscription || auth()->user()->is_admin) {
            return redirect()->route('home');
        } else {
            return view('app.subscription')
                ->with('onboardingRequest', $onboardingRequest);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoresubscriptionRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(subscription $subscription)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(subscription $subscription)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatesubscriptionRequest $request, subscription $subscription)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(subscription $subscription)
    {
        //
    }
}
