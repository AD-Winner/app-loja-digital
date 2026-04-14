<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {


        try {
            //code...
            $user =auth()->user(); //Dados de usuario
            $colaborado_id = $user->colaborador_id; //Recuperar id de empresa
            if ($user->hasRole('super_admin')){
                return back()->with('error', 'Modulo em Desenvolvimento...');
            }

            if($user->hasRole('owner')){

            $produtos = Produto::where('colaborador_id', $colaborado_id)->paginate(50);
            $tot = Produto::where('colaborador_id', $colaborado_id)->count();
               $sectores = [];
                $regioes = [];
                $colaboradors = [];
                $tipo_lojas = [];
                return view ('produtos.index', compact('produtos','tot','tipo_lojas', 'colaboradors', 'regioes', 'sectores'));
            }

            if($user->hasRole('manager')){

                //
                $loja_id = $user->loja_id;
                $produtos = Produto::where('colaborador_id', $colaborado_id)
                    ->where('loja_id', $loja_id)
                    ->paginate(10);
                $tot = Produto::where('colaborador_id', $colaborado_id)
                    ->where('loja_id', $loja_id)
                    ->count();
                $sectores = [];
                $regioes = [];
                $colaboradors = [];
                $tipo_lojas = [];
                return view ('produtos.index', compact('produtos','tot','tipo_lojas', 'colaboradors', 'regioes', 'sectores'));
            }


            if($user->hasRole('seller')){

                //
                $loja_id = $user->loja_id;
                $produtos = Produto::where('colaborador_id', $colaborado_id)
                    ->where('loja_id', $loja_id)
                    ->paginate(10);
                $tot = Produto::where('colaborador_id', $colaborado_id)
                    ->where('loja_id', $loja_id)
                    ->count();
                $sectores = [];
                $regioes = [];
                $colaboradors = [];
                $tipo_lojas = [];
                return view ('produtos.index', compact('produtos','tot','tipo_lojas', 'colaboradors', 'regioes', 'sectores'));
            }
        } catch (\Throwable $th) {
            //throw $th;
            if( config('app.debug')){

                return back()->with('error', 'Houve erro.' .$th->getMessage());
            }
              return back()->with('error', 'Houve erro.');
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
    public function store(StoreProdutoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Produto $produto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produto $produto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProdutoRequest $request, Produto $produto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produto $produto)
    {
        //
    }
}
