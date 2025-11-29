<div id="all-categories-wrapper" class="all-categories-wrapper custom-animated flex w-full h-max fixed hidden">
    <div id="categories-wrapper" class=" categories-wrapper  lg:w-2/12 w-3/12 px-2 overflow-y-auto h-full bg-white absolute top-0 left-0 rounded-lg hidden border {{languageDirection() == 'ltr' ? 'border-r-0 border-l-0 rounded-r-none' : ' border-r-0 border-l-0 rounded-l-none'}} border-black">
        <svg id="parentSpinner" class="absolute top-1/2 left-1/2 hidden" width="48" height="48" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_ajPY{transform-origin:center;animation:spinner_AtaB .75s infinite linear}@keyframes spinner_AtaB{100%{transform:rotate(360deg)}}</style><path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z" opacity=".25"/><path d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" class="spinner_ajPY"/></svg>
{{--
        <ul class="parent-category-list categories-list overflow-x-hidden h-full">
--}}

{{--
            @foreach($categories as $category)
                @php $checkChildCategory =count($category->childrenCategories) @endphp
                <li class="border-b" data-id="{{$category->id}}">
                    <button class="text-left outline-none focus:outline-none w-full" >
                        <div class="primary-bg-hover">
                            <a class="title-font font-medium text-sm"
                               href="{{ route('site.productSearch', ['categories' => $category->slug]) }}">
                                <div
                                    class="flex items-center justify-between w-full categories-menu h-12 {{ languageDirection() == 'ltr' ? 'pl-5 pr-4' : 'pr-5 pl-4 ' }}">
                                    <div class="flex justify-center items-center">
                                        <div class="h-5 w-5">
                                            <img class="h-full neg-transition-scale" src="{{ $category->fileUrl() }}" alt="{{ __('Image') }}">
                                        </div>
                                        <span
                                            class="text-sm cursor-pointer text-one {{ languageDirection() == 'ltr' ? 'pl-3' : 'pr-3' }}">
                                                                    {{ trimWords( $category->name, 25) }}
                                                                </span>
                                    </div>
                                    @if ($checkChildCategory)
                                        <span class="{{ languageDirection() == 'ltr' ? '' : 'neg-transition-scale' }} child-category-arrow">
                                                                    <svg class="fill-current h-4 w-4"
                                                                         xmlns="http://www.w3.org/2000/svg"
                                                                         viewBox="0 0 20 20">
                                                                        <path
                                                                            d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                                                    </svg>
                                                                </span>
                                    @endif

                                </div>

                            </a>
                        </div>
                    </button>

                </li>

            @endforeach
--}}
{{--
        </ul>
--}}
    </div>



    <div id="child-categories-wrapper" class=" child-categories-wrapper w-7/12  overflow-y-auto h-max bg-white absolute top-0 left-0 border rounded-lg {{languageDirection() =='ltr' ? 'border-l-0 rounded-l-none' : 'border-r-0 rounded-r-none'}}  border-black  px-10 ">
        <div class=" grid-container grid gap-4 gap-x-12 xl:gap-x-16
            ">
            <svg id="childSpinner" class="absolute top-1/2 left-1/2 hidden" width="48" height="48" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_ajPY{transform-origin:center;animation:spinner_AtaB .75s infinite linear}@keyframes spinner_AtaB{100%{transform:rotate(360deg)}}</style><path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z" opacity=".25"/><path d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" class="spinner_ajPY"/></svg>

            {{--
                        @foreach($categories as $category)
                            @php $checkChildCategory = count($category->childrenCategories) @endphp
                            @if($checkChildCategory)
                                @foreach($category->childrenCategories as $childCategory)

                                    <ul class="categories-list categories-child-list hidden @if($loop->index > 4)  mb-1 @endif -mb-4"  data-parent-category="{{$category->id}}">
                                        @if(count($childCategory->categories) > 0)
                                            <li class="text-black-10 w-max {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                                <button
                                                    class="w-full category-hover flex items-center outline-none focus:outline-none px-2 {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                                    <div
                                                        class="w-max flex-shrink-0 md:mx-0 mx-auto text-center  py-2 relative {{ languageDirection() == 'ltr' ? 'md:text-left' : 'md:text-right' }}">
                                                        <a href="{{ route('site.productSearch', ['categories' => $childCategory->slug]) }}"
                                                           class="flex title-font font-medium items-center justify-center m-1 md:justify-start {{ languageDirection() == 'ltr' ? 'ml-2' : 'mr-2' }}">
                                                            <span class="text-md cursor-pointer text-one {{ languageDirection() == 'ltr' ? 'ml-2' : 'mr-2' }}">{{ trimWords( $childCategory->name, 30) }}</span>
                                                        </a>
                                                    </div>
                                                </button>
                                                <ul class="categories-list categories-nested-list  overflow-hidden categories-child-height ">
                                                    @foreach ($childCategory->categories as $grandChildCategory)
                                                        <li class="text-gray-10 w-max {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                                            <button
                                                                class="w-nax category-hover flex items-center outline-none focus:outline-none px-2 {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                                                <div
                                                                    class="w-max  flex-shrink-0 md:mx-0 mx-auto text-center   relative {{ languageDirection() == 'ltr' ? 'md:text-left' : 'md:text-right' }}">
                                                                    <a href="{{ route('site.productSearch', ['categories' => $grandChildCategory->slug]) }}"
                                                                       class="flex title-font font-medium items-center justify-center m-1 md:justify-start">
                                                                                                    <span
                                                                                                        class="text-sm cursor-pointer text-one {{ languageDirection() == 'ltr' ? 'ml-2' : 'mr-2' }}">
                                                                                                        {{ trimWords( $grandChildCategory->name, 30) }}
                                                                                                    </span>
                                                                    </a>
                                                                </div>
                                                            </button>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                @if(count($childCategory->categories) > 5)
                                                    <a href="javascript;" class=" text-blue-600 show-more-category-list ml-5 underline text-sm cursor-pointer {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}"> {{__('Show more')}}</a>
                                                @endif

                                            </li>
                                        @else
                                            <li class="text-gray-10 w-max {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                                <button
                                                    class="w-nax category-hover flex items-center outline-none focus:outline-none px-2 {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}">
                                                    <div
                                                        class="w-max h-12 flex-shrink-0 md:mx-0 mx-auto text-center  py-2 relative {{ languageDirection() == 'ltr' ? 'md:text-left' : 'md:text-right' }}">
                                                        <a href="{{ route('site.productSearch', ['categories' => $childCategory->slug]) }}"
                                                           class="flex title-font font-medium items-center justify-center m-1 md:justify-start">
                                                                                                    <span
                                                                                                        class="text-sm cursor-pointer text-one {{ languageDirection() == 'ltr' ? 'ml-3' : 'mr-3' }}">
                                                                                                        {{ trimWords( $childCategory->name, 30) }}
                                                                                                    </span>
                                                        </a>
                                                    </div>
                                                </button>
                                            </li>

                                        @endif

                                    </ul>

                                @endforeach
                            @endif
                        @endforeach
            --}}
        </div>
    </div>

</div>

<script>

</script>


<div class="fixed z-50 top-0 left-0 bg-darken-4 hidden w-full h-full" id="overlay-category"></div>

