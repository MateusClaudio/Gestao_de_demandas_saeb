<x-app-layout>


    <div class="py-4">
        <div class="container">
            <div class="card border-0 shadow-sm rounded-3 mb-4 text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-2">
                        {{ __('Bem-vindo(a), :name!', ['name' => Auth::user()->name]) }}
                    </h3>
                    <p class="mb-0 opacity-75">
                        {{ __("Você está conectado ao RegistraAI.") }}
                    </p>
                </div>
            </div>

            <div class="row g-4 mb-4">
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

            <div class="card border-0 shadow-sm rounded-3">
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
    </div>
</x-app-layout>
