
@extends('layouts.app')
@section('content')
<div class="container">
    @hasrole('super_admin') <!-- Bloco para super_admin -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        {{ __('Dashboard') }}</div>

                    <div class="card-body  text-center">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <!-- <h1 class="h1 font-weight-bold "> Loja Digital </h1> -->
                        <div class="alert alert-info" role="alert"> <!-- Mensagem para super_admin -->
                            {{ __('Você é um administrador.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endhasrole <!-- Fim do bloco para super_admin -->
    <!-- Blocos para dono da empresa -->
    @hasrole('owner') <!-- Bloco para dono da empresa -->
        <div class="row justify-content-center"> <!-- Início do bloco para dono da empresa -->
            <div class="col-md-8"> <!-- Coluna para dono da empresa -->
                <div class="card">  <!-- Card para dono da empresa -->
                    <div class="card-header">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        {{ __('Dashboard') }}</div>

                    <div class="card-body  text-center"> <!-- Corpo do card para dono da empresa -->
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <!-- <h1 class="h1 font-weight-bold "> Loja Digital </h1> -->
                        <div class="alert alert-info" role="alert"> <!-- Mensagem para dono da empresa -->
                            {{ __('Você é um dono da empresa, veja seu dashboard.') }}
                        </div>
                    </div> <!-- Fim do corpo do card para dono da empresa -->
                </div> <!-- Fim do card para dono da empresa -->
            </div> <!-- Fim da coluna para dono da empresa -->
        </div>  <!-- Fim do bloco para dono da empresa -->
    @endhasrole <!-- Fim do bloco para dono da empresa -->

    @hasrole('manager') <!-- Bloco para gerente -->
        <div class="row justify-content-center"> <!-- Início do bloco para gerente -->
            <div class="col-md-8"> <!-- Coluna para gerente -->
                <div class="card"> <!-- Card para gerente -->
                    <div class="card-header">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        {{ __('Dashboard') }}
                    </div>

                    <div class="card-body  text-center"> <!-- Corpo do card para gerente -->
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <!-- <h1 class="h1 font-weight-bold "> Loja Digital </h1> -->
                        <div class="alert alert-info" role="alert"> <!-- Mensagem para gerente -->
                            {{ __('Você é um gerente.') }}
                        </div>
                    </div> <!-- Fim do corpo do card para gerente -->
                </div> <!-- Fim do card para gerente -->
            </div> <!-- Fim da coluna para gerente -->
        </div> <!-- Fim do bloco para gerente -->
    @endhasrole <!-- Fim do bloco para gerente -->

     @hasrole('seller') </div> <!-- Bloco para vendedor -->
        <div class="row justify-content-center"> <!-- Início do bloco para vendedor -->
            <div class="col-md-8"> <!-- Coluna para vendedor -->
                <div class="card"> <!-- Card para vendedor -->
                    <div class="card-header">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        {{ __('Dashboard') }}</div>

                    <div class="card-body  text-center"> <!-- Corpo do card para vendedor -->
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <h1 class="h1 font-weight-bold "> Loja Digital </h1>
                        <div class="alert alert-info" role="alert">
                            {{ __('Você é um vendedor, veja seu dashboard.') }}
                        </div>
                    </div> <!-- Fim do corpo do card para vendedor -->
                </div> <!-- Fim do card para vendedor -->
            </div> <!-- Fim da coluna para vendedor -->
        </div> <!-- Fim do bloco para vendedor -->
    @endhasrole <!-- Fim do bloco para vendedor -->

</div>
@endsection
