// Arquivo padrão do Laravel
import './bootstrap';
import { Modal } from 'bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    // Obtém a string JSON do atributo data-eventos e converte em um array JavaScript
    const eventos = JSON.parse(calendarEl.dataset.eventos);

    var calendar = new FullCalendar.Calendar(calendarEl, {
        headerToolbar: {
            // left: 'prev, next today',
            left: '',
            center: 'title',
            right: 'prev timeGridWeek dayGridMonth timeGridDay today next'
        },
        initialView: 'dayGridMonth',
        locale: 'pt-br',
        navLinks: true,
        selectable: true,
        selectMirror: true,
        editable: true,
        dayMaxEvents: true,
        dateClick: function (info) {
            abrirModalAgendamento(info);
        },
        eventClick: function (info) {
            abrirModalEdicao(info)
        },
        eventDrop: function (info) {
            atualizarEvento(info)
        },
        eventResize: function (info) {
            console.log(info)
        },

        events: eventos,

    });

    calendar.render();

    const modalEvento = new Modal(document.getElementById('modalEvento'));

    const modalConfirmacaoExclusao = new Modal(document.getElementById('modalConfirmacaoExclusao'));

    const caledarArea = document.querySelector('.calendar-area');

    function abrirModalAgendamento(info) {
        document.querySelector('#form-add-event').reset();
        document.querySelector('.modal-title h2').innerHTML = 'Cadastrar evento';

        // Deixa horario pré-definido no modal
        document.querySelector('#id').value = '';
        document.querySelector('#start').value = info.dateStr + " 08:00";
        document.querySelector('#end').value = info.dateStr + " 18:00";
        document.querySelector('#btn-deletar').classList.add('d-none');
        modalEvento.show();
    }

    function abrirModalEdicao(info) {
        // Formata data/hora 
        let data_start = [
            info.event.start.toLocaleString().replace(',', '').split(' ')[0].split('/').reverse().join('-'),
            info.event.start.toLocaleString().replace(',', '').split(' ')[1]
        ].join('T');

        let data_end = '';
        if (info.event.end) {
            data_end = [
                info.event.end.toLocaleString().replace(',', '').split(' ')[0].split('/').reverse().join('-'),
                info.event.end.toLocaleString().replace(',', '').split(' ')[1]
            ].join('T');
        } else {
            data_end = '';
        }

        // Carrega os inputs com os valores pré-defindos
        document.querySelector('.modal-title h2').innerHTML = 'Editar evento';
        document.querySelector('#id').value = info.event.id;
        document.querySelector('#title').value = info.event.title;
        document.querySelector('#inputGroupSelect01').value = info.event.backgroundColor || '';
        document.querySelector('#btn-deletar').classList.remove('d-none');
        document.querySelector('#start').value = data_start;
        document.querySelector('#end').value = data_end;

        modalEvento.show();
    };

    // Determina os campos obrigatórios
    let form_add_event = document.querySelector('#form-add-event');
    form_add_event.addEventListener('submit', function (event) {
        event.preventDefault();
        let elementTitle = document.querySelector('#title');
        let elementStart = document.querySelector('#start');

        if (elementTitle.value == '') {
            elementTitle.placeholder = 'Campo obrigatório*';
            elementTitle.style.borderColor = 'red';
            elementTitle.focus();
            return false;
        }
        if (elementStart.value == '') {
            elementStart.style.borderColor = 'red';
            elementStart.focus();
            return false;
        }

        let token = document.querySelector('meta[name="csrf-token"]').content;
        let id = document.querySelector('#id').value;
        let title = document.querySelector('#title').value;
        let color = document.querySelector('#color')?.value || '';
        let start = document.querySelector('#start').value;
        let end = document.querySelector('#end')?.value;

        let data = { id, title, color, start, end };

        if (id != '') {
            fetch(`/update-evento/${id}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Content-Type': 'application/json',
                    "Accept": "application/json"
                },
                body: JSON.stringify(data)
            })
                .then(async response => {
                    const containerErros = document.querySelector('#erros-validacao');

                    if (response.status === 422) {
                        const resultado = await response.json();

                        const mensagens = Object.values(resultado.errors).flat();

                        containerErros.replaceChildren();
                        containerErros.classList.remove('d-none');

                        mensagens.forEach(mensagem => {
                            const paragrafo = document.createElement('p');
                            paragrafo.textContent = mensagem;
                            containerErros.appendChild(paragrafo);
                        });

                        containerErros.classList.remove('d-none');
                        return;
                    }

                    if (!response.ok) {
                        throw new Error(`Erro HTTP: ${response.status}`);
                    }

                    window.location.reload();
                })
                .catch(error => {
                    console.error('Erro na atualização:', error);
                });

        } else {
            this.submit();
            modalEvento.hide();
        }

    });

    // Esconde o modal de edição/agendamento quando o botão deletar é clicado
    const botaoExcluir = document.querySelector('#btn-deletar');
    const elementoModalEvento = document.getElementById('modalEvento');
    if (elementoModalEvento.dataset.validationErrors === 'true') {
        modalEvento.show();
    }

    botaoExcluir.addEventListener('click', function () {
        elementoModalEvento.addEventListener('hidden.bs.modal', function () {
            modalConfirmacaoExclusao.show();
        }, { once: true });

        modalEvento.hide();
    });

    // Exclui o evento quando o botão de confirmação é clicado
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const botaoConfirmarExclusao = document.querySelector('#btnConfirmarExclusao');

    botaoConfirmarExclusao.addEventListener('click', function () {
        const id = document.querySelector('#id').value;
        fetch(`/destroy-evento/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': token
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erro requisição: ${response.status}`)
                }
                window.location.reload();

                const evento = calendar.getEventById(id);
                if (evento) {
                    evento.remove();
                }

                modalConfirmacaoExclusao.hide();
            })

            .catch(error => {
                console.error('Erro ao excluir evento:', error);
            });
    });

    // Requisição para atualizar o evento quando ele é editado/redimensionado no calendário
    function atualizarEvento(info) {
        let id = info.event.id
        let title = info.event.title
        let start = info.event.startStr
        let end = info.event.endStr ? info.event.endStr : '';

        let data = { id, title, start, end };

        fetch(`/update-evento/${id}`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': token,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erro da requisição: ${response.status}`);
                }
                window.location.reload();
            })
    }

    // Configurar o tempo de exibição das (_$SSESION) - Resposta das interações dos usúarios.
    let alerts = document.querySelector('.calendar-area-header');
    if (!alerts.innerHTML == '') {
        setTimeout(() => {
            alerts.style.transition = 'opacity 0.5 ease';
            alerts.style.transition = 0;
            setTimeout(() => { alerts.style.display = 'none'; })
        }, 4000);
    }






















});