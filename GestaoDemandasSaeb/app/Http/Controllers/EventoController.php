<?php

namespace App\Http\Controllers;
use App\Http\Requests\EventoRequest;
use Illuminate\Http\Request;
use App\Models\Evento;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use PDOException;

# | get       | index()   | Lista registros 
# | get       | create()  | Mostra formulário
# | post      | store()   | Salva no banco
# | get       | show()    | Mostra registro
# | get       | edit()    | Carrega formulário p/ edição
# | put       | update()  | Atualiza os dados
# | delete    | destroy() | Remove os registros

class EventoController extends Controller
{
    // Listar eventos salvos no banco de dados.
    public function index(Request $request)
    {
        // Recupera apenas os eventos do usuário autenticado
        $eventos = $request->user()->events()
            ->orderBy('created_at', 'desc')
            ->get();
        
        # Apresenta o calendário (FullCalendar)
        return view('dashboard', ['eventos' => $eventos]);
    }
       
    public function store(EventoRequest $request)
    {
        $dados = $request->validated();
        $dados['user_id'] = $request->user()->id;

        try {
            $evento = Evento::create($dados);

            Log::info('Evento salvo: ', ['ID' => $evento->id] );
            return redirect()->route('evento.index')->with('success', 'Agendamento salvo!');
            

        } catch (PDOException $error) {

            Log::warning('Erro ao tentar salvar evento. Erro: ', $error->getMessage() );
            return redirect()->route('evento.index')->with('error', 'Não foi possível salvar o agendamento. Tente novamente mais tarde.');
        }
    }
    
    public function update(EventoRequest $request, Evento $eventoSelecionado)
    {
        $dados = $request->validated();

        try {
            $eventoSelecionado->update($dados);

            if($request->wantsJson()){
                
                $request->session()->flash('success', 'Agendamento atualizado!');
                return response()->json([
                    'message' => 'Agendamento atualizado com sucesso!',
                    'evento' => $eventoSelecionado
                ]);

            }
        
            Log::info('Evento atualizado: ', ['ID' => $eventoSelecionado->id]);

        } catch (PDOException $error) {

            Log::info(' Não foi possível atualizar. Erro: ', $error->getMessage() );

            $request->session()->flash('error', 'Não foi possível atualizar o agendamento. Tente novamente mais tarde.');
            return response()->noContent(500);

        }
    }

    public function destroy(Request $request, Evento $eventoSelecionado) 
    {
        try {

            $eventoSelecionado->delete();
            $request->session()->flash('success', 'Agendamento deletado!');
            return response()->noContent();
            
        } catch (PDOException $error) {
            $request->session()->flash('error','Não foi possível deletar o agendamento. Tente novamente mais tarde.');
            return response()->noContent(500);
        }

    }
}
