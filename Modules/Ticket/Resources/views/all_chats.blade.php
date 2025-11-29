@php

$layout = request()->layout;
$classesForUnreadCount = 'ml-5';
$textClasses = languageDirection() == 'ltr' ? 'flex' : 'flex';
$linkClasses = 'text-blue-600 underline font-bold';
if($layout == 'vendor.layouts.app'){
    $classesForUnreadCount = 'ms-2';
    $textClasses = 'd-flex';
    $linkClasses = 'btn-primary text-decoration-underline fw-bold bg-transparent';
}
 @endphp
@extends($layout)

@section('page_title', __('Chat'))


@section('content')
    @php
        $messages = '';
        $messageCount = 0;
        if (!empty(Auth::user()->id)) {
            $contacts = Modules\Ticket\Http\Models\Chat::getMyContactListWithLastMessage();
            $messageCount = Modules\Ticket\Http\Models\Message::totalUnreadMessages();
        }
    @endphp


    <div class="row">

        <div class="chat-parent-container mt-10 mb-10">
            <div class="chat-view-container {{--chat-hidden--}}" data-refreshurl="{{ route('chat.inbox-refresh') }}">
                <div class="chat-view-header">
                    <div class="chat-view-header-text">
                        <svg class="chat-message-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 19"
                             fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M7.94606 4.0182e-07H10.0539C11.4126 -1.49762e-05 12.5083 -2.74926e-05 13.3874 0.0894005C14.2948 0.181709 15.0817 0.377504 15.7779 0.842653C16.3238 1.20745 16.7926 1.6762 17.1573 2.22215C17.6225 2.91829 17.8183 3.70523 17.9106 4.61264C18 5.49173 18 6.58738 18 7.94604V8.05396C18 9.41262 18 10.5083 17.9106 11.3874C17.8183 12.2948 17.6225 13.0817 17.1573 13.7778C16.7926 14.3238 16.3238 14.7926 15.7778 15.1573C15.1699 15.5636 14.4931 15.7642 13.7267 15.8701C13.1247 15.9534 12.4279 15.9827 11.6213 15.9935L10.7889 17.6584C10.0518 19.1325 7.94819 19.1325 7.21115 17.6584L6.37872 15.9935C5.57211 15.9827 4.87525 15.9534 4.2733 15.8701C3.50685 15.7642 2.83014 15.5636 2.22215 15.1573C1.6762 14.7926 1.20745 14.3238 0.842653 13.7778C0.377504 13.0817 0.181709 12.2948 0.0894005 11.3874C-2.74926e-05 10.5083 -1.49762e-05 9.41261 4.0182e-07 8.05394V7.94606C-1.49762e-05 6.58739 -2.74926e-05 5.49174 0.0894005 4.61264C0.181709 3.70523 0.377504 2.91829 0.842653 2.22215C1.20745 1.6762 1.6762 1.20745 2.22215 0.842653C2.91829 0.377504 3.70523 0.181709 4.61264 0.0894005C5.49174 -2.74926e-05 6.58739 -1.49762e-05 7.94606 4.0182e-07ZM4.81505 2.07913C4.06578 2.15535 3.64604 2.29662 3.33329 2.50559C3.00572 2.72447 2.72447 3.00572 2.50559 3.33329C2.29662 3.64604 2.15535 4.06578 2.07913 4.81505C2.00121 5.58104 2 6.57472 2 8C2 9.42527 2.00121 10.419 2.07913 11.1849C2.15535 11.9342 2.29662 12.354 2.50559 12.6667C2.72447 12.9943 3.00572 13.2755 3.33329 13.4944C3.60665 13.6771 3.96223 13.8081 4.54716 13.889C5.14815 13.9721 5.92075 13.9939 7.00436 13.9986C7.40885 14.0004 7.75638 14.2421 7.91233 14.5886L9 16.7639L10.0877 14.5886C10.2436 14.2421 10.5912 14.0004 10.9956 13.9986C12.0792 13.9939 12.8518 13.9721 13.4528 13.889C14.0378 13.8081 14.3933 13.6771 14.6667 13.4944C14.9943 13.2755 15.2755 12.9943 15.4944 12.6667C15.7034 12.354 15.8446 11.9342 15.9209 11.1849C15.9988 10.419 16 9.42527 16 8C16 6.57472 15.9988 5.58104 15.9209 4.81505C15.8446 4.06578 15.7034 3.64604 15.4944 3.33329C15.2755 3.00572 14.9943 2.72447 14.6667 2.50559C14.354 2.29662 13.9342 2.15535 13.1849 2.07913C12.419 2.00121 11.4253 2 10 2H8C6.57473 2 5.58104 2.00121 4.81505 2.07913Z"
                                  fill="#FFFFFF"></path>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M5 6C5 5.44772 5.44772 5 6 5L12 5C12.5523 5 13 5.44772 13 6C13 6.55228 12.5523 7 12 7L6 7C5.44772 7 5 6.55228 5 6Z"
                                  fill="#FFFFFF"></path>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M5 10C5 9.44772 5.44772 9 6 9H9C9.55228 9 10 9.44772 10 10C10 10.5523 9.55228 11 9 11H6C5.44772 11 5 10.5523 5 10Z"
                                  fill="#FFFFFF"></path>
                        </svg>
                        <span class="text-white">{{ __('Messages') }}</span>
                        @auth
                            <span class="chat-unread-count {{$classesForUnreadCount}} {{ $messageCount > 0 ? 'flex' : '' }}">{{ $messageCount }}</span>
                        @endauth
                    </div>
                </div>
                <div class="chat-view-body relative">
                    @include('ticket::pieces.sidebar')
                    @include('ticket::pieces.chat-history')
                </div>
            </div>

        </div>
    </div>

    <div style="text-align: center; height: 150px; display: grid; align-items: center; justify-content: center;">
    <div style="{{languageDirection() == 'ltr' ? 'margin-left:auto;' : 'margin-right:auto'}}" class="row  mt-10 mb-10 {{$textClasses}}">
        <div class="col">
            <h3 class="font-bold text-xl">
                Notice:
            </h3>
            <p>
                To keep the Coolorca marketplace functioning effectively, we know it is important for members to be able to communicate easily with each other. However, to keep
            </p>
            <p>
                everyone in our community safe we have guidelines and policies that cover how you communicate. We don't allow our members to send each other spam. Please read <a class="{{$linkClasses}}" href="https://www.coolorca.com/Member-to-member%20contact%20policy/policies"> here.
                </a></p>
        </div>
    </div>
    </div>


@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('Modules/Ticket/Resources/assets/css/chat-widget.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('dist/js/xss.js') }}"></script>
    <script src="{{ asset('Modules/Ticket/Resources/assets/js/chat.js') }}"></script>
@endpush
