<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLojaRequest;
use App\Http\Requests\UpdateLojaRequest;
use App\Models\Colaborador;
use App\Models\Loja;
use App\Models\Regiao;
use App\Models\Sector;
use App\Models\TipoLoja;
use App\Models\User;

class LojaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    //     // dd(auth()->user()->roles);
    //     try {
    //         //code...
    //         //Recuperar lojas de empresas atraves de relacionamento com colaborador_id do usuário autenticado
    //         if (auth()->user()->hasRole('owner')) {
    //             //Verificar se usuario conectado é de tipo de colaborador Empresa ou idivididual

    //             if(auth()->user()->colaborador->topo_id === 1){ // Se for tipo 1-Empresa
    //                 $colaborador_id = auth()->user()->colaborador_id;
    //                  $tot = Loja::where('colaborador_id', $colaborador_id)
    //                     ->count();
    //                 $lojas = Loja::where('colaborador_id', $colaborador_id)
    //                     ->orderBy('id', 'desc')
    //                     ->paginate(10);
    //                         // Estas variáveis PRECISAM estar definidas
    //                     $tipo_lojas = TipoLoja::all();
    //                     // $colaboradors = Colaborador::where('id', $colaborador_id)->get();
    //                     $regioes = Regiao::all();
    //                     $sectores = Sector::all();
    //                     $users = User::where('colaborador_id', $colaborador_id)->get();
    //                 return view('lojas.index', compact('lojas', 'tot', 'tipo_lojas', 'regioes', 'sectores'));
    //             }else{
    //                 $colaborador_id = auth()->user()->colaborador_id;
    //                 $tot = Loja::where('colaborador_id', $colaborador_id)
    //                     ->count();
    //                 $lojas = Loja::where('colaborador_id', $colaborador_id)
    //                     ->orderBy('id', 'desc')
    //                     ->paginate(10);
    //                         // Estas variáveis PRECISAM estar definidas
    //                     $tipo_lojas = TipoLoja::all();
    //                     // $colaboradors = Colaborador::where('id', $colaborador_id)->get();
    //                     $users = User::where('colaborador_id', $colaborador_id)->get();
    //                     $regioes = Regiao::all();
    //                     $sectores = Sector::all();
    //                 return view('lojas.index', compact('lojas', 'users', 'tot', 'tipo_lojas', 'regioes', 'sectores'));
    //             }
    //         }elseif(auth()->user()->hasRole('super_admin')){

    //                 $tot = Loja::count();
    //                 $tipo_lojas = TipoLoja::all();
    //                 $colaboradors = Colaborador::all();
    //                 $regioes = Regiao::all();
    //                 $sectores = Sector::all();
    //                 $lojas = Loja::orderBy('id', 'desc')->paginate(10);
    //                 $users = User::all();
    //                 return view('lojas.index', compact('lojas','users', 'tot', 'tipo_lojas', 'colaboradors', 'regioes', 'sectores'));
    //         }
    //     } catch (\Throwable $th) {
    //         //throw $th;
    //         if(config('app.debug')){
    //             return redirect()->route('lojas.index')
    //             ->with('error', 'Houve erro. Tente de novo '.$th->getMessage());
    //         }
    //        return redirect()->route('lojas.index')
    //             ->with('error', 'Occorreu um erro. Tente de novo ');

    // }

    try {

        $user = auth()->user(); // Usuario conectado
        $colaborador = $user->colaborador; //Recuperar colaborador

        // dd($user->roles->pluck('name'));
        if (!$colaborador) {
            abort(500, 'Usuário sem empresas associado.');
            }

            // Variáveis comuns a todos
            $tipo_lojas = TipoLoja::all();
            $regioes    = Regiao::all();
            $sectores   = Sector::all();
            $users      = null; // default
            $colaboradors = null;

        if ($user->hasRole('owner')) { //OWNER
                $colaborador_id = $user->colaborador_id;
                // TIPO 1 = EMPRESA
                if ($colaborador->tipo_id == 1) {
                    $tipo_lojas = TipoLoja::all();
                    $regioes    = Regiao::all();
                    $sectores   = Sector::all();
                    $lojas = Loja::where('colaborador_id', $colaborador_id)
                        ->orderBy('id', 'desc')
                        ->paginate(10);
                    $tot = Loja::where('colaborador_id', $colaborador_id)->count();
                    $tipo_lojas = TipoLoja::all();
                    $users = User::where('colaborador_id', $colaborador_id)->get();
                    return view('lojas.index', compact('lojas','tot', 'tipo_lojas','regioes','sectores','users' ));
                }

                // TIPO 2 = INDIVIDUAL
                if ($colaborador->tipo_id == 2) {

                    // $loja = Loja::where('colaborador_id', $colaborador_id)->first();
                    // // transformar em coleção para a view funcionar igual
                    // $lojas = collect([$loja]);
                    // $tot = 1;
                    // return view('lojas.index', compact(
                    //     'lojas',
                    //     'tot',
                    //     'tipo_lojas',
                    //     'regioes',
                    //     'sectores',
                    //     'users' ));
                    return redirect()->route('home');
                 }
        }

        //SUPER_ADMIN
        if ($user->hasRole('super_admin')) {
            $tot = Loja::count();
            $tipo_lojas = TipoLoja::all();
            $colaboradors = Colaborador::all();
            $regioes = Regiao::all();
            $sectores = Sector::all();
            $lojas = Loja::orderBy('id', 'desc')->paginate(10);
            $users = User::all();
            return view('lojas.index', compact('lojas','users',
            'tot',
            'tipo_lojas',
            'colaboradors', 'regioes', 'sectores'));
        }

        //  if ($user->hasRole('manager')) {

        //     $tot = Loja::count();
        //     $tipo_lojas = TipoLoja::all();
        //     $colaboradors = Colaborador::all();
        //     $regioes = Regiao::all();
        //     $sectores = Sector::all();
        //     $lojas = Loja::orderBy('id', 'desc')->paginate(10);
        //     $users = User::all();
        //     return view('lojas.index', compact('lojas','users', 'tot', 'tipo_lojas', 'colaboradors', 'regioes', 'sectores'));
        // }

        return abort(403, 'Acesso negado');

        } catch (\Throwable $th) {

            if (config('app.debug')) {
                return back()->with('error', 'Houve erro : '. $th->getMessage(), $th->getLine(), $th->getFile());
            }

            return back()->with('error', 'Ocorreu um erro. Tente novamente.');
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
    public function store(StoreLojaRequest $request)
    {
        //
        // dd($request->all());
        try {
            //code...
            $request->validated([
                // 'cod_loja' => 'nullable|string|max:255|unique:lojas,cod_loja',
                'descricao_loja' => 'nullable|string|max:255',
                'bairro_loja' => 'nullable|string|max:255',
                'tel_loja' => 'nullable|string|max:20',
                'is_active' => 'nullable|boolean',

                'colaborador_id' => 'required|exists:colaboradors,id',
                'gerente_id' => 'required|exists:users,id',
                'tipo_id' => 'required|exists:tipo_lojas,id',

                'regiao_id' => 'nullable|exists:regioes,id',
                'sector_id' => 'nullable|exists:sectores,id',
            ]);

            // Gerar o código da loja usando o método estático
            $codigoLoja = Loja::gerarCodigoLoja($request->regiao_id, $request->sector_id, $request->colaborador_id);
            $loja = new Loja();
            $loja->cod_loja = $codigoLoja; // Atribuir o código gerado à loja
            $loja->descricao_loja = $request->descricao_loja;
            $loja->bairro_loja = $request->morada;
            $loja->tel_loja = $request->tel_loja;
            $loja->is_active = false;
            $loja->colaborador_id = $request->colaborador_id; // Setar o colaborador como responsável sujeito a ajustes conforme a lógica de negócio
            //  $loja->colaborador_id =  $request->colaborador_id;
            $loja->gerente_id = $request->gerente_id;  // Setar o gerente como o mesmo colaborador inicialmente, sujeito a ajustes conforme a lógica de negócio
            $loja->tipo_id = $request->tipo_id;
            $loja->regiao_id = $request->regiao_id;
            $loja->sector_id = $request->sector_id;
            $loja->inserted_by = auth()->id();
            $loja->save();
            return redirect()->route('loja.index')->with('success', 'Loja criada com sucesso!');
        } catch (\Throwable $th) {
            //throw $th;
            if (config('app.debug')) {
                return redirect()->route('loja.index')->with('error', 'Erro ao criar a loja: ' . $th->getMessage());
            }
            return redirect()->route('loja.index')->with('error', 'Erro ao criar a loja. Por favor, tente novamente.');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Loja $loja)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Loja $loja)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLojaRequest $request, Loja $loja)
    {
        //tentar atualizar a loja

    //  dd($request->all());
        try {
            $request->validated([
                'descricao_loja' => 'nullable|string|max:255',
                'bairro_loja' => 'nullable|string|max:255',
                'tel_loja' => 'nullable|string|max:20',
                'tipo_id' => 'nullable|exists:tipo_lojas,id',
                'regiao_id' => 'nullable|exists:regioes,id',
                'sector_id' => 'nullable|exists:sectores,id',
                'colaborador_id' => 'required|exists:colaboradors,id',
                'gerente_id' => 'required|exists:users,id',
                'tipo_id' => 'required|exists:tipo_lojas,id',
            ]);

            $loja->descricao_loja = $request->descricao_loja;
             $loja->tel_loja = $request->tel_loja;
            $loja->bairro_loja = $request->morada;
            $loja->tipo_id = $request->edit_tipo_id;
            $loja->colaborador_id = $request->colaborador_id; // Setar o colaborador como responsável sujeito a ajustes conforme a lógica de negócio
            //  $loja->colaborador_id =  $request->colaborador_id;
            $loja->gerente_id = $request->gerente_id;  // Setar o gerente como o mesmo colaborador inicialmente, sujeito a ajustes conforme a lógica de negócio
            $loja->tipo_id = $request->tipo_id;
            $loja->regiao_id = $request->regiao_id;
            $loja->sector_id = $request->sector_id;
            $loja->updated_by = auth()->id();
            $loja->save();
            return redirect()->route('loja.index')->with('success', 'Loja atualizada com sucesso!');
        } catch (\Throwable $th) {
            if (config('app.debug')) {
                return redirect()->route('loja.index')->with('error', 'Erro ao atualizar a loja: ' . $th->getMessage());
            }
            return redirect()->route('loja.index')->with('error', 'Erro ao atualizar a loja. Por favor, tente novamente.');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loja $loja)
    {
        //Tentar excluir a loja
        try {
            $loja->deleted_by = auth()->id();
            $loja->save();
            $loja->delete();
            return redirect()->route('loja.index')->with('success', 'Loja excluída com sucesso!');
        } catch (\Throwable $th) {
            if (config('app.debug')) {

                return redirect()->route('loja.index')->with('error', 'Erro ao excluir a loja: ' . $th->getMessage());
            }
            return redirect()->route('loja.index')->with('error', 'Erro ao excluir a loja. Por favor, tente novamente.');
        }
    }
}
