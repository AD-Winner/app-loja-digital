<?php

namespace App\Http\Controllers;

use App\Models\Regiao;
use App\Http\Requests\StoreRegiaoRequest;
use App\Http\Requests\UpdateRegiaoRequest;

class RegiaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $tot = Regiao::count();
        $regiaos = Regiao::all();
        return view('regiaos.index', compact('regiaos', 'tot'));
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
    public function store(StoreRegiaoRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Regiao $regiao)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Regiao $regiao)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRegiaoRequest $request, Regiao $regiao)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Regiao $regiao)
    {
        //
    }
}
