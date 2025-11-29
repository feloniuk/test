@if (!empty($contacts))
    <div class="chat-sidebar-users">
        @foreach ($contacts as $contact)
            @php
                $vendor = $contacts->vendors->where('user_id', $contact->receiver_id)->first();

                $chatUserId = auth()->id() == $contact->receiver_id ? 'shop_' . $contact->sender_id : 'shop_' . $contact->receiver_id;
            @endphp
{{--        @dd(request()->has('active'),request('active'),   $chatUserId)--}}
            <div class="chat-sidebar-user {{ (isset($chat) && $contact->id == $chat->id) || ((request()->has('active') && request('active') == $chatUserId)) ? 'chat-user-active' : '' }} {{ $contact->lastMessage->receiver_id == auth()->id() && $contact->lastMessage->is_read == 0 ? 'chat-inbox-unread' : '' }}"
                id="{{ $chatUserId }}"
                data-url="{{ route('chat.getConversations', ['thread_id' => base64_encode($contact->id)]) }}">
                <div class="chat-sidebar-user-img">
{{--                    @dd(optional($vendor)->logo)->fileUrl())--}}
                    <img class="chat-sidebar-img"
                        src="{{ $contact->sendByMe() ? (is_null(optional(optional($vendor)->logo)->fileUrl()) ? asset('dist/img/avatarUser.png') : optional(optional($vendor)->logo)->fileUrl()) : optional($contact->sender)->fileUrl() }}" />
                </div>
                <div class="chat-sidebar-user-details">
                    <div class="chat-sidebar-user-name">
                        {{ $contact->sendByMe() ? optional($vendor)->name : optional($contact->sender)->name }}</div>
                    @php
                        $stripped_message = strip_tags($contact->lastMessage->message);
                    @endphp
                    @if ($contact->lastMessage)
                        <div class="chat-sidebar-user-text">
                            @if ($contact->lastMessage->sender_id == auth()->id())
                                {{ __('You') }}:
                            @endif
                            {{ $stripped_message }}
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
