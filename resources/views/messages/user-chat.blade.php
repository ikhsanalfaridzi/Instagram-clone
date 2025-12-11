<h2>Chat dengan {{ $user->name }}</h2>

<div id="chatBox" style="height:300px; overflow-y:auto; border:1px solid #333; padding:10px;">
    @foreach($messages as $msg)
        <p style="text-align: {{ $msg->from_user_id == auth()->id() ? 'right' : 'left' }};">
            <b>{{ $msg->from_user_id == auth()->id() ? 'Anda' : $user->name }}:</b>
            {{ $msg->message }}
        </p>
    @endforeach
</div>

<form method="POST" action="{{ route('chat.send') }}">
    @csrf
    <input type="hidden" name="to_user_id" value="{{ $user->id }}">
    <input type="text" name="message" placeholder="Tulis pesan...">
    <button type="submit">Kirim</button>
</form>
