
@foreach($category->childrenCategories as $childCategory)
    <ul class="categories-list categories-child-list @if($loop->index > 4)  mb-1 @endif -mb-4"  data-parent-category="{{$category->id}}">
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
                    <a href="{{route("all.categories")}}" class=" text-blue-600 show-more-category-list ml-5 underline text-sm cursor-pointer {{ languageDirection() == 'ltr' ? 'text-left' : 'text-right' }}"> {{__('Show more')}}</a>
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
