@extends('tempelates.app')

@section('content')
<div class="flex h-screen bg-black text-white">

    <!-- SIDEBAR (Daftar Teman) -->
    <div class="w-1/4 bg-zinc-900 border-r border-zinc-800">
        <div class="p-4 text-xl font-bold border-b border-zinc-800">
            Messages
        </div>

        <div class="overflow-y-auto h-[calc(100vh-64px)]" id="userList">
            @foreach($users as $u)
            <button 
                onclick="openChat({{ $u->id }}, '{{ $u->name }}')"
                class="w-full flex items-center space-x-3 p-3 hover:bg-zinc-800 transition"
            >
                <div class="w-12 h-12 rounded-xl bg-green-600 text-white flex items-center justify-center font-bold text-lg">
                    {{ strtoupper(substr($u->name, 0, 2)) }}
                </div>

                <div class="text-left">
                    <div class="font-semibold text-white">
                        {{ $u->name }}
                    </div>
                    <div class="text-xs text-gray-400">Click to chat</div>
                </div>
            </button>
            @endforeach
        </div>
    </div>

    <!-- CHAT AREA -->
    <div class="flex-1 flex flex-col">

        <!-- HEADER -->
        <div id="chatHeader" class="p-4 border-b border-zinc-800 bg-zinc-900 font-semibold text-lg text-gray-200">
            Select a user to start chatting
        </div>

        <!-- CHAT BOX -->
        <div id="chatBox" class="flex-1 p-4 overflow-y-auto space-y-3 bg-black">
            <!-- Messages loaded here -->
        </div>

        <!-- INPUT -->
        <form id="chatForm" class="p-4 bg-zinc-900 border-t border-zinc-800 flex gap-3">
            <input 
                type="text" 
                id="messageInput"
                class="flex-1 bg-zinc-800 text-white border border-zinc-700 rounded-lg p-2 focus:ring focus:ring-blue-500"
                placeholder="Type a message..."
            >
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Send
            </button>
        </form>

    </div>
</div>

<script>
let currentUserId = null;

function openChat(id, name) {
    currentUserId = id;
    document.getElementById('chatHeader').innerText = name;
    loadChat();
}

function loadChat() {
    if (!currentUserId) return;

    fetch(`/messages/get/${currentUserId}`)
        .then(res => res.json())
        .then(data => {
            let box = document.getElementById('chatBox');
            box.innerHTML = "";

            data.forEach(msg => {
                let isMe = msg.from_user_id == {{ auth()->id() }};
                box.innerHTML += `
                    <div class="w-full flex ${isMe ? 'justify-end' : 'justify-start'}">
                        <div class="px-4 py-2 rounded-2xl max-w-xs text-sm 
                            ${isMe ? 'bg-blue-600 text-white' : 'bg-zinc-800 text-gray-200'}">
                            ${msg.message}
                        </div>
                    </div>
                `;
            });

            box.scrollTop = box.scrollHeight;
        });
}

document.getElementById('chatForm').onsubmit = function(e){
    e.preventDefault();

    let msg = document.getElementById('messageInput').value;
    if (!msg || !currentUserId) return;

    fetch("/messages/send", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            user_id: currentUserId,
            message: msg
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('messageInput').value = "";
        loadChat();
    });
};
</script>

@endsection
