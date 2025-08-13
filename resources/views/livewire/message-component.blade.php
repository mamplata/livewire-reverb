<div>
    <input wire:model="message" type="text" placeholder="Type a message">
    <button wire:click="submitMessage">Submit</button>

    <ul>
        @foreach($conversation as $msg)
            <li>{{ $msg['text'] }}</li>
        @endforeach
    </ul>
</div>
