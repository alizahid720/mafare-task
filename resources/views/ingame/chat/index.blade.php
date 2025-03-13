@extends('ingame.layouts.main')

@section('content')
<style>

// CSS (public/css/chat.css)
#chat-window {
    border: 2px solid #00ffcc;
    padding: 15px;
    max-height: 400px;
    overflow-y: auto;
    background-color: #000;
    color: #fff;
    border-radius: 10px;
    box-shadow: 0 0 10px #00ffcc;
    font-family: 'Courier New', monospace;
}

p {
    padding: 10px;
    margin: 5px 0;
    border-radius: 5px;
    font-weight: bold;
}

.message-type-0 {
    color: #ffcc00;
}

.message-type-1 {
    color: #00ff00;
}

.message-type-2 {
    color: #ffffff;
}

form {
    margin-top: 10px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

input, select, button {
    padding: 10px;
    border-radius: 5px;
    border: 2px solid #6f9fae;
    background-color: #000;
    color: #6f9fae;
    font-weight: bold;
    text-transform: uppercase;
}

button {
    cursor: pointer;
    transition: all 0.3s;
}

button:hover {
    background-color: #00ffcc;
    color: #000;
    box-shadow: 0 0 10px #00ffcc;
} 
input[type="text"] {
    height: 100px;
}
</style>
<h1>Chat</h1>
<div id="chat-window">
    @foreach ($messages as $message)
        <p style="color: 
            {{ $message->message_type == 0 ? 'orange' : 
               ($message->message_type == 1 ? 'green' : 'white') }}">
            <strong>{{ $message->user->username }}:</strong> {{ $message->message }}
        </p>
    @endforeach
</div>

<form method="POST" action="{{ route('chat.store') }}">
    @csrf
    <input type="text" name="message" placeholder="Type your message" required>
    <select name="message_type" required>
        <option value="0">Private</option>
        <option value="1">Alliance</option>
        <option value="2">Broadcast</option>
    </select>
    <input type="number" name="recipient_id" placeholder="Recipient ID (for Private and Alliance)">
    <button type="submit">Send</button>
</form>
@endsection
