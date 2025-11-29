@if (count($orders) > 0 || request('filter_day') != null || request('filter_status') != null)
    <div class="xl:flex xl:justify-between items-center">
        <div class="text-lg dm-bold font-bold text-gray-12 xl:text-2xl uppercase">
            <p>{{ __('Order list') }}</p>
        </div>
        <div class="flex justify-between items-center mt-5 xl:mt-0">
            <h1 class="dm-sans font-medium lg:text-lg text-sm whitespace-nowrap text-gray-12  {{ languageDirection() == 'ltr' ? 'mr-15p' : 'ml-15p' }}">{{ __('Filter By') }}</h1>
            <div class="flex">
                <div x-data="{ dropdownOpen: false }" class="relative">
                    <div>
                        <button @click="dropdownOpen = !dropdownOpen"
                                class="inline-flex justify-between lg:w-168p w-24 border border-gray-2 px-2 lg:py-2.5 py-1 bg-white text-sm font-medium text-gray-10 hover:bg-gray-11 rounded-sm text-gray-700 hover:bg-gray-50 focus:outline-none dark:bg-gray-2">
                            <div
                                class="roboto-medium font-medium text-gray-10 lg:text-base text-xss whitespace-nowrap dark:text-gray-2">
                                @php
                                    $filterDay = [
                                        'today' => __('Today'),
                                        'last_week' => __('Last 7 Days'),
                                        'last_month' => __('Last 30 Days'),
                                        'last_year' => __('Last 12 Months'),
                                        'all_time' => __('All Time'),
                                    ];
                                @endphp
                                @foreach ($filterDay as $key => $value)
                                    @if (request('filter_day') == $key)
                                        <span>{{ $value }}</span>
                                    @elseif (request('filter_day') == null && $key === 'all_time')
                                        <span>{{ __('All Time') }}</span>
                                    @endif
                                @endforeach
                                @if (request('filter_day') && !in_array(request('filter_day'), array_flip($filterDay)))
                                    <span>{{ __('All Time') }}</span>
                                @endif
                            </div>
                            <span class="mt-2">
                                            <svg class="w-2 h-1 lg:w-3 lg:h-2" xmlns="http://www.w3.org/2000/svg"
                                                 width="13" height="7" viewBox="0 0 13 7"
                                                 fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M6.89383e-08 1.21895L1.37054 1.63436e-08L6.5 4.5621L11.6295 1.3868e-07L13 1.21895L6.5 7L6.89383e-08 1.21895Z"
                                                      fill="#898989"/>
                                            </svg>
                                        </span>
                        </button>
                    </div>
                    <div x-show="dropdownOpen" @click="dropdownOpen = false"
                         class="fixed inset-0 h-full w-full z-10">
                    </div>
                    <div x-show="dropdownOpen"
                         class="absolute right-0 lg:w-168p w-24 border-t-0 border-gray-2 border bg-white z-20">
                        @foreach ($filterDay as $key => $value)
                            <a href="{{ request()->fullUrlWithQuery(['filter_day' => $key]) }}"
                               class="block whitespace-nowrap py-1 lg:py-2.5 lg:w-168p w-24 lg:text-sm text-xss roboto-medium text-gray-10 font-medium border-t-0 capitalize lg:h-47p hover:bg-gray-11 hover:text-gray-12">
                                @if (request('filter_day') == $key)
                                    <span
                                        class="text-green-1 {{ languageDirection() == 'ltr' ? 'ml-1.5 lg:ml-3' : 'mr-1.5 lg:mr-3' }} neg-transition-scale">✓</span>
                                    <span
                                        class="inline-block text-green-1 {{ languageDirection() == 'ltr' ? 'ml-1.5 lg:ml-3' : 'mr-1.5 lg:mr-3' }}">{{ $value }}</span>
                                @elseif(request('filter_day') == null && $key === 'all_time')
                                    <span
                                        class="text-green-1 {{ languageDirection() == 'ltr' ? 'ml-1.5 lg:ml-3' : 'mr-1.5 lg:mr-3' }} neg-transition-scale">✓</span>
                                    <span
                                        class="inline-block pb-2 text-green-1 {{ languageDirection() == 'ltr' ? 'lg:ml-1' : 'lg:mr-1' }}">{{ __('All Time') }}</span>
                                @else
                                    <span
                                        class="inline-block lg:py-1 py-0  {{ languageDirection() == 'ltr' ? 'ml-1.5 lg:ml-3.5' : 'mr-1.5 lg:mr-3.5' }}">{{ $value }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
<div class="lg:py-0 py-0">
    @if (count($orders) == 0)
        <div class="flex flex-col justify-center items-center lg:mt-216p my-90p">
                <span class="lg:w-93p lg:h-103p w-75p h-75p">
                    <svg xmlns="http://www.w3.org/2000/svg" width="93" height="103" viewBox="0 0 93 103" fill="none">
                        <path
                            d="M9.54483 0.301765C8.84073 0.4627 7.67393 0.865044 6.9296 1.22716C5.0587 2.13243 2.56417 4.62696 1.67901 6.47775C0.351276 9.19357 0.431745 6.75938 0.471979 49.1262L0.532331 87.6104L0.954791 88.5357C1.51807 89.7428 2.82569 91.0504 4.03272 91.6137C4.93799 92.0361 5.11905 92.0361 18.9396 92.0965C26.6243 92.1166 33.1423 92.0965 33.3837 92.0361C34.1482 91.8551 34.8321 90.9699 34.8321 90.1854C34.8321 89.441 34.4097 88.6565 33.8665 88.3748C33.6855 88.2943 27.248 88.1736 19.6034 88.1133L5.66221 88.0127L5.11905 87.4494L4.55577 86.9063V48.5227C4.55577 12.4727 4.57589 10.0988 4.91788 9.15333C5.40069 7.76524 6.56749 6.27657 7.8751 5.39142C10.0075 3.94298 7.99581 4.02345 41.7323 4.02345H72.0691L71.4857 4.86837C70.7413 5.9547 70.0976 7.22208 69.6751 8.42911C69.3734 9.27403 69.3331 12.5732 69.2325 43.4531L69.132 77.5518L68.6693 78.2961C68.1663 79.1209 66.8386 79.8652 65.8931 79.8652C65.0683 79.8451 63.7405 79.2215 63.2376 78.5777C63.0163 78.276 62.0507 75.701 61.0851 72.8242C59.2343 67.292 58.8118 66.4672 57.3232 65.3809C54.8487 63.5904 51.3081 63.9324 49.1556 66.2057C48.1497 67.2518 47.6066 68.5996 47.4054 70.551L47.2646 72.0195H41.9335C38.413 72.0195 36.4616 72.1 36.18 72.2408C34.6712 73.0254 34.6712 75.0371 36.18 75.8217C36.4616 75.9625 38.413 76.043 41.9536 76.043H47.3048V80.509C47.3048 85.6791 47.5663 89.4008 48.0089 91.1912C48.5319 93.1627 49.3769 95.3354 52.2536 102.115C52.314 102.215 52.6157 102.477 52.9577 102.678C53.8027 103.181 54.7683 102.96 55.4523 102.155C56.1765 101.29 56.096 100.868 54.2855 96.5625C52.6359 92.6397 52.0323 90.9297 51.7306 89.3606C51.5898 88.5357 51.4691 79.483 51.5294 70.8729C51.5294 69.8469 51.6099 69.525 52.0525 69.0221C52.9376 67.9559 54.7482 67.9961 55.4724 69.1025C55.6333 69.3439 56.5185 71.8184 57.464 74.6348C58.4095 77.4311 59.355 80.0061 59.5562 80.3481C60.7028 82.1787 63.0566 83.6473 65.1689 83.8283C67.6835 84.0697 70.4396 82.7621 71.888 80.6498C73.2962 78.5777 73.256 79.1813 73.256 59.567V41.9645L73.8796 42.568C75.1872 43.775 78.245 47.2754 78.9491 48.3416C80.8603 51.2184 82.1277 54.1957 82.8519 57.5352C83.1738 59.1043 83.214 60.4723 83.214 73.7295C83.214 86.9063 83.1738 88.3949 82.8519 90.3061C82.3892 92.9213 81.5241 95.8383 80.4579 98.4736C79.5124 100.727 79.4521 101.371 80.0355 102.155C80.82 103.221 82.4898 103.181 83.1939 102.095C84.0187 100.827 85.6079 96.3815 86.3321 93.2834C87.2374 89.4209 87.338 87.6305 87.338 73.4881C87.338 57.3742 87.2575 56.6098 85.1452 51.4195C83.4554 47.2754 81.7253 44.8815 76.8368 39.9125L73.256 36.2713V35.3459V34.4205L80.6591 34.3602C87.7202 34.2998 88.0823 34.2797 88.9675 33.8773C90.1745 33.3141 91.4821 32.0064 92.0454 30.7994C92.4478 29.8941 92.4679 29.6125 92.5282 20.2982C92.5886 9.63614 92.5282 8.95216 91.3212 6.47775C90.4361 4.62696 87.9415 2.13243 86.0907 1.24728C83.395 -0.0603409 85.5476 7.62939e-06 46.3995 0.0201263C17.1894 0.0201263 10.5708 0.0804749 9.54483 0.301765ZM83.5157 4.52637C84.8032 4.96896 86.312 6.17599 87.1771 7.44337C88.5249 9.39474 88.5651 9.87755 88.5048 20.0971L88.4445 29.1699L87.8812 29.7131L87.338 30.2764L80.2769 30.3367L73.2359 30.3971L73.2962 20.1776C73.3566 11.0443 73.3968 9.85743 73.7187 9.05274C74.5435 6.92032 76.7161 4.92872 78.8888 4.3252C80.1964 3.9631 82.1679 4.04356 83.5157 4.52637Z"
                            fill="#FF6E26"/>
                        <path
                            d="M13.6085 11.2455C12.6429 11.6881 12.0193 12.3318 11.5968 13.3176C11.1542 14.424 11.1542 24.201 11.5968 25.3074C12.0193 26.2932 12.6429 26.9369 13.6085 27.3795C14.3328 27.7215 14.9966 27.7617 19.6035 27.7617C25.3167 27.7617 25.699 27.7014 26.9462 26.4943C28.0326 25.4482 28.1935 24.4826 28.1935 19.3125C28.1935 14.1424 28.0326 13.1768 26.9462 12.1307C25.699 10.9236 25.3167 10.8633 19.6035 10.8633C14.9966 10.8633 14.3328 10.9035 13.6085 11.2455ZM24.1701 19.3125V23.7383H19.7443H15.3185V19.3125V14.8867H19.7443H24.1701V19.3125Z"
                            fill="#FF6E26"/>
                        <path
                            d="M36.1397 23.9599C34.6511 24.8249 34.6712 26.7763 36.2202 27.5608C37.6686 28.3052 39.4188 26.6153 38.7751 25.0864C38.6343 24.7243 38.3727 24.322 38.1917 24.1812C37.7491 23.819 36.6226 23.6983 36.1397 23.9599Z"
                            fill="#FF6E26"/>
                        <path
                            d="M45.3735 23.9391C44.2469 24.3817 43.925 26.1117 44.7699 27.0975L45.2528 27.6608L52.676 27.7211C56.7397 27.7613 60.3004 27.7211 60.5418 27.6608C60.8033 27.6004 61.2459 27.2986 61.5074 27.017C62.3725 26.0916 62.0506 24.5828 60.8436 23.9592C60.3205 23.6977 46.0373 23.6776 45.3735 23.9391Z"
                            fill="#FF6E26"/>
                        <path
                            d="M13.6085 35.3861C12.6429 35.8287 12.0193 36.4725 11.5968 37.4582C11.1542 38.5647 11.1542 48.3416 11.5968 49.448C12.0193 50.4338 12.6429 51.0775 13.6085 51.5201C14.3328 51.8621 14.9966 51.9023 19.6035 51.9023C25.3167 51.9023 25.699 51.842 26.9462 50.635C28.0326 49.5889 28.1935 48.6232 28.1935 43.4531C28.1935 38.283 28.0326 37.3174 26.9462 36.2713C25.699 35.0643 25.3167 35.0039 19.6035 35.0039C14.9966 35.0039 14.3328 35.0442 13.6085 35.3861ZM24.1701 43.4531V47.8789H19.7443H15.3185V43.4531V39.0274H19.7443H24.1701V43.4531Z"
                            fill="#FF6E26"/>
                        <path
                            d="M36.1397 48.1207C34.651 48.9254 34.6711 50.917 36.1799 51.6814C36.8036 52.0033 60.22 52.0033 60.8436 51.6814C61.5477 51.3193 61.9903 50.6555 61.9903 49.891C61.9903 49.1266 61.5477 48.4627 60.8436 48.1006C60.2401 47.7988 36.703 47.7988 36.1397 48.1207Z"
                            fill="#FF6E26"/>
                        <path
                            d="M13.6085 59.5268C12.6429 59.9693 12.0193 60.6131 11.5968 61.5988C11.1542 62.7053 11.1542 72.4822 11.5968 73.5887C12.0193 74.5744 12.6429 75.2182 13.6085 75.6607C14.3328 76.0027 14.9966 76.043 19.6035 76.043C25.3167 76.043 25.699 75.9826 26.9462 74.7756C28.0326 73.7295 28.1935 72.7639 28.1935 67.5938C28.1935 62.4236 28.0326 61.458 26.9462 60.4119C25.699 59.2049 25.3167 59.1445 19.6035 59.1445C14.9966 59.1445 14.3328 59.1848 13.6085 59.5268ZM24.1701 67.5938V72.0195H19.7443H15.3185V67.5938V63.168H19.7443H24.1701V67.5938Z"
                            fill="#FF6E26"/>
                        <path
                            d="M40.4247 88.6967C39.0768 89.9037 39.8614 92.0361 41.6719 92.0361C43.4825 92.0361 44.267 89.9037 42.9192 88.6967C42.5168 88.3346 42.0542 88.1133 41.6719 88.1133C41.2897 88.1133 40.827 88.3346 40.4247 88.6967Z"
                            fill="#FF6E26"/>
                    </svg>
                </span>
            @if (request('filter_day') != null || request('filter_status') != null)
                <p class="text-center dm-sans font-medium lg:text-32 text-lg text-black leading-10 mt-22p">{{ __('No order found!') }}</p>
            @else
                <p class="text-center dm-sans font-medium lg:text-32 text-lg text-black leading-10 mt-22p">{{ __('No Orders!') }}</p>
                <p class="text-center dm-sans font-medium lg:text-32 text-lg text-black leading-10">{{ __("You haven't ordered anything yet.") }}</p>
            @endif
        </div>
    @endif
</div>
<div>
    <div class="block mt-15p lg:hidden">
        @if (count($orders) > 0)
            @foreach ($orders as $order)
                <a href="{{ route('site.orderDetails', $order->reference) }}"
                   class="flex cursor-pointer justify-between p-15p border-t border border-gray-2">
                    <div>
                        <p class="capitalized text-gray-10 text-xs roboto-medium font-medium mb-1.5">{{ __('Order number') }}
                        </p>
                        <div class="flex items-center flex-wrap">
                            <p class="roboto-medium text-xl font-medium text-gray-12 mb-1.5">
                                {{ $order->reference }}</p>
                            <p class="{{ $order->payment_status == 'Paid' ? 'bg-green-5' : 'bg-orange-5' }} h-18p w-max justify-center text-white px-2 flex items-center rounded-sm mb-1.5 leading-3 roboto-medium font-medium text-xss whitespace-nowrap  {{ languageDirection() == 'ltr' ? 'ml-1' : 'mr-1' }}">{{ $order->payment_status == 'Paid' ? __('Paid') : __('Unpaid') }}</p>
                        </div>
                        <p class="roboto-medium font-medium text-gray-10 text-xs">
                            {{ formatDate($order->order_date) }}</p>
                    </div>
                    <div>
                        <p class="roboto-medium font-medium mb-3 text-gray-10 text-right">
                                <?php
                                list($r, $g, $b) = sscanf($order->orderStatus->color, "#%02x%02x%02x");
                                ?>
                            <span
                                class="bg-gray-11 text-gray-10 px-5 w-max py-1.5 text-center rounded text-xs"
                                style="color: {{ $order->orderStatus->color }}; background: rgba({{ $r . ',' . $g . ',' . $b . ', 0.1' }});">
                                    {{ optional($order->orderStatus)->name }}
                                </span>
                        </p>
                        <p class="roboto-medium font-medium text-gray-12 text-xl text-right dark:text-gray-2">
                            {{ optional($order->currency)->symbol . formatCurrencyAmount($order->total) }}
                        </p>
                    </div>
                </a>
            @endforeach
        @endif
    </div>
    <div class="mt-5">
        {{ $orders->onEachSide(1)->links('site.layouts.partials.pagination') }}
    </div>
</div>
