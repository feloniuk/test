@php
        $preference = json_decode(preference('sso_service'));
@endphp
@if (is_array($preference) && count($preference) > 0)
<div>
    <div class="md:mt-18p text-lg items-center">
        <hr class="border border-gray-2" style="width:100%">
            <p class="roboto-regular text-center text-sm md:text-base px-3 md:px-5 leading-5 whitespace-nowrap" style="position:relative; top: 7px">
                {{ __('Sign in with other account') }}
            </p>
        <!-- <hr class="border border-gray-2"> -->
    </div>
        <div class="flex gap-x-2.5 md:gap-x-5 justify-center md:justify-between md:mt-5 mt-4">
            @if (in_array('Google', $preference))
                <a href="{{ route('login.google') }}"
                    class="flex justify-center items-center rounded px-2 md:px-65p transition ease-in-out duration-200 bg-reds-1 hover:bg-reds-4 w-212px">
                        <span class="mr-1.5 md:mr-2.5 ml-1.5 md:ml-2.5">
                            <svg class="h-3 md:h-4 md:w-4 neg-transition-scale" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M7.86666 6.26667V9.6H12.4C11.7333 11.4 10 12.6 8 12.6C5.4 12.6 3.33333 10.5333 3.33333 7.93333C3.33333 5.33333 5.4 3.26667 8 3.26667C9 3.26667 9.93334 3.6 10.7333 4.13333L11 4.33333L13 1.73333L12.7333 1.53333C11.3333 0.533333 9.73333 0 8 0C3.6 0 0 3.6 0 8C0 12.4 3.6 16 8 16C12.4 16 16 12.4 16 8V6.33333H7.86666V6.26667Z" fill="white" />
                            </svg>
                        </span>
                        <span class="roboto-regular text-xs md:text-lg leading-5 text-white py-2 md:py-3 relative rounded">
                            {{ __('Google') }}
                        </span>
                </a>
            @endif
            @if (in_array('Facebook', $preference))
                <a href="{{ route('login.facebook') }}"
                    class="flex justify-center items-center px-2 md:px-16 rounded transition ease-in-out duration-200 bg-blues-2 hover:bg-blues-3 w-212px">
                        <span class="{{ languageDirection() == 'ltr' ? 'mr-1.5 md:mr-2.5' : 'ml-1.5 md:ml-2.5' }}">
                            <svg class="h-3 md:h-4 neg-transition-scale" xmlns="http://www.w3.org/2000/svg" width="9" height="17" viewBox="0 0 9 17" fill="none">
                                <path d="M5.84172 16.9999V9.2454H8.4952L8.89246 6.22333H5.84172V4.29384C5.84172 3.4189 6.08944 2.82258 7.3686 2.82258L9 2.82184V0.118952C8.71772 0.0822564 7.74938 0 6.62277 0C4.27066 0 2.66034 1.40829 2.66034 3.99469V6.22342H0V9.24548H2.66026V17L5.84172 16.9999Z" fill="white" />
                            </svg>
                        </span>
                        <span
                            class="roboto-regular text-xs md:text-lg leading-5 text-white py-2 md:py-3 relative rounded">
                                {{ __('Facebook') }}
                        </span>
                </a>
            @endif
    </div>
    <hr class="border border-gray-2 mt-3" style="width:100%">
</div>
@endif
