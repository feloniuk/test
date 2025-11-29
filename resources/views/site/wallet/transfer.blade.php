@extends('../site/layouts.app')
@section('page_title', __('Wallet'))
@section('content')
<div class="items-center 3xl:w-1/2 2xl:w-2/3 lg:w-full mt-27p">
    <form action="{{ route('user.wallet.transfer') }}" method="POST">
        @csrf
        <div class="grid grid-cols-2 lg:gap-5 px-10">
            <div class="mb-0 {{languageDirection() == 'ltr' ? 'mr-2' : 'ml-2'}}">
                <label for="receiver_id" class="text-sm dm-sans font-medium capitalize text-gray-12">Receiver Wallet:</label>
                <input type="text" class="border-gray-2 rounded w-full lg:h-46p h-10 roboto-medium font-medium text-sm text-gray-10 form-control border focus:border-gray-12 pr-3 pl-18p" id="receiver_id" placeholder="Email" name="receiver_id" required>

            </div>
            <div class="mb-0">
                <label for="amount" class="text-sm dm-sans font-medium capitalize text-gray-12">Amount:</label>
                <input type="number" class="border-gray-2 rounded w-full lg:h-46p h-10 roboto-medium font-medium text-sm text-gray-10 form-control border focus:border-gray-12 pr-3 pl-18p" id="amount" name="amount" required>

            </div>
            <div class="mb-0 col-span-2 justify-self-end">
                <div class="font-bold">
                    {{$wallets->balance}} {{$currencies->symbol}}
                </div>

            </div>
            <div class="mb-0 col-span-2 justify-self-end">
                <div class="flex gap-1 items-center">

                    <button type="submit" class="dm-sans transition duration-200 items-center cursor-pointer py-3.5 px-6 font-medium text-sm whitespace-nowrap text-white h-46p bg-gray-12 hover:bg-yellow-1 hover:text-gray-12 mb-7p rounded ">Transfer</button>
                    <a href="{{ route('user.wallet') }}" class="lg:order-none order-last dm-sans text-center transition duration-200 rounded flex justify-center items-center cursor-pointer font-medium text-sm text-gray-12 px-12 h-46p bg-white border border-gray-2 mb-7p hover:border-gray-12">Back</a>


                </div>


            </div>
        </div>
    </form>

</div>

@endsection

@section('css')
{{--    <link rel="stylesheet" href="{{ asset('css/transaction.css') }}">--}}
@endsection
