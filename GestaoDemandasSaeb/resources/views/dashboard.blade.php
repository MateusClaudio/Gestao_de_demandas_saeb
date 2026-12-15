<x-app-layout>
    <div class="container_app py-0 d-flex">
        <div class="container d-none" id="container_welcome">
            <div class="card border-0 shadow-sm rounded-3 mb-4 text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-2">
                        {{ __('Bem-vindo(a), :name!', ['name' => Auth::user()->name]) }}
                    </h3>
                    <p class="mb-0 opacity-75">
                        {{ __("Você está conectado ao Guia de estudo da CTI.") }}
                    </p>
                </div>
            </div>

            <div class="row g-4 mb-4 d-none">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width:56px;height:56px;">
                                <span class="fw-bold fs-5">01</span>
                            </div>
                            <div>
                                <div class="text-muted small text-uppercase">Agenda</div>
                                <div class="fs-5 fw-semibold">Meus eventos</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3" style="width:56px;height:56px;">
                                <span class="fw-bold fs-5">02</span>
                            </div>
                            <div>
                                <div class="text-muted small text-uppercase">Conta</div>
                                <div class="fs-5 fw-semibold">{{ Auth::user()->name }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 d-none">
                <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between">
                    <div class="mb-3 mb-sm-0">
                        <h5 class="fw-semibold mb-1">Ações rápidas</h5>
                        <p class="text-muted mb-0">Acesse o calendário para gerenciar suas demandas.</p>
                    </div>
                    <a href="{{ route('evento.index') }}" class="btn btn-primary px-4 py-2">
                        Acessar calendário
                    </a>
                </div>
            </div>

        </div>

        <div id="sideBar" class="sideBar">

            <div class="sideBar_content">
                <ul id="side_items">

                     <li class="side-item">
                            <a href="{{ route('profile.edit') }}" class="nav-link">
                                <i class="fa-solid fa-circle-user"></i>
                                <span class="item_description">
                                    Perfil
                                </span>
                            </a>
                    </li> 

                    <li class="side-item">
                            <a href="{{ route('evento.index') }}" class="nav-link">
                                <i class="fa-regular fa-calendar-days"></i>
                                <span class="item_description">
                                    Agenda
                                </span>
                            </a>
                    </li> 

                    <li class="side-item active">
                            <a href="{{ route('evento.index') }}" class="nav-link">
                                <i class="fa-solid fa-shuffle"></i>
                                <span class="item_description">
                                    Cursos
                                </span>
                            </a>
                    </li>
                </ul>

                <button id="open_btn">
                    <i id="open_btn_icon" class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <div id="logout">
                <button id="logout_btn">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="item_description">
                        Sair
                    </span>
                </button>
            </div>
        </div>

        <div class=" p-5">
            <h1>Calendário</h1>
        </div>
        

    </div>
</x-app-layout>
