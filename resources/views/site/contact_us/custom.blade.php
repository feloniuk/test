<x-mail::message>
# Introduction
    # {{ $subject }}
    Email: {{ $email }}
The body of your message.
    {{ $msg }}
<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
{{--@component('mail::message')--}}
{{--    --}}
{{--        # {{ $subject }}--}}

{{--    {{ $body }}--}}

{{--    Thanks,<br>--}}
{{--    {{ config('app.name') }}--}}
{{--@endcomponent--}}

