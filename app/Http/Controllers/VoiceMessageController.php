<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Http\Controllers\AppBaseController;
use App\Models\User;
use App\Repositories\ChatRepository;
use App\Repositories\NotificationRepository;
use Illuminate\Http\Request;

class VoiceMessageController extends AppBaseController
{
    /** @var ChatRepository */
    private $chatRepository;

    public function __construct(ChatRepository $chatRepository)
    {
        $this->chatRepository = $chatRepository;
    }

    public function sendVoiceMessage(Request $request)
    {
        try {
            $file = $request->file('audio');
            $conversation = new Conversation();
            $conversation->from_id = $request->input('from_id', auth()->id());
            $conversation->to_id = $request->input('to_id');
            $conversation->message_type = 4;
            $fileLocation = $file->store('conversation', 'local');
            $conversation->file_name = $fileLocation;
            $conversation->message = $fileLocation;
            $conversation->status = 0;

            $conversationFind = $this->chatRepository->sendMessage($conversation->toArray());
            $fileName = str_replace('conversation/', '', $conversation->file_name);
            $conversationFind['message'] = $fileName;
            $conversationFind['message_type'] = 4;
            $data = [
                'title' => 'Voice Message',
                'message' => $fileName,
                'description' => null,
                'file_name' => $fileName,
            ];
            $updateConversation = Conversation::findOrFail($conversationFind['id']);
            $updateConversation->update(['url_details' => $data, 'message' => $fileName, 'message_type' => 4]);
            return $this->sendResponse(['message' => $conversationFind], 'Message sent successfully.');
        } catch (\Throwable $th) {
            return $this->sendError('Failed to send voice message.', 404);
        }
    }
}
