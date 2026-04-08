<x-app-layout>
    <div class="chat-container">
        <aside class="chat-sidebar">
            <div class="chat-sidebar-header">
                <h2>Messages</h2>
            </div>
            <div class="chat-friends-list">
                @forelse($users as $u)
                    <a href="{{ route('chat.show', $u->id) }}" class="chat-friend-item">
                        <img src="{{ asset('storage/' . $u->picture_profil) }}" alt="{{ $u->name }}">
                        <div class="chat-friend-info">
                            <span class="chat-friend-name">{{ $u->name }}</span>
                        </div>
                    </a>
                @empty
                    <div style="padding: 2rem; text-align: center; color: var(--jjk-text-dim);">
                        <p>Aucun utilisateur disponible.</p>
                    </div>
                @endforelse
            </div>
        </aside>

        <main class="chat-main">
            <div class="chat-empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" class="chat-empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/></svg>
                <h3>Sélectionnez une discussion</h3>
                <p>Choisissez un ami dans la liste pour commencer une conversation maudite.</p>
            </div>
        </main>
    </div>
</x-app-layout>
