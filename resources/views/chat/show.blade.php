<x-app-layout>
    <div class="chat-container">
        <aside class="chat-sidebar">
            <div class="chat-sidebar-header">
                <h2>Messages</h2>
            </div>
            <div class="chat-friends-list">
                @foreach($users as $u)
                    <a href="{{ route('chat.show', $u->id) }}" class="chat-friend-item {{ $u->id === $friend->id ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $u->picture_profil) }}" alt="{{ $u->name }}">
                        <div class="chat-friend-info">
                            <span class="chat-friend-name">{{ $u->name }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </aside>

        <main class="chat-main">
            <header class="chat-header">
                <img src="{{ asset('storage/' . $friend->picture_profil) }}" alt="{{ $friend->name }}">
                <div class="chat-header-info">
                    <h3>{{ $friend->name }}</h3>
                </div>
            </header>

            <div class="chat-messages" id="chat-messages">
                @foreach($messages as $message)
                    <div class="message {{ $message->sender_id === auth()->id() ? 'message-sent' : 'message-received' }}">
                        <div class="message-content">{{ $message->content }}</div>
                        <span class="message-time">{{ $message->created_at->format('H:i') }}</span>
                    </div>
                @endforeach
            </div>

            <footer class="chat-footer">
                <form action="{{ route('chat.store', $friend->id) }}" method="POST" class="chat-input-form">
                    @csrf
                    <input type="text" name="content" placeholder="Écrivez votre message..." class="chat-input" required autocomplete="off">
                    <button type="submit" class="chat-send-btn">
                        <span>Envoyer</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-send-horizontal"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                    </button>
                </form>
            </footer>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const messagesContainer = document.getElementById('chat-messages');
            if (messagesContainer) {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
        });
    </script>
</x-app-layout>
