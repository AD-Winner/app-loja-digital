<?php

namespace App\Http\Controllers;

use App\Models\Despesa;
use App\Http\Requests\StoreDespesaRequest;
use App\Http\Requests\UpdateDespesaRequest;
use Illuminate\Support\Str;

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
        try {
            //code...
            $user = auth()->user();
            if ($user->hasRole('manager')){ // Se usuario for de manager entao
                    $colaborado_id = $user->colaborador_id;
                    $loja_id = $user->loja_id;

                $request->validate([
                'motivo_despesa' => 'required|string|max:50',
                'valor_despesa' => 'required|numeric',
                'comprovativo_despesa' => 'nullable|string|max:191'
                    ]);

                $despesa = new Despesa();

                $despesa->motivo_despesa = $request->motivo_despesa;
                $despesa->valor_despesa = $request->valor_despesa;
                $despesa->comprovativo_despesa = $request->comprovativo_despesa;

                $despesa->colaborador_id = $colaborado_id;
                $despesa->loja_id = $loja_id;

                $despesa->inserted_by = $user->id;

                $despesa->save();
                return redirect()
                        ->route('despesa.index')
                        ->with('success', 'Despesa registada com sucesso.');
            }//Fim de IF com Manager

        } catch (\Throwable $th) {
            //throw $th;
           if (config('app.debug')) {
                return back()->with('error', 'Erro: ' . $th->getMessage());
             }

            return back()->with('error', 'Houve um erro! Tente novamente.');
        }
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
        try {
            //code...
            // dd($request);
            $request->validate([
                'edit_motivo_despesa' => 'required|string|max:191',
                'edit_valor_despesa' => 'required|numeric',
                'edit_comprovativo_despesa' => 'nullable|string|max:191'
            ]);
            $user =  auth()->user();
            $colaborado_id = $user->colaborador_id;
            $loja_id = $user->loja_id;
            // $despesa->id = 0;

            // dd($user->id);
            if ($user->hasRole('manager')){
                $despesaToUpdate = Despesa::findOrFail($despesa->id);
                // dd($request->);
                if (!$despesaToUpdate){ // Se não tem despesas correspondente, retorna erro
                    return back()->with('error', 'Despesa não encontrada. Tente de novo');
                }
                $despesaToUpdate->motivo_despesa =  Str::squish($request->input('edit_motivo_despesa'));
                $despesaToUpdate->valor_despesa = Str::squish($request->input('edit_valor_despesa'));
                $despesaToUpdate->comprovativo_despesa = Str::squish($request->input('edit_comprovativo_despesa'));
                $despesaToUpdate->updated_by = $user->id;
                $despesaToUpdate->save(); // Guardar alteracoes
                return redirect()
                    ->route('despesa.index')
                    ->with('success', 'Despesa atualizada com sucesso');

            }// Fi =m de verificar Role manager
        } catch (\Throwable $th) {
            //throw $th;
            if(config('app.debug')){

                return back()->with('error', 'Erro : '.$th->getMessage());
            }

             return back()->with('error', 'Houve erro! Tente novamente');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Despesa $despesa)
    {
        //
        try {
            //code...
            $despesaToDelete = Despesa::findOrFail($despesa->id);
            if(!$despesaToDelete){
                return back()->with('error', 'Despesa não encotrada.');
            }
            $despesaToDelete->forceDelete();
            return redirect()->route('despesa.index')
                    ->with('success', 'Registo eliminado com sucesso');
        } catch (\Throwable $th) {
            //throw $th;

            if (config('app.debug')){
                return back()->with('error', 'Erro : '.$th->getMessage());
            }

            return back()->with('error', 'Não foi possivel eliminar registo');
        }
    }
}
