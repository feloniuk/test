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

        <form action="/payment" method="get" id="payment-form">
            @csrf

            <div class="text-center mb-4">
                <p class="text-sm font-medium text-gray-10">AMOUNT TO BE PAID</p>
                <p class="text-2.5xl font-semibold text-gray-12">{{ $amount }}</p>
                <input type="hidden" name="amount" value="{{ $amount }}">
                <p class="text-sm font-medium text-gray-10">CURRENCY</p>
                <p class="text-2.5xl font-semibold text-gray-12">{{ $currency }}</p>
                <input type="hidden" name="order_currency" value="{{ $currency }}">
            </div>

            <!-- Payment methods -->

            <div class="mb-6">
                <label for="payment-method" class="block text-sm font-medium text-gray-700">Choose Payment Method:</label>
                <select id="payment-method" name="payment_method" class="mb-5 mt-1 block w-full p-2 border border-gray-300 rounded-md focus:ring focus:ring-opacity-50 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="visa">Visa</option>
                    <option value="mastercard">Mastercard</option>
                    <option value="sepa">SEPA</option>
                    <option value="ideal">iDEAL</option>
                    <option value="bancontact">Bancontact</option>
                </select>
            </div>

            <input type="hidden" name="order_reference" value="{{ $order_reference }}">

            <button type="submit" class="custom-btn__order mb-5 process-goto relative flex justify-center items-center text-center lg:px-4 md:px-2 px-4 py-4 text-sm md:text-base text-white w-full mt-5 rounded dm-bold font-bold primary-bg-hover uppercase btn-animation-btn btn-animation">
                Submit Payment
            </button>
        
        </form>
    </div>
</div>
@endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const currencySelect = document.querySelector('input[name="order_currency"]');
        const paymentMethodSelect = document.getElementById('payment-method');
        
        function togglePaymentMethods() {
            const selectedCurrency = currencySelect.value.toLowerCase();
            const paymentMethodOptions = paymentMethodSelect.options;
            
            for (let i = 0; i < paymentMethodOptions.length; i++) {
                paymentMethodOptions[i].style.display = 'none';
            }

            if (selectedCurrency === 'usd') {
                document.querySelector('option[value="visa"]').style.display = 'block';
                document.querySelector('option[value="mastercard"]').style.display = 'block';
            } else {
                for (let i = 0; i < paymentMethodOptions.length; i++) {
                    paymentMethodOptions[i].style.display = 'block';
                }
            }
        }

        togglePaymentMethods();

        currencySelect.addEventListener('change', togglePaymentMethods);
    });
</script>