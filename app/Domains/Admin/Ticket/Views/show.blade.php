@extends('Layouts::app')
@section('title', __('cruds.ticket.title'))

@section('custom_css')
@endsection

@section('main-content')

    <div class="row">
        <div class="col-12">
            <div class="top_breadcream mb-2 mt-2">
                <a href="{{ route('ticket-users.index') }}" title="{{ trans('cruds.ticket.title') }}">{{ trans('cruds.ticket.title') }}</a> / {{ $ticket->ticket_number }}
            </div>
            <div class="page-title-box">
                <h4 class="page-title mb-3">Ticket Information</h4>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-3">
                <div class="card-body ticket-box">
                    {{-- Ticket Info --}}
                    <div class="ticket-info">
                        <div class="ticket-info-bottom">
                            <div class="ticket-info-left">
                                <div>{{ $ticket->ticket_number }} <span>({{ $ticket->user->name }})</span></div>
                                <div>{{ $ticket->user->email }}</div>
                            </div>
                            <div class="ticket-info-right">
                                <div class="info_date_area">
                                    <label>Created At:</label>
                                    <div>{{ $ticket->created_at->format('d M Y h:i A') }}</div>
                                </div>
                                
                                 @php 
                                    $isClosed = $ticket->status === 'closed';
                                @endphp

                                {{-- If ticket is OPEN → show toggle --}}
                                @if(!$isClosed)
                                    <div class="checkbox switch">
                                        <label>
                                            <input 
                                                type="checkbox" 
                                                class="switch-control ticket_status"  
                                                data-ticket_id="{{ $ticket->uuid }}"  
                                                checked
                                            />
                                            <span class="switch-label" data-on="Closed" data-off="Open"></span>
                                        </label>
                                    </div>
                                @endif

                                {{-- If ticket is CLOSED → show badge --}}
                                @if($isClosed)
                                <div class="info_date_area">
                                    <label>Closed At:</label>
                                    <div>{{ $ticket->closed_date->format('d M Y h:i A') }}</div>
                                </div>
                                @endif
                                
                            </div>
                        </div>
                    </div>

                    {{-- CHAT MESSAGES --}}
                    <div class="chat-message-list">
                        <div class="chat-box" id="chat-box">
                            <div id="chat-loading" style="display:none; text-align:center; padding:10px;">
                                <img src="/default/data_loader.gif" width="35" alt="loading">
                            </div>
                            @include('Ticket::partials.load_messages', ['messages' => $messages])
                        </div>
                    </div>

                    {{-- ADMIN SEND MESSAGE FORM --}}
                    <div class="message-form">
                        @if($ticket->status != 'closed' && !$ticket?->user?->deleted_at == 'null')
                            <form id="ticket-reply-form" action="{{ route('tickets.reply', $ticket->uuid) }}" method="POST">
                                @csrf

                                <div class="">
                                    <textarea name="message" class="form-control" rows="3" placeholder="Type your message here..." required></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-send-plane-line"></i>
                                </button>
                            </form>
                        @else
                            @if($ticket?->user?->deleted_at != 'null' && $ticket->status == 'closed')
                            <p class="ticket_close_msg"><i class="ri-error-warning-line"></i> This ticket is closed. You cannot send messages.</p>
                            @else
                            <p class="ticket_close_msg"><i class="ri-error-warning-line"></i> This user account has been deleted</p>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom_js')
    {{-- open and closed the chat  --}}
    <script>
        $(document).on('click','.ticket_status', function(){
            let $this = $(this);
            let ticketId = $this.data('ticket_id');
            let flag = true;
            let csrf_token = $('meta[name="csrf-token"]').attr('content');
            if($this.prop('checked')){
                flag = false;
            }
            Swal.fire({
                    title: "{{ trans('global.areYouSure') }}",
                    text: "{{ trans('global.want_to_change_status') }}",
                    icon: "warning",
                    showDenyButton: true, 
                    confirmButtonText: "{{ trans('global.swl_confirm_button_text') }}",  
                    denyButtonText: "{{ trans('global.swl_deny_button_text') }}",
            })
            .then(function(result) {
                if (result.isConfirmed) { 
                    pageLoader('show'); 
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('ticket.status') }}",
                        dataType: 'json',
                        data: { _token: csrf_token, id: ticketId },
                        success: function (response) {
                            if(response.status == 'true') {
                                toasterAlert('success',response.message);
                                setTimeout(function() {                  
                                    window.location.reload();
                                }, 1000);
                            }
                        },
                        error:function (response){
                            $this.prop('checked', flag);
                            if(response.status === 400){
                                toasterAlert('error',response.responseJSON.error);
                            } else if(response.status === 500){
                                toasterAlert('error', "{{trans('messages.error_message')}}")
                            }
                        },
                        complete: function(xhr){
                            pageLoader('hide');
                        }
                    });
                }
                else {
                    $this.prop('checked', flag);
                }
            });
        });
    </script>
    
    {{-- Scroll up and load the message  --}}
    <script>
        let page = 2;
        let loading = false;

        $("#chat-box").scroll(function () {

        if ($(this).scrollTop() === 0 && !loading) {

            loading = true;
            $("#chat-loading").show();

            let previousHeight = this.scrollHeight;

            $.ajax({
                    url: "{{ route('tickets.show', $ticket->ticket_number) }}?page=" + page,
                    dataType: "json",
                    success: function (res) {
                        let messageHtml = res.messageHtml;
                        if (!messageHtml.trim()) {
                            $("#chat-loading").hide();
                            return;
                        }

                        if (res.existingDates) {
                            res.existingDates.forEach(date => {
                                $('.datemention[data-date="'+date+'"]').remove();
                            });
                        }
                       

                        $("#chat-box").prepend(messageHtml);

                        let newHeight = $("#chat-box")[0].scrollHeight;
                        $("#chat-box").scrollTop(newHeight - previousHeight);

                        page++;
                        loading = false;
                        $("#chat-loading").hide();
                    }
                });
            }
        });
        $(document).ready(function() {
            let chatBox = $("#chat-box");
            chatBox.scrollTop(chatBox[0].scrollHeight); 
        });

    </script>

   {{-- form submit and append the message in chat-box  --}}
    <script>
        $(document).ready(function() {
            let isSubmitting = false;
            $('#ticket-reply-form').on('submit', function(e) {
                e.preventDefault(); // prevent default form submission
                if (isSubmitting) return;
                let form = $(this);
                let textarea = form.find('textarea[name="message"]');
                let messageText = textarea.val().trim();
                if (messageText === '') { 
                    return; 
                }
                isSubmitting = true;
                let url = form.attr('action');
                let formData = form.serialize();

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        // Show success message
                        let messageText = form.find('textarea[name="message"]').val();
                        let now = new Date();
                        let time = now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
                        

                        // Append the new message (support/admin side)
                        let messageHtml = `
                            <div class="chat-message chat-right">
                                <p class="chat-user-name">
                                    {{ auth()->user()->name }} (Support) , <span>${time}</span>
                                </p>
                                <p class="user-message">${messageText}</p>
                            </div>
                        `;
                        $('#chat-box').append(messageHtml);

                        // Scroll to bottom
                        $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
                        form[0].reset(); // Clear textarea
                    },
                    error: function(xhr) {
                        let errorMessage = 'Something went wrong. Please try again.';
                        toasterAlert('error',response.message);
                        
                        if(xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).join('<br>');
                        }

                    },
                    complete: function() {
                        isSubmitting = false; // allow submission again
                    }
                });
            });
        });
    </script>

    {{-- form submit on enter button  --}}
    <script>
        $(document).on('keydown', 'textarea[name="message"]', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault(); // stop newline
                $('#ticket-reply-form').submit(); // trigger form submit
            }
        });
    </script>
@endsection
