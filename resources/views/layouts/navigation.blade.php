<nav x-data="{ open: false }">
    <!-- Primary Navigation Menu -->
    <div class="nav-container">
        <div>
            <div class="nav-logo-link">
                <!-- Logo -->
                <div class="logo">
                    <a href="{{ route('feed') }}">
                        <img src="{{ asset('storage/public_logo/logo_detoured.png') }}" alt="Logo">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="link">
                    @if (Auth::user()->user_statut == 2)
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a href="{{ route('feed')}}">Feed</a>
                        <a href="{{ route('tags.index')}}">Tags</a>
                    @elseif (Auth::user()->user_statut ==1)
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <a href="{{ route('feed')}}">Feed</a>
                        <a href="{{ route('tags.index')}}">Tags</a>
                    @else
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <a href="{{ route('feed')}}">Feed</a>
                        <a href="{{ route('tags.index')}}">Tags</a>
                        <a href="{{ route('chat.index')}}">Chat</a>
                    @endif
                </div>
            </div>

            <!-- Search Bar -->
            <form action="{{ route('posts.search') }}">
                <div class="nav-search">
                    <div class="search-wrapper">
                        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" name="q" placeholder="Rechercher..." autocomplete="on" />
                        <kbd class="search-shortcut">⌘K</kbd>
                    </div>
                </div>
            </form>


            <!-- Settings Dropdown -->
            <div class="user-pp">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button>
                            <div id="pp"><img src="{{ asset('storage/' . Auth::user()->picture_profil) }}" alt="test"></div>
                            <div id="user">{{ Auth::user()->name }}</div>

                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div>
                <button @click="open = ! open">
                    <svg stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}">
        <div>
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Search -->
        <div class="nav-search-mobile">
            <div class="search-wrapper">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="text" name="search" placeholder="Rechercher..." autocomplete="off" />
            </div>
        </div>

        <!-- Responsive Settings Options -->
        <div>
            <div>
                <div>{{ Auth::user()->name }}</div>
                <div>{{ Auth::user()->email }}</div>
            </div>

            <div>
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
