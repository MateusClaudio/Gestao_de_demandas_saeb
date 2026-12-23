        <div id="sideBar" class="sideBar">

            <div class="sideBar_content">
                <ul id="side_items">

                     <li class="side-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <a href="{{ route('profile.edit') }}" class="nav-link">
                                <i class="fa-solid fa-circle-user"></i>
                                <span class="item_description">
                                    Perfil
                                </span>
                            </a>
                    </li> 

                    <li class="side-item {{ request()->routeIs('evento.*', 'dashboard') ? 'active' : '' }}">
                            <a href="{{ route('evento.index') }}" class="nav-link">
                                <i class="fa-regular fa-calendar-days"></i>
                                <span class="item_description">
                                    Agenda
                                </span>
                            </a>
                    </li> 

                    <li class="side-item {{ request()->routeIs('course.*') ? 'active' : '' }}">
                            <a href="{{ route('course.iframe') }}" class="nav-link">
                                <i class="fa-solid fa-book"></i>
                                <span class="item_description">
                                    Cursos
                                </span>
                            </a>
                    </li>

                    <li class="side-item {{ request()->routeIs('performance.*') ? 'active' : '' }}">
                            <a href="{{ route('performance.containerGrafico') }}" class="nav-link">
                                <i class="fa-solid fa-bolt"></i>
                                <span class="item_description">
                                    Performance
                                </span>
                            </a>
                    </li>
                </ul>

                <button id="open_btn">
                    <i id="open_btn_icon" class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <div id="logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" id="logout_btn">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="item_description">
                            Sair
                        </span>
                    </button>
                </form>
            </div>
        </div>