<?php

namespace App\Domains\Admin\Ticket\Controllers;

use App\Domains\Admin\Ticket\DataTables\TicketDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use App\Domains\Core\Ticket\Models\TicketMessage;
use App\Domains\Core\Ticket\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
class TicketController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(TicketDataTable $dataTable)
    {
        abort_if(Gate::denies('ticket_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return $dataTable->render('Ticket::index');
        } catch (\Exception $e) {
            return abort(500);
        }
    }

    public function create()
    {
       
    }

    public function store()
    {
       
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $ticket_number)
    {
        abort_if(Gate::denies('ticket_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
       
        try{
            $ticket = Ticket::with(['user:id,name,email,deleted_at'])->where('ticket_number', $ticket_number)->firstOrFail();

            $dates = [];
            $previousDate = null;

            $messages = $ticket->ticketMessages()
                // ->with('user:id,name,email')
                ->with(['user' => function ($q) { $q->withTrashed()->select('id','name','email');}])
                ->orderBy('created_at', 'desc') // newest first
                ->simplePaginate(10);

                $messages->getCollection()->transform(function ($msg) use($previousDate){
                $createdDate = $msg->created_at->format(config('constant.date_format.date'));
                if ($createdDate === now()->format(config('constant.date_format.date'))){
                        $displayDate = 'Today';
                } else {
                        $displayDate = $createdDate;
                }

                if ($displayDate !== $previousDate){
                    $previousDate = $displayDate;
                }

                $msg->date_key = $displayDate;
                return $msg;
            });

            foreach($messages as $message){
                $dates[] = $message->date_key;
            }

            $existingDates = array_values(array_filter(array_unique($dates)));

            $data = [
                'ticket'   => $ticket,
                'messages' => $messages->reverse(),
                'existingDates' => $existingDates,
            ];

            // AJAX request for older messages
            if ($request->ajax()) {
                $html =  view('Ticket::partials.load_messages', $data)->render();
                $response = [
                    'status'    => true,
                    'messageHtml'   => $html,
                    'existingDates' => $existingDates,
                ];
                return response()->json($response);

            }

            // Initial page load: return full view
            return view('Ticket::show', $data);
        }
        catch (\Throwable $th) {
            // dd($th);
            return response()->json(['success' => false,  'error' => $th->getmessage()], 400 );
        }
    }

    public function edit()
    {
    }

    public function update()
    {
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
    }

    public function ticketReply(Request $request, $uuid)
    {
        DB::beginTransaction();
        try {
            $adminUser = auth()->user(); // Admin auth
            if (!$adminUser) {
                 return response()->json(['success' => false,  'error' => trans('messages.account_not_found')], 400 );
            }

            $request->validate([
                'message' => 'required|string|max:2000',
                'message_type' => 'nullable|in:text,image,video,document',
            ]);

            $ticket = Ticket::where('uuid', $uuid)->firstOrFail();
            // Create message from admin
            $ticketMessage = TicketMessage::create([
                'ticket_id'   => $ticket->id,
                'user_id'     => $adminUser->id,
                'message'     => $request->message,
                'message_type'=> $request->message_type ?? 'text',
            ]);

            // Optional: send notification to the ticket owner
            if ($ticket->user) {
                $receiverUser = $ticket->user; // Ticket creator
                //send notification
                sendUserNotification(
                    $receiverUser->id,
                    'ticket_notification_title',
                    'ticket_notification_body',
                    'ticket',
                    null,
                    false,
                    ['support_name' => $adminUser->name, 'ticket_number' => $ticket->ticket_number],
                );
            } 
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Message sent successfully.']);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['success' => false,  'error' => trans('messages.error_message')]);
        }
    }

    public function changeStatus(Request $request){
        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'id'     => [
                    'required',
                    'exists:tickets,uuid',
                ],
            ]);
            if (!$validator->passes()) {
                return response()->json(['success'=>false,'errors'=>$validator->getMessageBag()->toArray(),'message'=>'Error Occured!'],400);
            }else{
                DB::beginTransaction();
                try{
                    $ticket = Ticket::where('uuid', $request->id)->first();
                    $ticket->update([
                        'status'      => 'closed',
                        'closed_date' => now(),
                    ]);

                    DB::commit();
                    $response = [
                        'status'    => 'true',
                        'message'   => trans('cruds.ticket.fields.ticket').' '.trans('messages.crud.status_update'),
                    ];
                    return response()->json($response);
                } catch (\Exception $e) {
                    DB::rollBack();
                    // dd($e);
                    return response()->json(['success' => false,  'error' => trans('messages.error_message')], 400 );
                }
            }
        }
    }
}
