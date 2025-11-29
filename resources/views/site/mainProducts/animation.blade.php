<div class="flex justify-center">
    <div class="w-full mt-2.5 pb-14 hidden md:block">
        <div class="flex justify-end md:justify-between">
            <span class=" dm-sans text-lg hidden md:flex justify-items-center {{ languageDirection() == 'ltr' ? 'md:pl-30p text-left' : 'md:pr-30p text-right' }} my-3 leading-6 text-gray-12 font-medium md:w-1/3 xl:w-1/2" id="found_total_item_animation">
            </span>
            <nav class="text-right whitespace-nowrap">
                <button class="rtl-direction-space-left mt-2">
                    <span class="{{ languageDirection() == 'ltr' ? 'mr-4' : 'ml-4' }} text-sm roboto-medium text-gray-12 hidden md:inline-block">{{ __('Sort By') }}:</span>
                    <div class="filter-dropdown dropdown rounded shadow-none border relative z-30">
                       <div class="select flex justify-between items-center">
                             <p class="msg roboto-medium animation_sort_by"> {{ __('Price Low to High') }} </p>
                             <svg width="7" height="4" viewBox="0 0 7 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.93933e-08 0.696543L0.737986 8.80039e-09L3.5 2.60691L6.26201 7.46738e-08L7 0.696543L3.5 4L3.93933e-08 0.696543Z" fill="#898989"></path>
                            </svg>
                        </div>
                        <ul class="dropdown-menu">
                            <li id="Price Low to High" class="sort_by primary-bg-color text-gray-12">
                             <a class="roboto-medium text-xs">{{ __('Price Low to High') }}</a>
                             </li>
                            <li id="Price High to Low" class="sort_by ">
                                 <a class="roboto-medium text-xs">{{ __('Price High to Low') }}</a>
                            </li>
                             <li id="Avg. Ratting" class="sort_by ">
                                 <a class="roboto-medium text-xs">{{ __('Avg. Ratting') }}</a>
                             </li>
                         </ul>
                     </div>
                 </button>

                 <button class="{{ languageDirection() == 'ltr' ? 'ml-1.5' : 'mr-1.5' }} hidden">
                     <div class="mb-3 flex items-center c-select relative">
                         <span class="{{ languageDirection() == 'ltr' ? 'mr-2.5' : 'ml-2.5' }} text-sm roboto-medium text-gray-12">{{ __('Showing') }}:</span>
                         <select class="mi form-select w-11 appearance-none block px-3 py-1.5 text-sm roboto-regular font-normal text-gray-10 bg-white bg-clip-padding bg-no-repeat border border-solid border-gray-200 rounded-sm transition-all ease m-0" aria-label="Default select example">
                             <option value="10">10</option>
                             <option value="25">25</option>
                             <option value="50">50</option>
                             <option value="100">100</option>
                         </select>
                         <div class="absolute {{ languageDirection() == 'ltr' ? 'right-2' : 'left-2' }}">
                             <svg width="7" height="4" viewBox="0 0 7 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M3.93933e-08 0.696543L0.737986 8.80039e-09L3.5 2.60691L6.26201 7.46738e-08L7 0.696543L3.5 4L3.93933e-08 0.696543Z" fill="#898989"></path>
                             </svg>
                         </div>

                     </div>
                 </button>

             </nav>
        </div>
        {{--Web Loader --}}
        <div id="res-loader" class="flex justify-center mt-174 res-loader">
            <svg class="animate-spin text-gray-700 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="#000" stroke-width="3"></circle>
                <path class="opacity-75" fill="#fff" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
    </div>
</div>
{{-- for mobile --}}
<div class="md:hidden">
    <div class="flex justify-between mt-2.5">
            <nav class="{{ languageDirection() == 'ltr' ? 'text-right' : 'text-left' }}">
                <button class="rtl-direction-space-left mt-2">
                    <span class="{{ languageDirection() == 'ltr' ? 'mr-5' : 'ml-5' }} text-sm roboto-medium text-gray-12 hidden md:inline-block">{{ __('Sort By:') }}</span>
                    <div class="filter-dropdown dropdown rounded shadow-none border relative z-30">
                        <div class="select flex justify-between items-center">
                            <p class="msg roboto-medium animation_sort_by"> {{ __('Price Low to High') }} </p>
                            <svg width="7" height="4" viewBox="0 0 7 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.93933e-08 0.696543L0.737986 8.80039e-09L3.5 2.60691L6.26201 7.46738e-08L7 0.696543L3.5 4L3.93933e-08 0.696543Z" fill="#898989"/>
                            </svg>

                        </div>
                        <ul class="dropdown-menu">
                            <li id="Price Low to High" class="sort_by primary-bg-color text-gray-12">
                                <a class="roboto-medium text-xs">{{ __('Price Low to High') }}</a>
                            </li>
                            <li id="Price High to Low" class="sort_by">
                                <a class="roboto-medium text-xs">{{ __('Price High to Low') }}</a>
                            </li>
                            <li id="Avg. Ratting" class="sort_by">
                                <a class="roboto-medium text-xs">{{ __('Avg. Ratting') }}</a>
                            </li>
                        </ul>
                    </div>
                </button>

                <button class="rtl-direction-space-left mt-2 mb-3 hidden md:inline-block">
                    <span class="{{ languageDirection() == 'ltr' ? 'mr-5' : 'ml-5' }} text-sm roboto-medium text-gray-12">{{ __('Showing') }}:</span>
                    <div class="dropdown rounded shadow-none border relative z-30 showing-width">
                        <div class="select flex justify-between items-center">
                            <p class="msg roboto-medium animation_showing"> 10 </p>
                            <svg width="7" height="4" viewBox="0 0 7 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.93933e-08 0.696543L0.737986 8.80039e-09L3.5 2.60691L6.26201 7.46738e-08L7 0.696543L3.5 4L3.93933e-08 0.696543Z" fill="#898989"/>
                            </svg>

                        </div>
                        <ul class="dropdown-menu show-list">
                            <li id="10" class="Showing text-center primary-bg-color text-gray-12">
                                <a class="roboto-medium text-xs">10</a>
                            </li>
                            <li id="25" class="Showing">
                                <a class="roboto-medium text-xs">25</a>
                            </li>
                            <li id="50" class="Showing">
                                <a class="roboto-medium text-xs">50</a>
                            </li>
                            <li id="100" class="Showing">
                                <a class="roboto-medium text-xs">100</a>
                            </li>
                        </ul>
                    </div>
                </button>

                <button class="{{ languageDirection() == 'ltr' ? 'ml-1.5' : 'mr-1.5' }} hidden">
                    <div class="mb-3 flex items-center c-select relative">
                        <span class="{{ languageDirection() == 'ltr' ? 'mr-2.5' : 'ml-2.5' }} text-sm roboto-medium text-gray-12">{{ __('Showing') }}:</span>
                        <select class="mi form-select w-11 appearance-none block px-3 py-1.5 text-sm roboto-regular font-normal text-gray-10 bg-white bg-clip-padding bg-no-repeat border border-solid border-gray-200 rounded-sm transition-all ease m-0 animation_showing" aria-label="Default select example">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                        <div class="absolute {{ languageDirection() == 'ltr' ? 'right-2' : 'left-2' }}">
                            <svg width="7" height="4" viewBox="0 0 7 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.93933e-08 0.696543L0.737986 8.80039e-09L3.5 2.60691L6.26201 7.46738e-08L7 0.696543L3.5 4L3.93933e-08 0.696543Z" fill="#898989"/>
                            </svg>
                        </div>

                    </div>
                </button>

                <button type="button" class="mx-1 sm:inline-block text-gray-200 {{ languageDirection() == 'ltr' ? 'md:ml-3' : 'md:mr-3' }} duration-700" x-on:click="layout = 'grid'"
                        x-bind:class="{'text-gray-10': layout === 'grid'}">
                    <svg class="-mb-5p" width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 0H5.42857V5.42857H0V0Z" fill="currentColor"/>
                        <path d="M6.78564 0H12.2142V5.42857H6.78564V0Z" fill="currentColor"/>
                        <path d="M13.5713 0H18.9999V5.42857H13.5713V0Z" fill="currentColor"/>
                        <path d="M13.5713 6.78564H18.9999V12.2142H13.5713V6.78564Z" fill="currentColor"/>
                        <path d="M0 13.5715H5.42857V19.0001H0V13.5715Z" fill="currentColor"/>
                        <path d="M6.78564 13.5715H12.2142V19.0001H6.78564V13.5715Z" fill="currentColor"/>
                        <path d="M13.5713 13.5715H18.9999V19.0001H13.5713V13.5715Z" fill="currentColor"/>
                        <path d="M0 6.78564H5.42857V12.2142H0V6.78564Z" fill="currentColor"/>
                        <path d="M6.78564 6.78564H12.2142V12.2142H6.78564V6.78564Z" fill="currentColor"/>
                    </svg>
                </button>

                <button type="button" class="mx-1 py-3 sm:inline-block text-gray-200 duration-700" x-on:click="layout = 'list'"
                        x-bind:class="{'text-gray-10': layout === 'list'}">
                    <svg class="-mb-5p" width="24" height="19" viewBox="0 0 24 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.78564 0H23.0714V5.42857H6.78564V0Z" fill="currentColor"/>
                        <path d="M0 0H5.42857V5.42857H0V0Z" fill="currentColor"/>
                        <path d="M0 6.78564H5.42857V12.2142H0V6.78564Z" fill="currentColor"/>
                        <path d="M0 13.5715H5.42857V19.0001H0V13.5715Z" fill="currentColor"/>
                        <path d="M6.78564 6.78564H23.0714V12.2142H6.78564V6.78564Z" fill="currentColor"/>
                        <path d="M6.78564 13.5715H23.0714V19.0001H6.78564V13.5715Z" fill="currentColor"/>
                    </svg>
                </button>

            </nav>
    </div>
     {{--Web Loader --}}
        <div id="res-loader" class="flex justify-center mt-173p">
            <svg class="animate-spin text-gray-700 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="#000" stroke-width="3"></circle>
                <path class="opacity-75" fill="#fff" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
</div>

