<?php

namespace App\Livewire;

use Livewire\Component;
use App\Events\MessageEvent;
use Livewire\Attributes\On;

class MessageComponent extends Component
{
    public $message = "";
    public $conversation = [];

    public function submitMessage()
    {
        $messageId = uniqid(); // unique ID for deduplication
        $payload = [
            'id' => $messageId,
            'text' => $this->message,
        ];

        // Broadcast to other tabs
        event(new MessageEvent($payload));

        // Add locally for immediate feedback
        $this->conversation[] = $payload;

        $this->message = '';
    }

    #[On('echo:our-channel,MessageEvent')]
    public function listenForMessage($data)
    {
        // Only add if it doesn't exist in current tab
        if (!collect($this->conversation)->contains('id', $data['id'])) {
            $this->conversation[] = $data;
        }
    }

    public function render()
    {
        return view('livewire.message-component');
    }
}
