<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreColaboradorRequest;
use App\Http\Requests\UpdateColaboradorRequest;
use App\Models\Colaborador;
use App\Models\Loja;
use App\Models\Regiao;
use App\Models\Sector;
use App\Models\TipoColaborador;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ColaboradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        try {
            //code...
            $regioes = Regiao::all();
            $sectores = Sector::all();
            $tipo_colaboradores = TipoColaborador::all();
            $tot = Colaborador::count();
            $colaboradors = Colaborador::orderBy('id', 'desc')->paginate(10);
            return view('colaboradors.index', compact('colaboradors', 'tot', 'regioes', 'sectores', 'tipo_colaboradores'));
        } catch (\Throwable $th) {
            //throw $th;
            // if (config('app.debug')) {
            //     return response()->json([
            //         'message' => $th->getMessage(),
            //         'file' => $th->getFile(),
            //         'line' => $th->getLine()
            //     ], 500);
            // } else {
            //     return response()->json([
            //         'message' => 'Ocorreu um erro ao carregar os colaboradores.'
            //     ], 500);
            // }

            if(config('app.debug')){
                return redirect()->route('colaborador.index')->with('error', 'Erro: ' . $th->getMessage() . ' em ' . $th->getFile() . ' na linha ' . $th->getLine());
            }
            return redirect()->route('colaborador.index')->with('error', 'Ocorreu um erro ao carregar os colaboradores.');

        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreColaboradorRequest $request)
    {
        //
        // dd($request->all());
        try{
            //code...
            $request->validate([
                'logo' => 'image|mimes:jpg,jpeg,png|max:2048',
                'nif' => 'string|max:20',
                'sigla' => 'string|max:255',
                'denominacao' => 'required|string|max:255',
                'contacto' => 'string|max:255',
                'email' => 'required|email|max:255',
                'morada' => 'string|max:255',
                'observacao' => 'string|max:255',

                'password' => 'required|string|min:4|confirmed',

                'regiao_id' => 'required|exists:regiaos,id',
                'sector_id' => 'required|exists:sectors,id',
                'tipo_id' => 'required|exists:tipo_colaboradors,id',
             ]);

            $colaborador = new Colaborador();
            $colaborador->sigla = $request->sigla;
            $colaborador->denominacao = $request->denominacao;
            $colaborador->morada = $request->morada;
            $colaborador->contacto = $request->contacto;
            $colaborador->regiao_id = $request->regiao_id;
            $colaborador->sector_id = $request->sector_id;
            $colaborador->email = $request->email;
            $colaborador->observacao = $request->observacao;
            $colaborador->nif = $request->nif;
            $colaborador->is_active = false;
            $colaborador->tipo_id = $request->tipo_id;
            // Guardar o logotipo

            if ($request->hasFile('logo')) {
                $path = $request->file('logo')->store('images/colaboradores', 'public');
                $colaborador->logo = $path;
            }
            $colaborador->inserted_by = auth()->id();
            $colaborador->save(); //Fim de gravar dados de colaborador
           // Definir o papel de acordo com o tipo
            $role = $request->tipo === 2 ? 'manager' : 'owner';
            // Criar usuário automaticamente
            $user = new User();
            $user->colaborador_id = $colaborador->id;
            $user->name = $request->sigla;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->is_active = false;
            $user->regiao_id = $request->regiao_id;
            $user->sector_id = $request->sector_id;
            $user->inserted_by = auth()->id();
            $user->save();
            // Atribuir o papel correto
            $user->assignRole($role);
            return redirect()
            ->route('colaborador.index')
            ->with('success', 'Parceiro e usuario principal  criado com sucesso!');

        }catch (\Throwable $th) {
            //throw $th;
            if(config('app.debug')){
                return redirect()->route('colaborador.index')->with('error', 'Erro: ' . $th->getMessage());
            }
            return redirect()->route('colaborador.index')->with('error', 'Ocorreu um erro ao criar o colaborador.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Colaborador $colaborador)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Colaborador $colaborador)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateColaboradorRequest $request, Colaborador $colaborador)
    {
        //
        // dd($request->all(), $request->file('edit-logo'));
        try {
            //code...
              $request->validate([
                'edit-logo' => 'image|mimes:jpg,jpeg,png|max:2048',
                'edit-nif' => 'string|max:20',
                'edit-sigla' => 'string|max:255',
                'edit-denominacao' => 'required|string|max:255',
                'edit-contacto' => 'string|max:255',
                'edit-email' => 'required|email|max:255',
                'edit-morada' => 'string|max:255',
                'edit-observacao' => 'string|max:255',
                'regiao_id' => 'required|exists:regiaos,id',
                'sector_id' => 'required|exists:sectors,id',
                'edit-tipo' => 'required|exists:tipo_colaboradors,id',
             ]);

        // dd($request);
            //Atualizar dados de colaborador
            /// Encontrar colaborador
            $colaborador_to_update = Colaborador::findOrFail($colaborador->id);
            $colaborador_to_update->sigla = Str::squish($request->input('edit-nome'));
            $colaborador_to_update->nif = Str::squish($request->input('edit-nif'));
            $colaborador_to_update->denominacao = Str::squish($request->input('edit-denominacao'));
            $colaborador_to_update->morada = Str::squish($request->input('edit-morada'));
            $colaborador_to_update->contacto = Str::squish($request->input('edit-contacto'));
            $colaborador_to_update->email = Str::squish($request->input('edit-email'));
            $colaborador_to_update->observacao = Str::squish($request->input('edit-observacao'));
            $colaborador_to_update->tipo_id = Str::squish($request->input('edit-tipo'));
            $colaborador_to_update->regiao_id = Str::squish($request->input('regiao_id'));
            $colaborador_to_update->sector_id = Str::squish($request->input('sector_id'));

            if($request->hasFile('edit-logo')){
                // 1. Apagar o logotipo antigo, se existir
                if($colaborador_to_update->logo && Storage::disk('public')->exists($colaborador_to_update->logo)){
                    Storage::disk('public')->delete($colaborador_to_update->logo);
                }


                //2. Guardar o novo logotipo
                $path = $request->file('edit-logo')->store('images/colaboradores', 'public');

                //3. Atualizar o campo no modelo
                $colaborador_to_update->logo = $path;
            }

            $colaborador_to_update->updated_by = auth()->id();
            $colaborador_to_update->save();
            return redirect()->route('colaborador.index')->with('success', 'Dados atualizados com sucesso');
        } catch (\Throwable $th) {
            //throw $th;
            if(config('app.debug')){
                        return redirect()->route('colaborador.index')->with('error', 'Houve erro : '.$th->getMessage());
            }

            return redirect()->route('colaborador.index')->with('error', 'Houve erro! Tente de novo.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Colaborador $colaborador)
    {
        //
        // dd(auth()->id());
        try {
            //code...
            $parceiro = Colaborador::findOrFail($colaborador->id);

            if($parceiro->is_active == true){
                return redirect()->route('colaborador.index')->with('error','Parceiro activo não pode ser excluido');
            }
            $parceiro->delete();
            $parceiro->deleted_by = auth()->id();
            $parceiro->save(); // Salvar o ID do usuário que realizou a exclusão

            return redirect()->route('colaborador.index')->with('success', 'Parceiro eliminado com sucesso!');
        } catch (\Throwable $th) {
            //throw $th;
            if(config('app.debug')){
                return redirect()->route('colaborador.index')->with('error', 'Erro: ' . $th->getMessage());
            }
            return redirect()->route('colaborador.index')->with('error', 'Ocorreu um erro ao eliminar.');
        }
    }

    public function check(Colaborador $colaborador){
        try {

            // Alternar estado
            $colaborador->is_active = !$colaborador->is_active;
            // Registrar quem fez a alteração
            $colaborador->updated_by = auth()->id();
            $colaborador->save();
            $estado = $colaborador->is_active ? 'activo' : 'inactivo';
            return redirect()
            ->route('colaborador.index')
            ->with('success', " {$colaborador->sigla} - {$colaborador->denominacao}  está agora {$estado}.");

        } catch (\Throwable $th) {
             if(config('app.debug')){
                 return redirect(route('colaborador.index'))->with('error', '[DEBUG] Houve erro, utilizador não activo.');
             }
          return redirect(route('user.index'))->with('error', '[ERRO] Utilizador não activo.');
          }

    }
}
