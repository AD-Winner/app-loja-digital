<?php

namespace App\Http\Controllers;

use App\Models\Despesa;
use App\Http\Requests\StoreDespesaRequest;
use App\Http\Requests\UpdateDespesaRequest;

class DespesaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        try{
            $user =auth()->user(); //Dados de usuario
            $colaborado_id = $user->colaborador_id; //Recuperar id de empresa
            if ($user->hasRole('super_admin')){
                return back()->with('error', 'Modulo em Desenvolvimento...');
            }

            if($user->hasRole('owner')){

            // $loja_id = $user->loja_id;
            $despesas = Despesa::where('colaborador_id', $colaborado_id)->paginate(10);
            $tot = Despesa::where('colaborador_id', $colaborado_id)->count();
            $sectores = [];
            $regioes = [];
            $colaboradors = [];
            $tipo_lojas = [];
              return view ('despesas.index', compact('despesas','tot','tipo_lojas', 'colaboradors', 'regioes', 'sectores'));
            }

            if($user->hasRole('manager')){
            $loja_id = $user->loja_id;
            $despesas = Despesa::where('colaborador_id', $colaborado_id)
                ->where('loja_id', $loja_id)
                ->paginate(10);
            $tot = Despesa::where('colaborador_id', $colaborado_id)
            ->where('loja_id', $loja_id)
            ->count();
            $sectores = [];
            $regioes = [];
            $colaboradors = [];
            $tipo_lojas = [];
              return view ('despesas.index', compact('despesas','tot','tipo_lojas', 'colaboradors', 'regioes', 'sectores'));

            }


            if($user->hasRole('seller')){

                //
            $loja_id = $user->loja_id;
            $despesas = Despesa::where('colaborador_id', $colaborado_id)
                ->where('loja_id', $loja_id)
                ->paginate(10);
            $tot = Despesa::where('colaborador_id', $colaborado_id)
                ->where('loja_id', $loja_id)
                ->count();
                $sectores = [];
                $regioes = [];
                $colaboradors = [];
                $tipo_lojas = [];
              return view ('despesas.index', compact('despesas','tot','tipo_lojas', 'colaboradors', 'regioes', 'sectores'));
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
    public function store(StoreDespesaRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Despesa $despesa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Despesa $despesa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDespesaRequest $request, Despesa $despesa)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Despesa $despesa)
    {
        //
    }
}
