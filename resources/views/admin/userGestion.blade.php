<x-app-layout>

    {{-- Search Bar --}}
    <div class="admin-search">
        <form action="{{ route('posts.search') }}">
            <div class="nav-search">
                <div class="search-wrapper">
                    <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="text" name="q" placeholder="Rechercher un utilisateur..." autocomplete="on" />
                </div>
            </div>
        </form>
    </div>

    {{-- User Grid --}}
    <section class="admin-user-grid">
        @foreach ($users as $user)
            <div class="admin-user-card" x-data="{ open: false }">

                {{-- Mini Card : pp + name + description + chevron --}}
                <div class="user-card-mini">
                    <img class="user-card-pp" src="{{ asset('storage/' . $user->picture_profil) }}" alt="pp">
                    <div class="user-card-info">
                        <h3 class="user-card-name">{{ $user->name }}</h3>
                        <p class="user-card-desc">{{ $user->description }}</p>
                    </div>
                    <button class="user-card-toggle" @click="open = !open">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :class="{'rotated': open}">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                </div>

                {{-- Expanded : full info + actions --}}
                <div class="user-card-expanded" x-show="open" x-transition>

                    <ul class="user-card-details">
                        <li><span>Email</span>{{ $user->email }}</li>
                        <li><span>Birthday</span>{{ $user->birthday }}</li>
                        <li><span>Joined</span>{{ $user->created_at->format('d M Y') }}</li>
                    </ul>

                    <div class="user-card-actions">
                        <form action="{{ route('adminUserRole.update', $user->id) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <select name="user_statut" onchange="this.form.submit()">
                                <option value="">Role :</option>
                                <option value="0">User</option>
                                <option value="1">Modo</option>
                                <option value="2">Admin</option>
                            </select>
                        </form>

                        <form action="{{ route('adminUserDelete.delete', $user->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="user-card-delete">Supprimer</button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach
    </section>

</x-app-layout>