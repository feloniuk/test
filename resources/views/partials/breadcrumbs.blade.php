@if (count($breadcrumbs))

    <div class="breadcrumb flex items-center ml-6 mt-1">
        @foreach ($breadcrumbs as $breadcrumb)

            @if (!$loop->first && !$loop->last)

                <a href="{{ $breadcrumb->url }}" class="breadcrumb-item flex items-center"> <b>{{$breadcrumb->title}}
                        > </b></a>

            @elseif ($breadcrumb->url && !$loop->last)
                <a href="{{ $breadcrumb->url }}" class="breadcrumb-item flex items-center">
                <span class="inline-block align-middle mr-1 mb-1">
                    <svg class="w-4 h-4 text-gray-800 dark:text-white" aria-hidden="true"
                         xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 8v10a1 1 0 0 0 1 1h4v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5h4a1 1 0 0 0 1-1V8M1 10l9-9 9 9"/>
                    </svg>
                </span>
                   <b> Home ></b>
                </a>

            @else
                <a class="breadcrumb-item active">  {{ $breadcrumb->title }}</a>
            @endif
        @endforeach
    </div>

@endif
