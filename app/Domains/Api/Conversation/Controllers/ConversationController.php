<?php

namespace App\Domains\Api\Conversation\Controllers;

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use App\Domains\Core\Conversation\Models\Conversation;
use App\Domains\Core\Conversation\Models\ConversationParticipant;
use App\Domains\Core\Conversation\Models\Message;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Domains\Core\User\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Domains\Core\ReportReason\Models\ReportUser;
class ConversationController extends APIController
{
    
       public function index()
    {
        try {
            $user = Auth::guard('sanctum')->user();
            $language = $user->language;
            $currentUserId = $user->id;

            $roleName = strtolower($user->roles->pluck('name')->first());
            $planSlug = null;
            $hasPaidPlan = true;

            if ($roleName === 'professional') {
                $activePlan = $user->activeSubscription?->plan;
                $planSlug = $activePlan?->plan_slug ?? 'basic_plan';
                $hasPaidPlan = in_array($planSlug, ['silver_plan', 'gold_plan']);
            }

            $conversations = $user->conversations()
                ->with(['participants' => function ($query) {
                    $query->withTrashed();
                }, 'messages' => function ($query) {
                    $query->latest('created_at')->limit(1);
                }])
                ->whereHas('messages')
                ->whereHas('participants')
                ->withMax('messages', 'created_at')
                ->orderByDesc('messages_max_created_at')
                ->paginate(config('constant.api_page_limit.conversation'));

            $totalConversations = $conversations->count();

            $conversationData = $conversations->through(function ($conversation, $index) use (
                $currentUserId,
                $language,
                $roleName,
                $hasPaidPlan,
                $totalConversations
            ) {
                $participant = $conversation->participants()->where('user_id', '!=', $currentUserId)->withTrashed()->first();

                $lastMessage = $conversation->messages()->latest('created_at')->first();
                $messageType = optional($lastMessage)->content_type;
                $content = match ($messageType) {
                    'image' => 'Image',
                    'video' => 'Video',
                    'document' => 'Document',
                    default => Str::limit(optional($lastMessage)->content, 50),
                };

                $today = Carbon::now();
                $messageDate = optional($lastMessage)->created_at;
                $isBetween = $messageDate?->between($today->copy()->subDays(6), $today);

                if ($isBetween) {
                    $lastMessageTime = $messageDate->isToday()
                        ? $messageDate->format(config('constant.date_format.time'))
                        : $messageDate->format('D');
                } else {
                    $lastMessageTime = $messageDate?->format(config('constant.date_format.date'));
                }

                $lastRead = $conversation->participants()
                    ->where('user_id', $currentUserId)
                    ->value('last_read');

                $unreadCount = $conversation->messages()
                    ->where('sender_id', '!=', $currentUserId)
                    ->when($lastRead, fn($q) => $q->where('created_at', '>', $lastRead))
                    ->count();

                $planName = null;
                $planSlug = null;

                if ($participant && $participant->roles()->where('id', config('constant.roles.professional'))->exists()) {
                    $activePlan = $participant->activeSubscription?->plan;
                    $planName = $activePlan?->translate($language)?->name ?? trans('cruds.plan_types.basic');
                    $planSlug = $activePlan?->plan_slug ?? 'basic_plan';
                }

                $isVisible = true;
                if ($roleName === 'professional' && !$hasPaidPlan) {
                    $isVisible = $index >= ($totalConversations - 5);
                }
                    
                $data = [
                    'conversation_id'        => $conversation->id,
                    'receiver_id'            => optional($participant)->id,
                    'receiver_name'          => optional($participant)->name,
                    'receiver_profile_image' => optional($participant)->profile_image_url,
                    'last_message'           => $content,
                    'last_message_time'      => $lastMessageTime,
                    'message_created_at'     => $messageDate?->format(config('constant.date_format.date')),
                    'unread_count'           => $unreadCount,
                    'is_unread'              => $unreadCount == 0,
                    'is_blocked'             => $conversation->is_blocked,
                    'plan_name'              => $planName,
                    'plan_slug'              => $planSlug,
                    'is_deleted' => optional($participant)->deleted_at ? 1 : 0,
                ];

                if ($roleName === 'professional') {
                    $isVisible = true;
                    if (!$hasPaidPlan) {
                        $isVisible = $index >= ($totalConversations - 5);
                    }
                    $data['chat_visible'] = $isVisible;
                }

                return $data;
               
            });

            return $this->apiSuccess(['conversations' => $conversationData]);
        } catch (\Exception $e) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function blockConversation(Request $request)
    {
        $request->validate([
            'conversation_id' => ['required', 'exists:conversations,id'],
        ],[],[
            'conversation_id' => trans('cruds.api.conversation_id')
        ]);
        DB::beginTransaction();
        try {
            $currentUserId = Auth::guard('sanctum')->user()->id;
            $customer = User::where('id', $currentUserId)
                ->whereHas('roles', function ($q) {
                    $q->where('name', 'Customer');
                })->first();
            if(!$customer){
                return $this->apiError(trans('messages.customer_can_block'));
            }
            $conversation = Conversation::find($request->conversation_id);
            if (!$conversation) {
                return $this->apiError(trans('messages.conversation_not_found'));
            }
            $conversation->is_blocked = !$conversation->is_blocked;
            $conversation->save();

            DB::commit();
            if($conversation->is_blocked) { 
                return $this->apiSuccess([],trans('messages.block_conversation'));
            }
            else{
                return $this->apiSuccess([],trans('messages.unblock_conversation'));
            }
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function deleteConversation($id)
    {
        DB::beginTransaction();
        try {
            $conversation = Conversation::find($id);

            if (!$conversation) {
                return $this->apiError(trans('messages.error_message'));
            }
            if ($conversation) {
                $conversation->delete();
            }

            DB::commit();
            return $this->apiSuccess(trans('messages.delete_conversation'));
        } catch (\Exception $e) {
            DB::rollBack();
            
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function singleConversationMessages(Request $request){
        $request->validate([
            'receiver_id' => ['required', 'exists:users,id']
        ],[],[
            'receiver_id' =>trans('cruds.api.receiver_id')
        ]);
        DB::beginTransaction();
        try {
            $currentUserId = Auth::guard('sanctum')->user()->id;

            $reqUserId = $request->receiver_id;
            $conversation = $this->getPrivateConversation($currentUserId, $reqUserId);
            $participant = $conversation->participants()->where('user_id', '!=', $currentUserId)->withTrashed()->first();
            if (!$participant) {
                return $this->apiError(trans('messages.no_valid_participant'));
            }
            $messages = $conversation
                        ->messages()
                        ->whereDoesntHave('deletedByUsers', function ($q) use ($currentUserId) {
                            $q->where('user_id', $currentUserId);
                        })
                        ->orderBy('created_at', 'desc')
                        ->paginate(config('constant.api_page_limit.message'));
                        
            ConversationParticipant::where('conversation_id', $conversation->id)
                ->where('user_id', $currentUserId)
                ->update(['last_read' => now()]);

            $messageData = $this->getConversationMessages($messages);

            $receiverName = $participant->name;
            $receiverProfileImage = $participant->profile_image_url;          
            $language = request()->header('Accept-Language', app()->getLocale());
            $planName = null;
            $planSlug = null;
            if ($participant->roles()->where('id', config('constant.roles.professional'))->exists()) {
                $activePlan = $participant->activeSubscription?->plan;
                $planName = $activePlan?->translate($language)?->name ?? trans('cruds.plan_types.basic');
                $planSlug = $activePlan?->plan_slug ?? 'basic_plan';
            }
            DB::commit();

            $data   = [
                'conversation_id' => $conversation->id ?? null,
                'receiver_name' => $receiverName ?? null,
                'receiver_profile_image' => $receiverProfileImage ?? null,
                'receiver_service' => $participant->serviceCategories->map(fn($cat) => $cat->translation->firstWhere('locale', $language)?->name ?? 'N/A')->toArray(),
                'receiver_experience' => $participant->experience ?? null,
                'receiver_city' => $participant->city->title ?? null,
                'receiver_state' => $participant->state->title ?? null,
                'receiver_country' => $participant->country->name ?? null,    
                'plan_name'                => $planName,
                'plan_slug'                => $planSlug,        
                'is_blocked' => $conversation->is_blocked,
                'message_next_page_url' => $messages->nextPageUrl(),
                'messages' => $messageData,
            ];

            return $this->apiSuccess($data);
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function SendMessage(Request $request)
    {
        // dd($request->receiver_id);
        Log::info('Receiver:', ['receiver_id' => $request->receiver_id]);
        $request->validate([
            'receiver_id' => ['required', 'exists:users,id'],
            'message' => ['nullable'],
            'files.*' => ['nullable', 'max:5120'], // 5MB max
        ],[],[
            'receiver_id' => trans('cruds.api.receiver_id'),
            'message' => trans('cruds.api.message'),
            'files' => trans('cruds.api.files'),
        ]);
        DB::beginTransaction();

        try {
            // $sender = JWTAuth::user();
            $sender = Auth::guard('sanctum')->user();
            Log::info('Receiver:', ['receiver_id' => $request->receiver_id]);
            Log::info('Sender:', ['user_id' => $sender->id]);
            $receiverId = $request->receiver_id;
            $receiverUser = User::find($receiverId);
            if (!$receiverUser) {
                return $this->apiError(trans('messages.receiver_not_found'));
            }
            // Step 1: Get or create private conversation
            $conversation = $this->getPrivateConversation($sender->id, $receiverId);
            if ($conversation->is_blocked) {
                return $this->apiError(trans('messages.block_conversation'));
            }
            // Step 2: Update sender's last_read
            ConversationParticipant::where('conversation_id', $conversation->id)
                ->where('user_id', $sender->id)
                ->update(['last_read' => now()]);

            $videoExtensions = ['mp4', 'mkv', 'webm', 'flv', 'avi', 'mov', 'wmv', 'mpeg', 'mpg', 'm4v', '3gp', '3g2', 'f4v', 'f4p', 'f4a', 'f4b'];
            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg', 'tiff', 'tif', 'ico', 'heic', 'heif'];

            // Step 3: Handle text message
            if ($request->filled('message')) {
               $message= Message::create([
                    'sender_id' => $sender->id,
                    'conversation_id' => $conversation->id,
                    'content' => $request->message,
                    'content_type' => 'text',
                ]);
            }

            // Step 4: Handle file attachments
            if ($request->hasFile('files')) {
                $files = is_array($request->file('files')) ? $request->file('files') : [$request->file('files')];
                foreach ($files as $file) {
                    $extension = strtolower($file->getClientOriginalExtension());
                    if (in_array($extension, $imageExtensions)) {
                        $fileType = 'message_image';
                        $contentType = 'image';
                    } elseif (in_array($extension, $videoExtensions)) {
                        $fileType = 'message_video';
                        $contentType = 'video';
                    } else {
                        $fileType = 'message_document';
                        $contentType = 'document';
                    }

                    $message = Message::create([
                        'sender_id' => $sender->id,
                        'conversation_id' => $conversation->id,
                        'content_type' => $contentType,
                    ]);

                    // Upload file
                    uploadImage($message, $file, 'conversation/' . $conversation->id, $fileType, 'original', 'save',null);
                }
            }

            sendUserNotification(
                $receiverUser->id,
                'message_notification_title',
                'message_notification_body',
                'message',
                null,
                false,
                ['sender' => $sender->name],
            );
            DB::commit();
            $responceData = $message;
            return $this->apiSuccess($responceData, trans('messages.message_send'));
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function deleteMessage($id){
        DB::beginTransaction();
        try {
            $user = Auth::guard('sanctum')->user();
            $message = Message::find($id);
            if (!$message) {
                return $this->apiError(trans('messages.not_found'));
            }
            if ($message->deletedByUsers()->where('user_id', $user->id)->exists()) {
                return $this->apiError(trans('messages.message_already_deleted'));
            }
            $message->deletedByUsers()->attach($user->id);

            DB::commit();
            return $this->apiSuccess(trans('messages.message_delete'));
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    protected function getPrivateConversation($userId, $otherUserId)
    {
        $conversation = Conversation::where('conversation_type', 'private')
            ->whereHas('participants', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereHas('participants', function ($query) use ($otherUserId) {
                $query->where('user_id', $otherUserId)->withTrashed();
            })
            ->whereDoesntHave('participants', function ($q) use ($userId, $otherUserId) {
                $q->whereNotIn('user_id', [$userId, $otherUserId]);
            })
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create(['created_by' => $userId]);
            if ($conversation) {
                $conversation->participants()->sync([$userId, $otherUserId]);
            }
        } else {
            // Mark all messages read
            $conversation->messages()->whereNull('read_at')->update(['read_at' => now()]);
        }

        return $conversation;
    }

    protected function getConversationMessages($messages)
    {
        $reverseMessages = $messages->reverse();

        $groupedMessages  = $reverseMessages->groupBy(function ($message) {
            $today = Carbon::now();
            $sevenDaysAgo = $today->copy()->subDays(6);

            $messageDate = $message->created_at;
            $isBetween = $messageDate->between($today, $sevenDaysAgo);
            if ($isBetween) {
                $dayOfWeek = $messageDate->format('l');
                if ($messageDate->isToday()) {
                    return 'Today';
                }
                if ($messageDate->isYesterday()) {
                    return 'Yesterday';
                }
                return $dayOfWeek;
            }
            return $message->created_at->format(config('constant.date_format.date'));
        });

        $messageData = $groupedMessages->map(function ($group) {
            return $group->map(function ($message) {
                // $user = JWTAuth::user();
                $user = Auth::guard('sanctum')->user();
                $currentUserId = $user->id;
                $remainingTime = $message->created_at->diffForHumans(now());

                $messageType = $message->content_type;
                if ($messageType == 'image') {
                    $content = $message->message_image_urls;
                } else if ($messageType == 'video') {
                    $content = $message->message_video_urls;
                } else if ($messageType == 'document') {
                    $content = $message->message_document_urls;
                } else {
                    $content = $message->content;
                }

                $isSender = false;
                if($message->sender_id == $currentUserId){
                    $isSender = true;
                }

                return [
                    'id'            => $message->id,
                    'message_type'  => $messageType ?? '',
                    'content'       => $content ?? '',
                    'message_time'  => str_replace(['before'], ['ago'], $remainingTime),
                    'created_date'  => $message->created_at->format(config('constant.date_format.date')),
                    'created_time'  => $message->created_at->format(config('constant.date_format.time')),
                    'is_sender'     => $isSender
                ];
            });
        });

        return $messageData;
    }

    public function hasRead()
    {
        $user = Auth::guard('sanctum')->user();
        $hasRead = Message::whereHas('conversation.participants', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->exists();

        return $this->apiSuccess([
            'is_unread' => $hasRead,
        ]);
    }

    public function reportProfessional(Request $request){
        $request->validate([
            'professional_id' => ['required', 'exists:users,id'],
            'report' => ['nullable'],
        ],[],[
            'professional_id' => trans('cruds.api.professional_id'),
            'report' => trans('cruds.api.report')
        ]);
        DB::beginTransaction();

        try {
            $currentUserId = Auth::guard('sanctum')->user()->id;
            $customer = User::where('id', $currentUserId)
                ->whereHas('roles', function ($q) {
                    $q->where('name', 'Customer');
                })->first();
            if(!$customer){
                return $this->apiError(trans('messages.customer_can_report'));
            }

            $professinalUser = User::where('id',$request->professional_id)
                            ->whereHas('roles', function ($q) {
                                    $q->where('name', 'Professional');
                            })->first(); // receiver
            if (!$professinalUser) {
                    return $this->apiError(trans('messages.receiver_not_found'));
            }
            $professionalReport = ReportUser::create([
                'blocked_id' => $request->professional_id,
                'blocker_id'   => $currentUserId,
                'description' => $request->report,
            ]);
            DB::commit();
            return $this->apiSuccess(trans('messages.report_created'));
        }
        catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            return $this->apiError(trans('messages.error_message'));
        }
    }
    
}
