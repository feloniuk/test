<div class="hidden md:block shadow lg:w-full md:w-full sidebar-shadow bg-white sticky top-10 left-0 border border-orange-5">
    <?php
    $menus = Modules\MenuBuilder\Http\Models\MenuItems::menus(2);
    ?>
    <div class="overflow-y-scroll sm:h-4/5 h-3/4 h-85-percentage middle-sidebar-scroll">
        <div class="md:flex h-full">
            <div class="flex-col w-full lg:mt-0 mt-5 flex">
                @foreach ($menus as $menu)
                    @if ($menu->label_name == 'Be a seller' &&
                        auth()->user()->role()->slug != 'customer')
                        @continue
                    @endif
{{--                    @if (!$loop->last)--}}
                        <a class="menu-item__link border-b hover:bg-orange-5 hover:text-white {{languageDirection() == 'ltr' ? 'pl-3' : 'pr-3'}} flex items-center {{ $menu->isLinkActive() ? 'bg-orange-5 text-white' : 'text-black' }}"  href='{{ $menu->url('user') }}'>
                            <i class=" {{ $menu->icon }} {{ languageDirection() == 'ltr' ? '' : ' neg-transition-scale' }} md:text-lg xl:text-xl mr-4  {{ $menu->isLinkActive() ? 'text-white border-white' : 'border-black text-black' }} "></i>

                            <span class="dm-sans font-medium md:text-lg xl:text-xl flex items-center group-hover:text-white  h-14 w-full pr-6 ">{{ $menu->label_name }}</span>
                        </a>
{{--                    @endif--}}
                @endforeach
            </div>
        </div>
    </div>

</div>
