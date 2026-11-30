<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RegistraAI</title>

    <!-- Carrega o SCSS e JS via Vite -->
    @vite(['resources/css/app.scss', 'resources/js/app.js'])

</head>
<body>
    <div class="modal fade"
    id="modalEvento"
    tabindex="-1"
    data-validation-errors="{{ $errors->any() ? 'true' : 'false' }}"
    >
        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">
                    <div class="modal-title"><h2>Cadastrar evento</h2></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <div id="erros-validacao" class="alert alert-danger d-none" role="alert"></div>
                
                <form action="{{ route('evento.store') }}" method="post" id="form-add-event">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id">                    
                        <input type="hidden" name="action" id="action" value="">


                        <div class="input-group input-group-sm mb-3">
                            <span class="input-group-text p-2" id="inputGroup-sizing-sm">Titulo</span>
                            <input type="text" class="form-control" name="title" id="title" required aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm">
                        </div>

                        <div class=" input-group mb-2">
                            <div class="input-group-prepend">
                                <label class="input-group-text" for="inputGroupSelect01">Opções</label>
                            </div>
                            <select name="color" id="inputGroupSelect01" class="form-control">
                                <option value="" disabled selected>Selecione a prioridade</option>
                                <option value="#64ee64">Baixa</option>
                                <option value="#e9a558">Média</option>
                                <option value="#e94b4b">Alta</option>
                            </select>
                        </div>

                        <div class="container_horarios d-flex flex-column">
                            <label class="mt-1" for="start">Data de início</label>
                            <input class="form-control p-2" type="datetime-local" name="start" id="start" required>

                            <label class="mt-1" for="end">Data do fim</label>
                            <input class="form-control p-2" type="datetime-local" name="end" id="end">
                        </div>

                    </div>

                <div class="modal-footer">
                    <button type="button" id="btn-deletar" class="btn btn-danger d-none" style="background: red;">
                        <svg style="width: 1rem; height: 1rem; fill: white;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M136.7 5.9C141.1-7.2 153.3-16 167.1-16l113.9 0c13.8 0 26 8.8 30.4 21.9L320 32 416 32c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 8.7-26.1zM32 144l384 0 0 304c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-304zm88 64c-13.3 0-24 10.7-24 24l0 192c0 13.3 10.7 24 24 24s24-10.7 24-24l0-192c0-13.3-10.7-24-24-24zm104 0c-13.3 0-24 10.7-24 24l0 192c0 13.3 10.7 24 24 24s24-10.7 24-24l0-192c0-13.3-10.7-24-24-24zm104 0c-13.3 0-24 10.7-24 24l0 192c0 13.3 10.7 24 24 24s24-10.7 24-24l0-192c0-13.3-10.7-24-24-24z"/></svg>
                        <span>Deletar</span>
                    </button>
                    <button type="submit" class="btn btn-success">Salvar</button>

                    
                    
                </div>
                </form>
            </div>
        </div> 
    </div>

    <div class="modal fade"
     id="modalConfirmacaoExclusao"
     tabindex="-1"
     aria-labelledby="tituloConfirmacaoExclusao"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                    <h5 class="modal-title"
                    id="tituloConfirmacaoExclusao">
                    Confirma exclusão
                    </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Fechar">
                </button>
            </div>

            <div class="modal-body">
                <p>
                    Deseja realmente excluir este evento? <br>
                    Essa ação não poderá ser desfeita.
                </p>
            </div>
            
            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                        id="btnCancelarExclusao">
                    Cancelar
                </button>

                <button type="button"
                        class="btn btn-danger"
                        id="btnConfirmarExclusao">
                    Excluir evento
                </button>
            </div>
        </div>
    </div>
</div>

    <div class="calendar-area">
        <div class="calendar-area-header">
            @if( session('success') )
                <div class="alert alert-success m-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if( session('error') )
                <div class="alert alert-danger m-3" role="alert">
                    {{ session('error') }}
                </div>
            @endif
        </div>
        <div id="calendar"
            data-eventos="{{ $eventos->toJson()}}">
        </div>
    </div>

    <script src="{{ asset('dist/index.global.min.js') }}"></script>
    <script src="{{ asset('core/locales/pt-br.global.min.js') }}"></script>
</body>
</html>
