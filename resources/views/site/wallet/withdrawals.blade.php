@extends('../site/layouts.app')
@section('page_title', __('Withdrawal'))
@section('content')
    <div class="list-container" id="vendor-withdrawal-container">

        <div class="card">
            <div class="card-header d-md-flex justify-content-between align-items-center">
                <h5>{{ __('Withdrawals History') }}</h5>
                <div class="mt-md-0 mt-2">
                    <a href="{{ route('userWithdrawal.setting') }}"
                       class="btn btn-outline-primary mb-0 custom-btn-small">
                        <span class="fa fa-cog" aria-hidden="true">&nbsp;</span>
                        <span>{{ __('Setting') }}</span>
                    </a>
                    <a href="{{ route('userWithdrawal.money') }}"
                       class="btn btn-outline-primary mb-0 me-0 custom-btn-small">
                        <span class="far fa-credit-card">&nbsp;</span>
                        <span>{{ __('Withdraw') }}</span>
                    </a>
                </div>
            </div>

            <div class="card-body px-4 table-field">
                <div class="card-block pt-2 px-0">
                    <div class="col-sm-12">

                    </div>
                </div>
            </div>
            <a href="{{ route('user.wallet') }}" class="btn btn-secondary">Back</a>

        </div>

    </div>
@endsection
@section('css')
    <link rel="stylesheet" href="{{ asset('css/withdraw.css') }}">
@endsection
