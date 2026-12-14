<nav class="navbar navbar-expand-md navbar-light bg-white border-bottom" x-data="{ open: false }">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logoCTI.png') }}" 
                alt="Application Logo" 
                style="height: 90px; width: auto;" 
                class="application-logo">
            </a>

        <!-- Hamburger -->
        <button class="navbar-toggler border-0" type="button" @click="open = ! open" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" :class="{ 'show': open }">
            <!-- Navigation Links -->
            <ul class="navbar-nav ms-md-4 me-auto mb-2 mb-md-0">
                <li class="nav-item">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Guia de Estudo CTI') }}
                    </x-nav-link>
                </li>
            </ul>

            <!-- Desktop Settings Dropdown -->
            <div class="d-none d-md-flex align-items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="btn btn-link text-decoration-none text-secondary d-inline-flex align-items-center px-2">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="ms-1" style="width: 1rem; height: 1rem; fill: currentColor;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('dashboard')">
                            {{ __('Inicio') }}
                        </x-dropdown-link>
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

            <!-- Mobile Settings -->
            <div class="d-md-none border-top mt-3 pt-3">
                <div class="px-1">
                    <div class="fw-semibold text-dark">{{ Auth::user()->name }}</div>
                    <div class="small text-muted">{{ Auth::user()->email }}</div>
                </div>

                <ul class="nav flex-column mt-2">
                    <li class="nav-item">
                        <x-responsive-nav-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-responsive-nav-link>
                    </li>

                    <!-- Authentication -->
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-responsive-nav-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-responsive-nav-link>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
