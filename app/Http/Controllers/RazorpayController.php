<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Env;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Auth;

class RazorpayController extends Controller
{
    public function createSubscription(Request $request)
    {
        //Check whether the subscription is already active
        $subscription = Subscription::where('user_id', Auth::user()->id)->where('subscription_ends_at', '>', Carbon::now())->first();
        if ($subscription) {
            return response()->json(['cstm_failure_message' => 'You already have an active subscription.'], 201);
        }

        $plan = $request->plan;
        //Generate the Order
        $order = new Order();
        $order->user_id = Auth::user()->id;
        $order->plan = $plan;
        $order->currency = 'INR';
        if ($plan == 1) {
            $order->amount = 100;
            $order->amount_in_paise = 100 * 100;
            $order->period = 1;
        } else if ($plan == 12) {
            $order->amount = 1000;
            $order->amount_in_paise = 1000 * 100;
            $order->period = 12;
        }
        $order->save();
        
        //Create Order in Razorpay
        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));

        $razorpay_order = $api->order->create(array(
            'receipt' => 'order_id:'.$order->id,
            'amount' => $order->amount_in_paise,
            'currency' => 'INR',
            // 'payment-capture' => 1,
            'notes'=> array(
                'user_id'=> $order->user_id,
                'plan'=> $order->plan
            )
        ));

        if ($razorpay_order->id) {
            $order->razorpay_order_id = $razorpay_order->id;
            $order->razorpay_order_created_at = Carbon::now();
            $order->save();
        }

        return response()->json($order, 201);
    }

    public function updateSubscription(Request $request) {
        $order = Order::find($request->order_id);
        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
        $razorpay_order = $api->order->fetch($order->razorpay_order_id);
        if ($razorpay_order->status == 'paid') {
            $order->razorpay_payment_id = $request->payment_id;
            $order->razorpay_payment_created_at = Carbon::now();
            $order->status = 'Paid';
            $order->save();

            //Create the Subscription
            $subscription = new Subscription();
            $subscription->user_id = $order->user_id;
            $subscription->name = $order->plan;
            $subscription->order_id = $order->id;
            $subscription->subscription_starts_at = Carbon::now();
            //Period Calculation
            if ($order->period == 1) {
                $additionalDays = 30;
            } elseif ($order->period == 12) {
                $additionalDays = 365;
            }
            $subscription->subscription_ends_at = Carbon::now()->addDays($additionalDays);
            $subscription->created_by_id = Auth::user()->id;
            $subscription->updated_by_id = Auth::user()->id;
            $subscription->save();

            //Add the Subscription to Session
            $request->session()->forget('subscription');
            $request->session()->put('subscription', $subscription);
        }
        return response()->json($subscription, 201);
    }

    // Handle payment callback/webhook
    public function handleWebhook(Request $request)
    {
        $input = $request->all();
        $razorpaySignature = $request->header('X-Razorpay-Signature');
        
        // Verify the signature of the webhook request
        $api = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
        $webhookSecret = 'your_webhook_secret';
        $isValid = $api->utility->verifyWebhookSignature($input, $razorpaySignature, $webhookSecret);

        if ($isValid) {
            // Handle the payment status update here
            // You can update the database and mark the subscription as active
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error']);
        }
    }
}
