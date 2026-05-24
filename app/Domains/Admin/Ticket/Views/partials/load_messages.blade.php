@php
    $printedDates = [];
@endphp
@foreach($messages as $msg)
    @php
        $dateKey = $msg->date_key;
        $isSupport = $msg->user_id != $ticket->user_id;
    @endphp
    @if(!in_array($dateKey, $printedDates))
        <div class="datemention" data-date="{{ $dateKey }}"><span>{{ $dateKey }}</span></div>

        @php $printedDates[] = $dateKey; @endphp
    @endif    
    <div class="chat-message {{ $isSupport ? 'chat-right' : 'chat-left' }}">
        <p class="chat-user-name">
            {{ $msg->user->name }} ({{ $isSupport ? 'Support' : 'User' }}) , <span>{{ $msg->created_at->format(config('constant.date_format.time')) }}</span>
        </p>
        <p class="user-message">{{ $msg->message }}</p>
    </div>
@endforeach
