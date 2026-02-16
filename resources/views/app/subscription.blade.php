@extends('app.layout')
@section('css')
<style>
.plan {
    cursor: pointer;
    /* font-size: 14px; */
    transition: all 0.5s;
    -webkit-transition: all 0.5s; /* Safari 3.1 to 6.0 */
}

.plan:hover {
    /* font-size: 15px; */


}

.card {
    cursor: pointer;
    transition: all 0.5s ease-out;
    border-radius: 10px;
    &:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.50);
        /* box-shadow: var(--bs-shadow-lg); */
        transition: all 0.5s ease-in;
        transform: scale(1.02);

    }
}
</style>
@endsection
@section('content')
<section class="common section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 offset-md-3">
                <form id="razorpay-form" action="/create-subscription" method="POST">
                    @csrf
                    {{-- <button id="razorpay-payment-button" type="button"> --}}
                    <div class="card bg-primary text-white" id="razorpay-payment-button-1" type="button">
                        <img src="{{asset('img/monthly_subscription.png')}}" class="card-img-top" alt="Monthly Subscription Plan" class="img-fluid">
                        <div class="card-body pb-0">
                            Features:-
                            <ul>
                                <li>30 Days validity</li>
                                <li>Unlimited Contacts</li>
                            </ul>
                        </div>
                    </div>
                    {{-- </button> --}}
                </form>
            </div>
            <div class="col-md-3">
                <form id="razorpay-form" action="/create-subscription" method="POST">
                    @csrf
                    {{-- <button id="razorpay-payment-button" type="button"> --}}
                    <div class="card bg-primary text-white" id="razorpay-payment-button-12" type="button">
                        <img src="{{asset('img/annual_subscription.png')}}" class="card-img-top" alt="Annual Subscription Plan" class="img-fluid">
                        <div class="card-body pb-0">
                            Features:-
                            <ul>
                                <li>365 Days validity</li>
                                <li>Unlimited Contacts</li>
                            </ul>
                        </div>
                    </div>
                    {{-- </button> --}}
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
@section('js')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.getElementById('razorpay-payment-button-1').onclick = function(e) {
        e.preventDefault();
        //Create order in system
        $.ajax({
            type: "POST",
            url: "/create-subscription",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            data: {plan: '1'},
            success: function(result, textStatus, xhr) {
                message = JSON.parse(xhr.responseText);
                if (message.cstm_failure_message) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Sorry',
                        html: message.cstm_failure_message
                    });
                    return;
                }
                var options = {
                    "key": "{{ env('RAZORPAY_KEY_ID') }}", // Your Razorpay key ID
                    "amount": result.amount_in_paise, // Amount in paise
                    "currency": result.currency, // Currency
                    "order_id": result.razorpay_order_id,
                    "notes" : {
                        "app_name": "{{ env('APP_NAME') }}",
                        "app_id": "{{ env('APP_NAME') }}",
                        "archakas_order_id": result.id
                    },
                    "name": result.period+' Month Plan',
                    "description": "Subscription via archakas.com",
                    "image": "{{ env('LOGO_PATH') }}",
                    "handler": function (response) {
                        Swal.fire("Payment processing, please wait...");
                        // You can handle the success response here
                        //Insert the information to DB
                        $.ajax({
                            url: "/update-subscription",
                            type: "POST",
                            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                            data: {payment_id: response.razorpay_payment_id, order_id: result.id},
                            success: function(result){
                                Swal.fire({
                                    icon: "success",
                                    title: "Success!",
                                    html: '<p>Payment Successful.</p>',
                                    footer: '<a href="/" class="btn btn-primary">Home</a>',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    backdrop:true,
                                    showCancelButton:false,
                                    showConfirmButton:false,
                                });
                            },
                            error: function(xhr, status, error) {
                                // Handle failure
                                console.log("Error: " + xhr.responseText);
                                Swal.fire({
                                    icon: 'failure',
                                    title: 'Failed',
                                    html: xhr.responseText
                                });
                            }
                        });
                    },
                    // "prefill": {
                    //     "name": "Customer Name",
                    //     "email": "customer@example.com",
                    //     "contact": "1234567890"
                    // },
                    "theme": {
                        "color": "#F37254"
                    }
                };
                var rzp1 = new Razorpay(options);
                rzp1.open();
            }
        });
        // var order_id = 'order_123';
        // var invoice_id = 'invoice_123';
        // var options = {
        //     "key": "{{ env('RAZORPAY_KEY_ID') }}", // Your Razorpay key ID
        //     "amount": "10000", // Amount in paise (100 INR)
        //     "currency": "INR",
        //     "order_id": order_id,
        //     "notes" : {
        //         "app_name": "{{ env('APP_NAME') }}",
        //         "app_id": "{{ env('APP_NAME') }}",
        //         "invoice_id": "'"+invoice_id+"'"
        //     },
        //     "name": "Monthly Subscription Plan",
        //     "description": "Subscription for the monthly plan via archakas.com",
        //     "image": "{{ env('LOGO_PATH') }}",
        //     "handler": function (response) {
        //         // You can handle the success response here
        //         console.log(response);
        //         alert("Payment Successful!");
        //     },
        //     "prefill": {
        //         "name": "Customer Name",
        //         "email": "customer@example.com",
        //         "contact": "1234567890"
        //     },
        //     "theme": {
        //         "color": "#F37254"
        //     }
        // };
        // var rzp1 = new Razorpay(options);
        // rzp1.open();
    }

    document.getElementById('razorpay-payment-button-12').onclick = function(e) {
        e.preventDefault();
        //Create order in system
        $.ajax({
            type: "POST",
            url: "/create-subscription",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            data: {plan: '12'},
            success: function(result, textStatus, xhr) {
                message = JSON.parse(xhr.responseText);
                if (message.cstm_failure_message) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Sorry',
                        html: message.cstm_failure_message
                    });
                    return;
                }
                var options = {
                    "key": "{{ env('RAZORPAY_KEY_ID') }}", // Your Razorpay key ID
                    "amount": result.amount_in_paise, // Amount in paise
                    "currency": result.currency, // Currency
                    "order_id": result.razorpay_order_id,
                    "notes" : {
                        "app_name": "{{ env('APP_NAME') }}",
                        "app_id": "{{ env('APP_NAME') }}",
                        "archakas_order_id": result.id
                    },
                    "name": result.period+' Month Plan',
                    "description": "Subscription via archakas.com",
                    "image": "{{ env('LOGO_PATH') }}",
                    "handler": function (response) {
                        // You can handle the success response here
                        Swal.fire("Payment processing, please wait...");
                        //Insert the information to DB
                        $.ajax({
                            url: "/update-subscription",
                            type: "POST",
                            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                            data: {payment_id: response.razorpay_payment_id, order_id: result.id},
                            success: function(result){
                                Swal.fire({
                                    icon: "success",
                                    title: "Success!",
                                    html: '<p>Payment Successful.</p>',
                                    footer: '<a href="/" class="btn btn-primary">Home</a>',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    backdrop:true,
                                    showCancelButton:false,
                                    showConfirmButton:false,
                                });
                            },
                            error: function(xhr, status, error) {
                                // Handle failure
                                console.log("Error: " + xhr.responseText);
                                Swal.fire({
                                    icon: 'failure',
                                    title: 'Failed',
                                    html: xhr.responseText
                                });
                            }
                        });
                    },
                    // "prefill": {
                    //     "name": "Customer Name",
                    //     "email": "customer@example.com",
                    //     "contact": "1234567890"
                    // },
                    "theme": {
                        "color": "#F37254"
                    }
                };
                var rzp1 = new Razorpay(options);
                rzp1.open();
            }
        });
        // var order_id = 'order_123';
        // var invoice_id = 'invoice_123';
        // var options = {
        //     "key": "{{ env('RAZORPAY_KEY_ID') }}", // Your Razorpay key ID
        //     "amount": "10000", // Amount in paise (100 INR)
        //     "currency": "INR",
        //     "order_id": order_id,
        //     "notes" : {
        //         "app_name": "{{ env('APP_NAME') }}",
        //         "app_id": "{{ env('APP_NAME') }}",
        //         "invoice_id": "'"+invoice_id+"'"
        //     },
        //     "name": "Monthly Subscription Plan",
        //     "description": "Subscription for the monthly plan via archakas.com",
        //     "image": "{{ env('LOGO_PATH') }}",
        //     "handler": function (response) {
        //         // You can handle the success response here
        //         console.log(response);
        //         alert("Payment Successful!");
        //     },
        //     "prefill": {
        //         "name": "Customer Name",
        //         "email": "customer@example.com",
        //         "contact": "1234567890"
        //     },
        //     "theme": {
        //         "color": "#F37254"
        //     }
        // };
        // var rzp1 = new Razorpay(options);
        // rzp1.open();
    }
</script>
@endsection
