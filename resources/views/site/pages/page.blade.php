@extends('../site/layouts.app')

@section('page_title', !is_null($page->meta_title) ? $page->meta_title : $page->name)

@section('seo')
    @include('site.pages.seo')
@endsection

@section('css')
    @if ($page->css)
        <style>
            {!! $page->css !!}
        </style>
    @endif
@endsection

@section('content')

    @if ($page->css)


        <div>
        {!! $page->description !!}
    </div>
    @else
    <section class="text-gray-600 body-font">
        <div class="mx-4 lg:mx-4 xl:mx-32 2xl:mx-64 3xl:mx-92">
            <div class="flex flex-col text-center w-full mb-10 mt-10">
                <h1 class="sm:text-3xl text-2xl font-medium title-font mb-4 text-gray-900">{{ $page->name }}</h1>
            </div>
            <div class="blog-page-description">
                {!! $page->description !!}
            </div>
        </div>
    </section>
    @endif
@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let forms = document.querySelectorAll('form'),
                csrfToken = '{!! @csrf_token() !!}';
            if(forms.length > 0 ) {
                forms.forEach(function (form){
                    if(!existsCSRF(form)){

                        setCSRF(form)
                    }
                });
            }


            function setCSRF(form) {
                let CSRFInput = document.createElement('input');
                CSRFInput.type = 'hidden';
                CSRFInput.value = `${csrfToken}`;
                CSRFInput.name = '_token';


                form.prepend(CSRFInput)
            }




            function existsCSRF(form){
                return form.querySelector('input[name="_token"]') != null;
            }

        });
    </script>
@endpush
