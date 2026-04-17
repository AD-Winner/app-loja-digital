<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Produto;
use Illuminate\Support\Str;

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
        try {
            //code...
            // dd($request);
            $request->validated([
               'nome_produto' => 'required|string|max:191',
               'descricao_produto' => 'nullable|string|max:191',
               'preco_produto' => 'nullable|numeric',
            ]);

            $user = auth()->user();
            $loja_id = $user->loja_id;
            $colaborado_id = $user->colaborador_id;

            if ($user->hasRole('manager')){
                $produto = new Produto();

                $produto->nome_produto = Str::squish($request->input('nome_produto'));
                $produto->descricao_produto = Str::squish($request->input('descricao_produto'));
                $produto->preco_produto = Str::squish($request->input('preco_produto'));
                $produto->colaborador_id = $colaborado_id;
                $produto->loja_id = $loja_id;
                $produto->inserted_by = $user->id;
                $produto->save();

                return redirect()
                    ->route('produto.index')
                    ->with('seccess', 'Dados de Produto registado com sucesso.');
            }
        } catch (\Throwable $th) {
            //throw $th;
            if (config('app.debug')){
                return back()->with('error',
                      'Erro : '.$th->getMessage());
            }

            return redirect()->route('produto.index')
            ->with('error', 'Houve erro ao registar dados de Produto. Tente de novo');
        }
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
        try {
            //code...
            dd($request);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produto $produto)
    {
        //
    }
}
