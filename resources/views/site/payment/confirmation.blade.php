@extends('.site.layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-6 rounded-lg shadow-md md:w-1/3 mx-auto">
        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            {{ session('error') }}
        </div>
        @endif

        <div class="text-center mb-4">
            <img src="{{ asset('uploads/20230708/c2027180ccf8f4411adb9ceeb4e25a04.gif') }}" alt="CoolOrca" class="h-20 mx-auto mb-2">
        </div>

        <form action="/payment/process" method="post" id="payment-form">
            @csrf

            <div class="text-center mb-4">
                <p class="text-sm font-medium text-gray-10">AMOUNT TO BE PAID</p>
                <p class="text-2.5xl font-semibold text-gray-12">{{ $amount }}</p>
                <p class="text-sm font-medium text-gray-10">CURRENCY</p>
                <p class="text-2.5xl font-semibold text-gray-12">{{ $currency }}</p>
            </div>

            <!-- Payment methods -->

            <input type="hidden" name="payment_method" value="{{ $paymentMethod }}">

            <div id="card-fields" class="mb-4" style="display:none;">
                <label for="card-element" class="block text-sm font-medium text-gray-700">Credit or debit card</label>
                <div id="card-element" class="mt-2 p-2 border border-gray-300 rounded-md"></div>
                <p id="card-errors" class="text-sm text-red-500 mt-2" role="alert"></p>
            </div>

            <div id="sepa-fields" class="mb-4" style="display:none;">
                <label for="sepa-element" class="block text-sm font-medium text-gray-700">SEPA IBAN:</label>
                <div id="sepa-element" class="mt-2 p-2 border border-gray-300 rounded-md"></div>
                <input name="customer_name" value="{{ $customerName }}">
                <input name="customer_email" value="{{ $customerEmail }}">
                <p id="sepa-errors" class="text-sm text-red-500 mt-2" role="alert"></p>
            </div>

            <div id="ideal-fields" class="mb-4" style="display:none;">
                <label for="ideal-element" class="block text-sm font-medium text-gray-700">iDEAL Bank:</label>
                <div id="ideal-element" class="mt-2 p-2 border border-gray-300 rounded-md"></div>
                <p id="ideal-errors" class="text-sm text-red-500 mt-2" role="alert"></p>
            </div>

            <div id="bancontact-fields" class="mb-4" style="display:none;">
                <p class="text-2.5xl font-semibold text-gray-12">Pay with Bancontact</p>
                <input name="customer_name" value="{{ $customerName }}">
                <p id="bancontact-errors" class="text-sm text-red-500 mt-2" role="alert"></p>
            </div>

            <input type="hidden" name="payment_intent_id" value="{{ $paymentId }}">
            <input type="hidden" name="payment_intent_secret" value="{{ $clientSecret }}">

            <button type="submit" class="custom-btn__order mb-5 process-goto relative flex justify-center items-center text-center lg:px-4 md:px-2 px-4 py-4 text-sm md:text-base text-white w-full mt-5 rounded dm-bold font-bold primary-bg-hover uppercase btn-animation-btn btn-animation">
                Confirm
            </button>
            <div id="mandate-acceptance" style="font-size:8px; text-align:center;">
                By providing your payment information and confirming this payment, you
                authorise (A) Coolorca.LTD and Stripe, our payment service provider
                and/or PPRO, its local service provider, to send instructions to your
                bank to debit your account and (B) your bank to debit your account in
                accordance with those instructions. As part of your rights, you are
                entitled to a refund from your bank under the terms and conditions of
                your agreement with your bank. A refund must be claimed within 8 weeks
                starting from the date on which your account was debited. Your rights
                are explained in a statement that you can obtain from your bank. You
                agree to receive notifications for future debits up to 2 days before
                they occur.
            </div>
        </form>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
    var stripe = Stripe(`{{ config('stripe.publishable') }}`);
    var elements = stripe.elements();

    const card = elements.create('card');
    card.mount('#card-element');

    card.addEventListener('change', function(event) {
        var displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
    });

    const style = {
        base: {
            color: '#32325d',
            fontSize: '16px',
            '::placeholder': {
            color: '#aab7c4'
            },
            ':-webkit-autofill': {
            color: '#32325d',
            },
        },
        invalid: {
            color: '#fa755a',
            iconColor: '#fa755a',
            ':-webkit-autofill': {
            color: '#fa755a',
            },
        },
    };
    const sepa_options = {
        style,
        supportedCountries: ['SEPA'],
        placeholderCountry: 'DE',
    };
    const sepa = elements.create('iban', sepa_options);
    sepa.mount('#sepa-element');

    sepa.addEventListener('change', function(event) {
        var displayError = document.getElementById('sepa-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
    });

    const ideal_options = {
        style,
    };
    const idealBank = elements.create('idealBank', ideal_options);
    idealBank.mount('#ideal-element');

    idealBank.addEventListener('change', function(event) {
        var displayError = document.getElementById('ideal-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
    });

    var form = document.getElementById('payment-form');

    var paymentMethod = document.querySelector('input[name="payment_method"]').value;

    var cardFields = document.getElementById('card-fields');
    var sepaFields = document.getElementById('sepa-fields');
    var idealFields = document.getElementById('ideal-fields');
    var bancontactFields = document.getElementById('bancontact-fields');

    if (paymentMethod === 'visa' || paymentMethod === 'mastercard') {
        cardFields.style.display = 'block';
    } else if (paymentMethod === 'sepa') {
        sepaFields.style.display = 'block';
    } else if (paymentMethod === 'ideal') {
        idealFields.style.display = 'block';
    } else if (paymentMethod === 'bancontact') {
        bancontactFields.style.display = 'block';
    }

    form.addEventListener('submit', function(event) {
        event.preventDefault();
        const paymentIntentSecret = document.querySelector('input[name="payment_intent_secret"]').value;
        const accountholderName = document.querySelector('input[name="customer_name"]').value;
        const email = document.querySelector('input[name="customer_email"]').value;

        if (paymentMethod === 'visa' || paymentMethod === 'mastercard') {
            stripe.confirmCardPayment(paymentIntentSecret, {
                payment_method: {
                    card: card,
                },
            }).then(function(result) {
                if (result.error) {
                    var errorElement = document.getElementById('card-errors');
                    errorElement.textContent = result.error.message;
                } else {
                    window.location.href = "{{ url('/') }}";
                }
            });
        } else if (paymentMethod === 'sepa') {
            stripe.confirmSepaDebitPayment(
                paymentIntentSecret,
                {
                    payment_method: {
                        sepa_debit: sepa,
                        billing_details: {
                            name: accountholderName,
                            email: email,
                        },
                    },
                }
            ).then(function(result) {
                if (result.error) {
                    var errorElement = document.getElementById('iban-errors');
                    errorElement.textContent = result.error.message;
                } else {
                    window.location.href = "{{ url('/') }}";
                }
            });
        } else if (paymentMethod === 'ideal') {
            stripe.confirmIdealPayment(
                paymentIntentSecret,
                {
                    payment_method: {
                        ideal: idealBank,
                        billing_details: {
                            name: accountholderName,
                        },
                    },
                    return_url: 'http://127.0.0.1/',
                }
            ).then(function(result) {
                if (result.error) {
                    var errorElement = document.getElementById('ideal-errors');
                    errorElement.textContent = result.error.message;
                } else {
                    window.location.href = "{{ url('/') }}";
                }
            });
        } else if (paymentMethod === 'bancontact') {
            stripe.confirmBancontactPayment(
                paymentIntentSecret,
                {
                    payment_method: {
                        billing_details: {
                            name: accountholderName,
                        }
                    },
                    return_url: 'http://127.0.0.1/',
                }
            ).then(function(result) {
                if (result.error) {
                    var errorElement = document.getElementById('bancontact-errors');
                    errorElement.textContent = result.error.message;
                } else {
                    window.location.href = "{{ url('/') }}";
                }
            });
        }
    });
</script>
@endsection