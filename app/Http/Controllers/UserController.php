<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Colaborador;
use App\Models\Loja;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $user = auth()->user();
            $colaborador_id = $user->colaborador_id;
            if($user->hasRole('super_admin')){
                    // SELECTIONANDO TODOS OS USUÁRIOS DO BANCO DE DADOS
                    $users = User::orderBy('id')->paginate(10);
                    // CONTANDO O TOTAL DE USUÁRIOS
                    $tot = User::count();
                    // RETORNANDO A VIEW COM OS USUÁRIOS
                    $roles = Role::all();
                    //Selecionar colaboradores para exibir na view
                    $colaboradores = Colaborador::all();
                    $lojas = Loja::all();
                    // Selecionar roles owner e manager para exibir na view
                    // $roles = Role::whereIn('name', ['owner', 'manager'])->get();
                    return view('users.indexx', compact('users', 'tot','roles', 'colaboradores', 'lojas'));
            }

            if ($user->hasRole('owner')){
                    $users  = User::where('colaborador_id', $colaborador_id)->paginate(50);
                    $tot = User::where('colaborador_id', $colaborador_id)->count();
                    $roles = Role::whereIn('name', ['manager', 'seller'])->get();
                    $lojas = Loja::where('colaborador_id', $colaborador_id)->get();
                    $colaboradores = [];
                    // dd($colaboradores);

                return view('users.indexx', 
                compact('users','tot', 'roles','colaboradores', 'lojas'));
            }


            //Selecionar usuar de roles manager
            if($user->hasRole('manager')){
                // ID da empresa do gerente
                // Lista de Lojas da empresa
                $loja_id = $user->loja_id;
                $lojas = Loja::where('colaborador_id', $colaborador_id)
                        ->where('gerente_id', $loja_id)
                        ->get();

                // Lista apenas utilizadores da empresa do gerente
                $users = User::where('colaborador_id', $colaborador_id)
                            ->where('loja_id', $loja_id)
                            ->orderBy('created_at', 'ASC')
                            ->paginate(10);
                // Contagem correta
                $tot = User::where('colaborador_id', $colaborador_id)->count();

                // Roles que o gerente pode atribuir
                $roles = Role::whereIn('name', ['manager', 'seller'])->get();

                // Dados do colaborador (empresa)
                $colaboradores = Colaborador::where('id', $colaborador_id)->get();
                return view('users.indexx', compact('users', 'tot', 'roles', 'colaboradores', 'lojas'));
            }


        } catch (\Throwable $th) {
            //throw $th;
            if(config('app.debug')){
                return redirect()->route('user.index')->with('error', 'Houve erro, tente de novo '.$th->getMessage());
            }
            return redirect()->route('user.index')->with('error', 'Houve erro, tente de novo ');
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
    public function store(StoreUserRequest $request)
    {
        // Autoriza a criação
        // dd(auth()->user()->id);
        $this->authorize('create', User::class);

        try {
            $request->validate([
                'name'=>'required|unique:users|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:4|confirmed',
                'perfil' => 'required|exists:roles,name',
                'colaborador_id' => 'exists:colaboradors,id',
                
                ]);
                
            //code...
             // Criar utilizador manualmente
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->colaborador_id = $request->colaborador_id; // gerente cria dentro da sua empresa
            $user->loja_id = $request->loja_id;
            $user->inserted_by = auth()->user()->id;
            $user->save();

            if ($request->filled('perfil') && Role::where('name', $request->perfil)->exists()) {
                $user->syncRoles([$request->perfil]);
            }


            return redirect()->route('user.index')->with('success', 'Usuário criado com sucesso');


               ##-- Testar se utilizador é administrador ou coordenador de Nacional --#
            // if(Auth::user()->hasRole('super_admin')){
            //     if($request->perfil =="super_admin"){
            //         $user = new User();
            //         $user->name=$request->name;
            //         $user->email=$request->email;
            //         $user->password= Hash::make($request->password);
            //         $user->is_active= false;
            //         $user->save();
            //         if($user->hasRole($request->perfil)){ // -- Verificar se utilizador não tem perfil -- #
            //         return redirect(route('user.index'))->with('success', '[OK] Utilizador registado.');
            //         }
            //         $user->assignRole($request->perfil); ## -- Registar se utilizador não tem perfil -- #
            //         return redirect(route('user.index'))->with('success', '[OK] Utilizador registado com sucesso.');
            //     }elseif($request->perfil=="owner"){

            //         $user = new User();
            //         $user->name=$request->name;
            //         $user->email=$request->email;
            //         $user->password= Hash::make($request->password);
            //         $user->is_active= false;
            //         // $user->colaborador_id = $request->colaborador_id;
            //         $user->save();
            //         if($user->hasRole($request->perfil)){ // -- Verificar se utilizador não tem perfil -- #
            //         return redirect(route('user.index'))->with('success', '[OK] Utilizador registado.');
            //         }
            //         $user->assignRole($request->perfil); ## -- Registar se utilizador não tem perfil -- #
            //         return redirect(route('user.index'))->with('success', '[OK] Utilizador registado com sucesso.');

            //     }

            // }elseif(Auth::user()->hasRole('owner')){

            //     if(($request->perfil=="owner") ){
            //         // $user = new User();
            //         // $user->name=$request->name;
            //         // $user->email=$request->email;
            //         // $user->password= Hash::make($request->password);
            //         // $user->is_active= false;
            //         // $user->colaborador_id = Auth::user()->colaborador_id;
            //         // $user->save();
            //         // if($user->hasRole($request->perfil)){ // -- Verificar se utilizador não tem perfil -- #
            //         // return redirect(route('user.index'))->with('success', '[OK] Utilizador registado.');
            //         // }
            //         // $user->assignRole($request->perfil); ## -- Registar se utilizador não tem perfil -- #
            //         // return redirect(route('user.index'))->with('success', '[OK] Utilizador registado com sucesso.');

            //     }elseif($request->perfil=="manager"){ //Testar se utilizador é oordenador de provincia
            //         // $user = new User();
            //         // $user->name=$request->name;
            //         // $user->email=$request->email;
            //         // $user->password= Hash::make($request->password);
            //         // $user->is_active= false;
            //         // $user->provincia_id = $request->provincia_id;
            //         // $user->colaborador_id = Auth::user()->colaborador_id;
            //         // $user->save();

            //         // if($user->hasRole($request->perfil)){## -- Verificar se utilizador não tem perfil -- #
            //         // return redirect(route('user.index'))->with('success', '[OK] Utilizador registado.');
            //         // }
            //         // $user->assignRole($request->perfil);## -- Registar se utilizador não tem perfil -- #
            //         // return redirect(route('user.index'))->with('success', '[OK] Utilizador registado com sucesso.');

            //     }elseif($request->perfil=="seller"){//Testar se utilizador é Coordenador Regional
            //         // $user = new User();
            //         // $user->name=$request->name;
            //         // $user->email=$request->email;
            //         // $user->password= Hash::make($request->password);
            //         // $user->is_active= false;
            //         // $user->provincia_id = $request->provincia_id;
            //         // $user->regiao_id = $request->regiao_id;
            //         // $user->colaborador_id = Auth::user()->colaborador_id;
            //         // $user->save();
            //         // if($user->hasRole($request->perfil)){ ## -- Verificar se utilizador não tem perfil -- #
            //         // return redirect(route('user.index'))->with('success', '[OK] Utilizador registado.');
            //         // }
            //         // $user->assignRole($request->perfil);## -- Registar se utilizador não tem perfil -- #
            //         // return redirect(route('user.index'))->with('success', '[OK] Utilizador registado com sucesso.');

            //     // }elseif($request->perfil=="Circulo"){ //Testar se utilizador é Coordenador de Circulo
            //     //     $user = new User();
            //     //     $user->name=$request->name;
            //     //     $user->email=$request->email;
            //     //     $user->password= Hash::make($request->password);
            //     //     $user->is_active= false;
            //     //     $user->provincia_id = $request->provincia_id;
            //     //     $user->circulo_id = $request->circulo_id;
            //     //     $user->regiao_id = $request->regiao_id;
            //     //     $user->colaborador_id = Auth::user()->colaborador_id;
            //     //     $user->save();
            //     //     if($user->hasRole($request->perfil)){## -- Verificar se utilizador não tem perfil -- #
            //     //         return redirect(route('user.index'))->with('success', '[OK] Utilizador registado.');
            //     //     }
            //     //     $user->assignRole($request->perfil);## -- Registar se utilizador não tem perfil -- #
            //     //     return redirect(route('user.index'))->with('success', '[OK] Utilizador registado com sucesso.');
            //     }elseif($request->perfil=="seller"){ //Testar se utilizador é Supervisor
            //         // $user = new User();
            //         // $user->name=$request->name;
            //         // $user->email=$request->email;
            //         // $user->password= Hash::make($request->password);
            //         // $user->is_active= false;
            //         // $user->provincia_id = $request->provincia_id;
            //         // $user->circulo_id = $request->circulo_id;
            //         // $user->regiao_id = $request->regiao_id;
            //         // $user->sector_id = $request->sector_id;
            //         // $user->colaborador_id = Auth::user()->colaborador_id; //Recuperar ID de colaborador para usuario
            //         // $user->save();
            //         // if($user->hasRole($request->perfil)){## -- Verificar se utilizador não tem perfil -- #
            //         //     return redirect(route('user.index'))->with('success', '[OK] Utilizador registado.');
            //         // }
            //         // $user->assignRole($request->perfil);## -- Registar se utilizador não tem perfil -- #
            //         // return redirect(route('user.index'))->with('success', '[OK] Utilizador registado com sucesso.');
            //     }elseif($request->perfil=="seller"){ //Testar se utilizador é Supervisor
            //         // $user = new User();
            //         // $user->name=$request->name;
            //         // $user->email=$request->email;
            //         // $user->password= Hash::make($request->password);
            //         // $user->is_active= false;
            //         // $user->provincia_id = $request->provincia_id;
            //         // $user->circulo_id = $request->circulo_id;
            //         // $user->regiao_id = $request->regiao_id;
            //         // $user->sector_id = $request->sector_id;
            //         // $user->colaborador_id = Auth::user()->colaborador_id;
            //         // $user->save();
            //         // if($user->hasRole($request->perfil)){## -- Verificar se utilizador não tem perfil -- #
            //         //     return redirect(route('user.index'))->with('success', '[OK] Utilizador registado.');
            //         // }
            //         // $user->assignRole($request->perfil);## -- Registar se utilizador não tem perfil -- #
            //         // return redirect(route('user.index'))->with('success', '[OK] Utilizador registado com sucesso.');
            //     }
            // }



        } catch (\Throwable $th) {
            //throw $th;
            return redirect(route('user.index'))->with('error', 'Houve erro, tente de novo '. $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        //
        // Autoriza a criação
        $this->authorize('update', $user);

        try {
            // $data = $request->validated(); // Obtém os dados validados do formulário
              $request->validate([
                'name'=>'required|string|max:255',
                'email' => 'required|string|email|max:255|',
                'password' => 'string|min:4|confirmed',
                'perfil' => 'required|exists:roles,name',
                'colaborador_id' => 'exists:colaboradors,id',

              ]);
            if ($request->filled('password')) {  //Verificar se password esta preenchido
                $user->password = Hash::make($request->password);
            } else {
                unset($user->password);
            }


            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->colaborador_id = $request->colaborador_id;
            // if auth()->user()->hasrole('owner')
             $user->loja_id = $request->loja_id;
             $user->updated_by = auth()->user()->id;
            $user->save();

            if ($request->filled('perfil') && Role::where('name', $request->perfil)->exists()) {
                $user->syncRoles([$request->perfil]);
            }


            // Ajax, retorna jSON
            // if($request->ajax()){
            //     return response()->json(['success' => true]);
            // }
            return redirect()->route('user.index')->with('success', 'Usuário atualizado com sucesso');
        } catch (\Exception $e) {
            //throw $th;
            if(config('app.debug')){
                return redirect(route('user.index'))->with('error', 'Houve erro : ' . $e->getMessage());
            }
            return redirect()->route('user.index')->with('error', 'Houve erro. Tente novamente!'. $e->getMessage());
            // if($request->ajax()){
            //     return response()->json(
            //         [
            //             'success' => false,
            //             'message' => $e->getMessage()
            //         ], 500
            //      );
            //      return back()->withErrors($e->getMessage());
            // }
        }



    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {

        try {
            //code...
            $user = User::findOrFail($user->id);
            //verificando se o usuário existe
            if (!$user) {
                return redirect()->route('user.index')->with('error', 'Usuário não encontrado');
            }elseif($user->is_active==true){
                return redirect()->route('user.index')->with('error', 'Usuário activo, não pode ser excluido');
            }

            $user->deleted_by = auth()->id;
            $user->delete();
            return redirect()->route('user.index')->with('success', 'Usuário excluído com sucesso');
        } catch (\Throwable $th) {
            //throw $th;
            if(config('app.debug')){
                return redirect(route('user.index'))->with('error', 'Houve erro : ' . $th->getMessage());
            }
            return redirect()->route('user.index')->with('error', 'Usuário não encontrado');
        }
    }

    public function forceDelete($id)
    {

        try {
            //code...
            $user = User::onlyTrashed()->findOrFail($id);
            //verificando se o usuário existe
            // dd($user->id);
            if (!$user) {
                return redirect()->route('user.deleted')->with('error', 'Usuário não encontrado');
                }

            // 2) Autorizar
             $this->authorize('forceDelete', $user);
             $user->update(['gerente_id' => null]);
            //Apagar definitiva
            $user->forceDelete();
            return redirect()->route('user.deleted')->with('success', 'Usuário excluído com sucesso');
        } catch (\Throwable $th) {
            //throw $th;
            if(config('app.debug')){
                return redirect(route('user.deleted'))->with('error', 'Houve erro : ' . $th->getMessage());
            }
            return redirect()->route('user.deleted')->with('error', 'Usuário não encontrado');
        }
    }


    public function deleted(){
    $users = User::onlyTrashed()->paginate(10);
    $tot = User::onlyTrashed()->count();
    return view('users.deleted', compact('users','tot'));
    }


    public function restore(User $user)
        {
            $user = User::onlyTrashed()->findOrFail($user->id);
            $user->restore();
            return redirect()->route('user.deleted')
            ->with('success', 'Usuário restaurado com sucesso!');
        }

    public function check(User $user){
        try {
            //code...
           // $user = User::find($id);

            // Alternar estado
            $user->is_active = !$user->is_active;
            // Registrar quem fez a alteração
            $user->updated_by = auth()->id();
            $user->save();
            $estado = $user->is_active ? 'activo' : 'inactivo';
            return redirect()->route('user.index')
                ->with('success', "Utilizador {$user->name} está agora {$estado}.");

        } catch (\Throwable $th) {
             if(config('app.debug')){
                 return redirect(route('user.index'))->with('error', '[DEBUG] Houve erro, utilizador não activo.');
             }
          return redirect(route('user.index'))->with('error', '[ERRO] Utilizador não activo.');
          }

    }
}
