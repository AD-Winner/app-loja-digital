<?php

namespace App\Http\Controllers;

use App\Models\Loja;
use App\Models\Produto;
use App\Models\Regiao;
use App\Models\Sector;
use App\Models\TipoLoja;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user();
        $colaborador = $user->colaborador;
        $colaborador_id = $user->colaborador_id;

            // TIPO 1 = EMPRESA
            if ($user->hasRole('owner')) { //OWNER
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
                        $tipo_loja = 'Merda';
                        return view('home', compact('lojas','tot', 'tipo_lojas','regioes','sectores','users', 'tipo_loja' ));
                    }
            }
        if ($user->hasRole('manager')){
            // TIPO 2 = INDIVIDUAL
            if ($colaborador->tipo_id === 2) {
                $loja = Loja::where('colaborador_id', $colaborador_id)
                // ->where('gerente_id', $user->loja_id)
                ->first();
                $tipo_loja = $loja->tipo->tipo;
                // transformar em coleção para a view funcionar igual
                $lojas = collect([$loja]);
                $tot = 1;

                // dd($lojas[0]->cod_loja);
                return view('home', compact('lojas','tot','tipo_loja'));

            }elseif ($colaborador->tipo_id === 1) {  // TIPO 1 = EMPRESA
                $loja = Loja::where('gerente_id', $user->id)
                -> where('colaborador_id', $colaborador_id)
                // ->where('gerente_id', auth()->loja_id)
                ->first();
                // dd($loja);
                $tipo_loja = $loja->tipo->tipo;
                // transformar em coleção para a view funcionar igual
                $lojas = collect([$loja]);
                $tot = 1;
                //  dd($lojas[0]->tipo->tipo);
                return view('home', compact(
                    'lojas','tot','tipo_loja'));
             }
        }

         if ($user->hasRole('seller')){
            // TIPO 2 = INDIVIDUAL

                $loja = Loja::where('colaborador_id', $colaborador_id)
                // ->where('gerente_id', $user->loja_id)
                ->first();
                $tipo_loja = $loja->tipo->tipo;
                // transformar em coleção para a view funcionar igual
                $lojas = collect([$loja]);
                $tot = 1;
                //Selecionar Produto da loja
                $produtos = Produto::where('colaborador_id', $colaborador_id)
                    ->where('loja_id', $loja->id)->paginate(25);
                // dd($lojas[0]->cod_loja);
                return view('home', compact('lojas','tot','tipo_loja', 'produtos'));


        }
        return view('home');
    }
        // return view('estoques.index');



    public function getSectores($regiao_id){
        $sectores = Sector::where('regiao_id', $regiao_id)->get();
        return response()->json($sectores);
    }
}
