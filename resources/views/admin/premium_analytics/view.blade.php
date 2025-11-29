@extends('admin.layouts.app')
@section('page_title', __('Premium Analytics'))
@section('css')
    <link rel="stylesheet" href="{{ asset('dist/plugins/lightbox/css/lightbox.min.css') }}">
@endsection
@section('content')
    <!-- Main content -->
    <div class="col-sm-12" id="brand-edit-container">
        <div class="card">
            <div class="card-header">
                <h5><a href="{{ route('premium_analytics.index') }}">{{ __('Premium Analytics') }} </a>
                    >> {{ __('View') }}</h5>
            </div>
            <div class="card-body mt-2 order-review-section">
                <div
                    class="row">
                    <div class="col-xl-2">
                        <img src="{{ optional($premium_analytics->product)->getFeaturedImage('small') }}" width="150"
                             height="150">
                    </div>
                    <div class="col-xl-2">
                        <div
                            class="{{ languageDirection() == 'ltr' ? 'text-md-left' : 'text-md-right' }} item-container">
                            <span>{{ __('Product') }}</span>
                            <h5 class="font-bold mt-2 item-name">
                                @isset($premium_analytics->product->slug)
                                    <a target="_blank"
                                       href="{{ route('site.productDetails', ['slug' => $premium_analytics->product->slug]) }}">{{ optional($premium_analytics->product)->name }}</a>
                                @else
                                    {{ optional($premium_analytics->product)->name }}
                                @endisset
                            </h5>
                        </div>
                        <div class="{{ languageDirection() == 'ltr' ? 'text-md-left' : 'text-md-right' }} mt-3">
                            <p>{{ __('Rating') }}</p>
                            <div class="d-flex align-items-center">
                                @for ($i = 0; $i < 5; $i++)
                                    <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20"
                                     viewBox="0 0 22 20" fill="none">
                                    <path
                                        d="M10.8476 0L13.283 7.49548H21.1642L14.7882 12.1279L17.2236 19.6234L10.8476 14.991L4.47153 19.6234L6.90696 12.1279L0.530918 7.49548H8.41214L10.8476 0Z"
                                        fill="{{ $i < $productRating ? '#F37012' : '#C4C4C4' }}"/>
                                </svg>
                            </span>
                                @endfor
                                <span class="{{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} rating-count">
                            <span>{{ __(':x star', ['x' => number_format($productRating, 1)]) }}</span>
                        </span>
                            </div>
                        </div>
                    </div>
                    <div class="row col-xl-8">
                        <div class="d-flex flex-column col-xl-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-auto">
                                                <i class="feather icon-stop-circle f-30 text-c-yellow neg-transition-scale-svg "></i>
                                            </div>
                                            <div class="col">
                                                <h3 class="font-weight-500">{{ number_format($premium_analytics->quantity, 0, '', '') }}</h3>
                                                <span class="d-block text-uppercase font-weight-600 c-gray-5">{{ __('Total sales') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-auto">
                                                <i class="fas fa-donate f-30 text-c-yellow rides-icon neg-transition-scale-svg "></i>
                                            </div>
                                            <div class="col">
                                                <h3 class="font-weight-500">
                                                    ${{ number_format($premium_analytics->price, 0, '', '') }}</h3>
                                                <span class="d-block text-uppercase font-weight-600 c-gray-5">{{ __('Price Product Sales') }} <small
                                                        class="font-weight-600 c-gray-5"></small></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-auto">
                                                <i class="fas fa-money-bill-alt f-30 text-c-yellow rides-icon neg-transition-scale-svg "></i>
                                            </div>
                                            <div class="col">
                                                <h3 class="font-weight-500">
                                                    ${{ number_format($salePrice, 0, '', '') }}</h3>
                                                <span class="d-block text-uppercase font-weight-600 c-gray-5">{{ __('Total Sales Price') }} <small
                                                        class="font-weight-600 c-gray-5"></small></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-column col-xl-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-auto">
                                                <i class="fas fa-undo-alt f-30 text-c-yellow neg-transition-scale-svg "></i>
                                            </div>
                                            <div class="col">
                                                <h3 class="font-weight-500">{{ number_format($countRefund, 0, '', '') }}</h3>
                                                <span
                                                    class="d-block text-uppercase font-weight-600 c-gray-5">{{ __('Refunds') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-auto">
                                                <i class="fas fa-eye f-30 text-c-yellow rides-icon neg-transition-scale-svg "></i>
                                            </div>
                                            <div class="col">
                                                <h3 class="font-weight-500">
                                                    {{ number_format($viewedProductsCount, 0, '', '') }}</h3>
                                                <span class="d-block text-uppercase font-weight-600 c-gray-5">{{ __('View Item') }} <small
                                                        class="font-weight-600 c-gray-5"></small></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-auto">
                                                <i class="fas fa-hand-point-up f-30 text-c-yellow rides-icon neg-transition-scale-svg "></i>
                                            </div>
                                            <div class="col">
                                                <h3 class="font-weight-500">
                                                    {{ number_format($clickedProductsCount, 0, '', '') }}</h3>
                                                <span class="d-block text-uppercase font-weight-600 c-gray-5">{{ __('Visit Item') }} <small
                                                        class="font-weight-600 c-gray-5"></small></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-column col-xl-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-auto">
                                                <i class="fas fa-cart-plus f-30 text-c-yellow neg-transition-scale-svg "></i>
                                            </div>
                                            <div class="col">
                                                <h3 class="font-weight-500">{{ number_format($productQuantity, 0, '', '') }}</h3>
                                                <span class="d-block text-uppercase font-weight-600 c-gray-5">{{ __('Added Cart') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-block">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-auto">
                                                <i class="fas fa-calendar-times f-30 text-c-yellow rides-icon neg-transition-scale-svg "></i>
                                            </div>
                                            <div class="col">
                                                <h3 class="font-weight-500">
                                                    {{ number_format($countCancelled, 0, '', '') }}</h3>
                                                <span class="d-block text-uppercase font-weight-600 c-gray-5">{{ __('Cancelled') }} <small
                                                        class="font-weight-600 c-gray-5"></small></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Display other data from $premium_analytics here -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-block">
                            <div class="row d-flex align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-globe f-30 text-c-yellow rides-icon neg-transition-scale-svg"></i>
                                </div>
                                <div class="col">
                                    <h5 class="font-weight-800">{{ __('SALES PER COUNTRIES') }}</h5>
                                    <div class="d-flex flex-wrap">
                                        @if($countriesSold->count() > 0)
                                            @php
                                                $counter = 1;
                                            @endphp
                                            @foreach($countriesSold as $country)
                                                <div class="country-cell">
                                                    <p style="font-weight: 800; font-size: 18px; color: black;">{{ mb_strtoupper($country->country) }}
                                                    <img class="img-radius"
                                                         src="/datta-able/fonts/flag/flags/1x1/{{ getSVGFlag($country->country) }}.svg"
                                                         alt="{{ __('image') }}" width="30px" height="20px">&nbsp;
                                                    Items - {{ number_format($country->quantity) }}
                                                    |</p>
                                                </div>
                                                @php
                                                    // After 10 cells, start a new row
                                                    if ($counter % 6 === 0) {
                                                        echo '</div><div class="d-flex flex-wrap">';
                                                    }
                                                    $counter++;
                                                @endphp
                                            @endforeach
                                        @else
                                            <div class="country-cell">{{ __('No countries sold yet.') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Displays data of referrals who came from different social networks -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-block">
                            <div class="row d-flex align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-share-alt f-30 text-c-yellow rides-icon neg-transition-scale-svg"></i>
                                </div>
                                <div class="col">
                                    <h5 class="font-weight-800">{{ __('VISIT SOCIAL NETWORKS') }}</h5>
                                    <div class="d-flex flex-wrap">
                                        @foreach($socialNetworkVisits as $network => $visitsCount)

                                            @php
                                                $iconClass = '';
                                                $svgClass = '';
                                                switch ($network) {
                                                    case 'facebook':
                                                        $iconClass = 'fab fa-facebook f-24 text-c-blue rides-icon neg-transition-scale-svg';
                                                        break;
                                                    case 'telegram':
                                                        $iconClass = 'fab fa-telegram f-24 text-c-blue rides-icon neg-transition-scale-svg';
                                                        break;
                                                    case 'instagram':
                                                            $iconClass = 'fab fa-instagram f-24 text-c-red rides-icon neg-transition-scale-svg';
                                                        break;
                                                    case 'whatsapp':
                                                            $iconClass = 'fab fa-whatsapp f-24 text-c-green rides-icon neg-transition-scale-svg';
                                                        break;
                                                    case 'linkedin':
                                                            $iconClass = 'fab fa-linkedin f-24 text-c-blue rides-icon neg-transition-scale-svg';
                                                        break;
                                                    case 'pinterest':
                                                            $iconClass = 'fab fa-pinterest f-24 text-c-red rides-icon neg-transition-scale-svg';
                                                        break;
                                                    case 'tiktok':
                                                            $svgClass = '<svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512"><path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/></svg>';
                                                        break;
                                                    case 'twitter':
                                                            $iconClass = 'fab fa-twitter f-24 text-c-blue rides-icon neg-transition-scale-svg';
                                                        break;
                                                    case 'youtube':
                                                            $iconClass = 'fab fa-youtube f-24 text-c-red rides-icon neg-transition-scale-svg';
                                                        break;
                                                    // Добавьте остальные социальные сети с их классами иконок
                                                }
                                            @endphp

                                            <div class="social-referer">
                                                <p style="font-weight: 800; font-size: 18px; color: black;">
                                                    <i class="{{ $iconClass }}"></i> {!! $svgClass !!} Visits: {{ $visitsCount }} | &nbsp;
                                                </p>
                                            </div>
                                        @endforeach
                                   </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Display other data from $premium_analytics here -->
                <div class="row mt-4 pt-4">
                    @include('admin.dashboxes.heatmapview')
                </div>

            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        const localeString = "{{ app()->getLocale() }}";
        const mostSoldProductsUrl = "{{ route('dashboard.most-sold-products') }}";
        const mostActiveUsersUrl = "{{ route('dashboard.most-active-users') }}";
        const vendorStatsUrl = "{{ route('dashboard.vendor-stats') }}";
        const vendorStatsUrlDaily = "{{ route('dashboard.vendor-stats-type','daily') }}";
        const vendorStatsUrlWeekly = "{{ route('dashboard.vendor-stats-type','weekly') }}";
        const vendorStatsUrlMonthly = "{{ route('dashboard.vendor-stats-type','monthly') }}";
        const vendorStatsUrlYearly = "{{ route('dashboard.vendor-stats-type','yearly') }}";
        const salesOfThisMonth = "{{ route('dashboard.sales-of-this-month') }}";
        const saleOfThisMonthView = "{{ route('dashboard.sales-of-this-month-view', ['id' => optional($premium_analytics->product)->code])}}";
        const vendorEdiUrl = "{{ route('vendors.edit', ['id' => '__id__']) }}";
        const vendorReqsUrl = "{{ route('dashboard.vendor-req') }}";
    </script>
    <script src="{{ asset('dist/plugins/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('dist/plugins/DataTables-1.10.21/js/jquery.dataTablesCus.min.js') }}"></script>
    <script src="{{ asset('dist/plugins/Responsive-2.2.5/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('dist/js/moment.min.js') }}"></script>
    <script src="{{ asset('dist/plugins/bootstrap-daterangepicker/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('datta-able/plugins/chart-chartjs/js/Chart-2019.min.js') }}"></script>
    <script src="{{ asset('datta-able/plugins/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('dist/js/custom/dashboard.min.js') }}"></script>
@endsection
