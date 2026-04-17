
@extends('layouts.app')

@section('content')
<div class="container">
    @hasrole('super_admin') <!-- Bloco para super_admin -->
        <div class="row justify-content-center">
            <div class="col-md-10 ">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        {{ __('Dashboard') }}
                        <span class="text-muted badge rounded ml-2  d-flex float-end">
                             <span class="text-muted badge rounded ml-2 d-flex float-end">
                          {{ strtoupper(auth()->user()->roles->pluck('name')->first() ? 'Empresa' : '') }}
                             {{ auth()->user()->colaborador?->sigla ? '-' . strtoupper(auth()->user()->colaborador->sigla) : ''. auth()->user()->last_seen->format('d/m/Y H:i:s') }}
                        </span>
                    </div>
                    <div class="card-body  text-center">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <!-- <h1 class="h1 font-weight-bold "> Loja Digital </h1> -->
                        <div class="alert alert-info" role="alert"> <!-- Mensagem para super_admin -->
                            {{ __('Você é um administrador, aqui está seu dashboard.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endhasrole <!-- Fim do bloco para super_admin -->
    <!-- Blocos para dono da empresa -->
    @hasrole('owner') <!-- Bloco para dono da empresa -->
        <div class="row justify-content-center"> <!-- Início do bloco para dono da empresa -->
            <div class="col-md-10"> <!-- Coluna para dono da empresa -->
                <div class="card">  <!-- Card para dono da empresa -->
                    <div class="card-header">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        {{ __('Dashboard') }}
                        <span class="text-muted badge rounded ml-2  d-flex float-end">
                             {{  strtoupper(auth()->user()->roles->pluck('name')->first() ?  strtoupper(auth()->user()->colaborador->sigla) : '') }}
                             {{-- {{'-' . strtoupper(auth()->user()->colaborador->sigla) . ' - ' . auth()->user()->last_seen->format('d/m/Y H:i:s') }} --}}
                       </span>
                    </div>

                    <div class="card-body  text-center"> <!-- Corpo do card para dono da empresa -->
                        @include('piquenas.menu')
                        @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                        @endif
                        <!-- <h1 class="h1 font-weight-bold "> Loja Digital </h1> -->
                        <div class="alert alert-info" role="alert">
                            <!-- Mensagem para dono da empresa -->
                            {{ __('Modulo em Desenvolvimento para  '.auth()->user()->colaborador->tipo->tipo. ', breve seu dashboard.') }}


                        </div>
                    </div> <!-- Fim do corpo do card para dono da empresa -->
                </div> <!-- Fim do card para dono da empresa -->
            </div> <!-- Fim da coluna para dono da empresa -->
        </div>  <!-- Fim do bloco para dono da empresa -->
    @endhasrole <!-- Fim do bloco para dono da empresa -->

    @hasrole('manager') <!-- Bloco para gerente -->
        <div class="row justify-content-center"> <!-- Início do bloco para gerente -->
            <div class="col-md-10"> <!-- Coluna para gerente -->
                <div class="card bg-white border-1 shadow-sm"> <!-- Card para gerente -->
                    <div class="card-header">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        {{ __('Dashboard') }}
                        @if (session('status'))
                            <div class="alert alert-success " role="alert">
                                {{ session('status') }}
                            </div>
                        @endif
                         <span class="text-muted badge rounded ml-2  d-flex float-end">
                              {{  (auth()->user()->roles->pluck('name')->first() ? 'Empresa' : '') }}
                            {{ auth()->user()->colaborador?->sigla ? '-' . (auth()->user()->colaborador->sigla) : '-'. now()->format('d F Y') }}
                        </span>
                    </div>


            <div class="card-body  text-center"> <!-- Corpo do card para gerente -->
                     {{-- Inicio de nav bar --}}
                     @include('piquenas.menu')
                     {{-- Fim de nav bar --}}
                <div class="row g-3 mt-1  ">
                            {{-- Cabeçalho com total e tipo --}}
                            {{-- <div class="col-12">
                                <div class="alert alert-primary d-flex justify-content-between align-items-center">
                                    <span> --}}
                                        {{-- <i class="fas fa-store-alt text-info"> </i> --}}
                                        {{-- <strong>{{ $tot }}</strong> - {{ $tipo_loja }}
                                    </span>
                                    <span class="small text-muted">
                                    {{ __('Data : ') }} {{ now()->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div> --}}
                            {{-- CARD PRINCIPAL DA LOJA --}}
                                <div class="col-md-4">
                                    <div class="card shadow-sm border-0 h-100 text-start">
                                        <div class="card-body">

                                            {{-- <hr> --}}
                                            <h5 class="card-title fw-bold mb-3">
                                                <i class="fas fa-store-alt"> - </i>
                                                {{ $lojas[0]->tipo->tipo }}
                                            </h5>
                                            <p class="mb-1"><strong>{{ __('Código:') }}</strong> {{ $lojas[0]->cod_loja }}</p>
                                            <p class="mb-1"><strong>{{ __('Descrição:') }}</strong> {{ $lojas[0]->descricao_loja }}</p>
                                            <p class="mb-1"><strong>{{ __('Localização:') }}</strong> {{ $lojas[0]->bairro_loja }}</p>
                                            <p class="mb-1"><strong>{{ __('Telefone:') }}</strong> {{ $lojas[0]->tel_loja }}</p>
                                            <p class="mt-3">
                                                <span class="badge {{ $lojas[0]->is_active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $lojas[0]->is_active ? 'Ativa' : 'Inativa' }}
                                                </span>
                                            </p>

                                            <hr>

                                            {{-- Ações rápidas --}}
                                            <div class="d-grid gap-2">
                                                <a href="#" class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-cash-coin me-1"></i> {{ __('Vendas') }}
                                                </a>
                                                <a href="#" class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-cart-check me-1"></i> {{ ('Compras') }}
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </div> <!-- FIM DE COL 4 -->
                                {{-- MÓDULOS DO SISTEMA --}}
                <div class="col-md-8">

                    <div class="row g-3">
                           <!-- Earnings Card 4 -->
                                <div class="col-xl-4 col-md-4 mb-4">
                                        <div class="card card border-0 border-bottom border-primary shadow  h-100 py-0">
                                            <a href="" class="nav-link ">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-start">{{ __('Transações') }}</div>
                                                            <div class="row gutters align-items-center">
                                                                <div class="col-auto">
                                                                    <div class="fs-6 mb-0 me-3 fw-bold text-secodary"> {{ __('00') }} </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                        <i class="fa fa-exchange-alt fa-2x text-muted"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                <!-- FIM DE CARD 4-->


                            <!-- Earnings Card 2 -->
                            <div class="col-xl-4 col-md-4 mb-4">
                                    <div class="card card border-0 border-bottom border-primary shadow  h-100 py-0">
                                        <a href="{{ route('produto.index')}}" class="nav-link ">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">

                                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-start">{{ __('Produtos') }}</div>
                                                        <div class="row gutters align-items-center">
                                                            <div class="col-auto">
                                                                <div class="fs-6 mb-0 me-3 fw-bold text-secodary text-start">
                                                                    {{-- <span class="badge text-dark">
                                                                        {{ __('250') }}
                                                                    </span> --}}
                                                                    {{-- <span class="badge text-dark"> --}}
                                                                         <span class="text-info">{{  $lojas[0]->produtos->count()  }} </span> >
                                                                         {{ number_format($lojas->first()?->produtos->sum('preco_produto')) ?? 0 }}
                                                                    {{-- </span> --}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto">
                                                    <i class="fa fa-box fa-2x text-muted"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <!-- FIM DE CARD 2-->
                                <!-- Earnings Card 3 -->
                                <div class="col-xl-4 col-md-4 mb-4">
                                        <div class="card card border-0 border-bottom border-primary shadow  h-100 py-0">
                                            <a href=" {{ route('despesa.index') }}" class="nav-link ">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-start">{{ __('Despesas')}} </div>
                                                            <div class="row gutters align-items-center">
                                                                <div class="col-auto">
                                                                    <div class="fs-6 mb-0 me-3 fw-bold text-secodary">
                                                                        <span class="text-info">{{  $lojas[0]->despesas->count()  }} </span> >
                                                                         {{ number_format($lojas->first()?->despesas->sum('valor_despesa')) ?? 0 }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                        <i class="fa fa-file-invoice-dollar fa-2x text-muted"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                <!-- FIM DE CARD 3-->
                                   <!-- Earnings Card Estoque -->
                            <div class="col-xl-4 col-md-4 mb-4">
                                    <div class="card card border-0 border-bottom border-primary shadow  h-100 py-0">
                                        <a href="" class="nav-link ">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">

                                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-start">{{ __('Estoque') }}</div>
                                                        <div class="row gutters align-items-center">
                                                            <div class="col-auto">
                                                                <div class="fs-6 mb-0 me-3 fw-bold text-secodary"> {{ __('300') }} </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto">
                                                    <i class="fa fa-boxes fa-2x text-muted"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <!-- FIM DE CARD Estoque-->

                                <!-- Earnings Card FORNECEDORES -->
                                <div class="col-xl-4 col-md-4 mb-4">
                                        <div class="card card border-0 border-bottom border-primary shadow  h-100 py-0">
                                            <a href="" class="nav-link ">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-start">{{ __('Fornecedores') }}</div>
                                                            <div class="row gutters align-items-center">
                                                                <div class="col-auto">
                                                                    <div class="fs-6 mb-0 me-3 fw-bold text-secodary"> {{ __('15') }} </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                        <i class="fa fa-handshake- fa-2x text-muted"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                {{-- FIM DE CARD FORNECEDORES --}}
                                <!-- INICIO DE CARD clientes-->
                                <div class="col-xl-4 col-md-4 mb-4">
                                        <div class="card card border-0 border-bottom border-primary shadow  h-100 py-0">
                                            <a href="" class="nav-link ">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-start">{{ __('Clientes') }}</div>
                                                            <div class="row gutters align-items-center">
                                                                <div class="col-auto">
                                                                    <div class="fs-6 mb-0 me-3 fw-bold text-secodary"> {{ __('100') }} </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                        <i class="fa fa-users fa-2x text-muted"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                <!-- FIM DE CARD clientes-->









                    </div>

                </div>
                {{-- Fim de col-md-8 --}}

                </div>
                    </div> <!-- Fim do corpo do card para gerente -->
                </div> <!-- Fim do card para gerente -->
            </div> <!-- Fim da coluna para gerente -->
        </div> <!-- Fim do bloco para gerente -->
    @endhasrole <!-- Fim do bloco para gerente -->

     @hasrole('seller') <!-- Bloco para vendedor -->
        <div class="row justify-content-center"> <!-- Início do bloco para vendedor -->
            <div class="col-md-10"> <!-- Coluna para vendedor -->
                <div class="card"> <!-- Card para vendedor -->
                    <div class="card-header">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        {{ __('Dashboard') }}
                         <span class="text-muted badge rounded ml-2  d-flex float-end">
                              {{  strtoupper(auth()->user()->roles->pluck('name')->first() ? '' : '') }}
                             {{'' . strtoupper(auth()->user()->colaborador->sigla) . ' - ' . auth()->user()->last_seen->format('d/m/Y H:i:s') }}
                        </span>
                    </div>

                    <div class="card-body  text-center"> <!-- Corpo do card para vendedor -->
                        {{-- MENU PARA VENDENDOR --}}
                            @include('piquenas.menu')

                        {{-- @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif --}}
                        <div class="row g-3 mt-1  ">
                            {{-- Cabeçalho com total e tipo --}}
                            {{-- <div class="col-12">
                                <div class="alert alert-primary d-flex justify-content-between align-items-center">
                                    <span> --}}
                                        {{-- <i class="fas fa-store-alt text-info"> </i> --}}
                                        {{-- <strong>{{ $tot }}</strong> - {{ $tipo_loja }}
                                    </span>
                                    <span class="small text-muted">
                                    {{ __('Data : ') }} {{ now()->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div> --}}
                            {{-- CARD PRINCIPAL DA LOJA --}}
                                <div class="col-md-4">
                                    <div class="card shadow-sm border-0 h-100 text-start">
                                        <div class="card-body">

                                            {{-- <hr> --}}
                                            <h5 class="card-title fw-bold mb-3">
                                                <i class="fas fa-store-alt"> - </i>
                                                {{ $lojas[0]->tipo->tipo }}
                                            </h5>
                                            <p class="mb-1"><strong>{{ __('Código:') }}</strong> {{ $lojas[0]->cod_loja }}</p>
                                            <p class="mb-1"><strong>{{ __('Descrição:') }}</strong> {{ $lojas[0]->descricao_loja }}</p>
                                            <p class="mb-1"><strong>{{ __('Localização:') }}</strong> {{ $lojas[0]->bairro_loja }}</p>
                                            <p class="mb-1"><strong>{{ __('Telefone:') }}</strong> {{ $lojas[0]->tel_loja }}</p>
                                            <p class="mt-3">
                                                <span class="badge {{ $lojas[0]->is_active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $lojas[0]->is_active ? 'Ativa' : 'Inativa' }}
                                                </span>
                                            </p>

                                            <hr>

                                            {{-- Ações rápidas --}}
                                            <div class="d-grid gap-2">
                                                <a href="#" class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-cash-coin me-1"></i> {{ __('Vendas') }}
                                                </a>
                                                <a href="#" class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-cart-check me-1"></i> {{ ('Compras') }}
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </div> <!-- FIM DE COL 4 -->
                                {{-- MÓDULOS DO SISTEMA --}}
                <div class="col-md-8">
                    {{-- <h1 class="h1 font-weight-bold "> Loja Digital </h1> --}}
                    <div class="row">
                         <div class="col-md-9">
                            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h7 class="fw-bold mb-0 text-primary"><i class="bi bi-search me-2"></i>Minhas Vendas</h7>
                </div>
                <div class="card-body">
                    {{-- <div class="mb-1">
                        <label class="form-label text-muted small">Pesquisar por Nome ou Código de Barras</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-upc-scan"></i></span>
                            <input type="text" class="form-control bg-light border-start-0" placeholder="Ex: Sapato Social ou 789123...">
                        </div>
                    </div> --}}
                    <div class="row g-2 overflow-auto" style="max-height: 500px;">
                        {{-- Exemplo de Item de Produto --}}
                        <div class="table-responsive">
                    <table id="t_produto1" class="table table-bordered table-sm   table-hover border  table-striped">
                        <thead>
                            <tr>
                                <th  scope="col">{{ __('Código') }}</th>
                                <th  scope="col">{{ __('Descrição') }}</th>
                                {{-- <th  scope="col">{{ __('Preço') }}</th> --}}
                                <th   scope="col" class="text-center">{{ __('Ações') }}</th>
                            </tr>
                        </thead>
                     <tbody>
                            @forelse($produtos as $produto)
                                <tr>
                                    <td> {{ $produto->cod_produto }}</td>
                                    <td> {{ $produto->descricao_produto }}</td>
                                     {{-- <td> {{ $loja->preco_produto }}</td> --}}


                                    <td class="d-flex justify-content-center align-items-center">
                                        <!-- @can('loja.ver') Permissao So para quem pode criar loja -->
                                            <a href="#"
                                            class="btn btn-sm me-2 text-primary btn-show-loja"
                                            data-id="{{ $loja->id }}"
                                            data-codigo="{{ $loja->cod_loja }}"
                                            data-denominacao="{{ $loja->descricao_loja }}"
                                            data-morada="{{ $loja->bairro_loja }}"
                                            data-telefone="{{ $loja->tel_loja }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ShowLojaModal">
                                            <i class="fas fa-eye"></i>
                                            </a>
                                        <!-- @endcan -->
                                        <!-- @can('loja.editar') Permissao So para quem pode editar dados loja -->
                                            <a href="#"
                                                class="btn btn-sm me-2 text-primary btn-edit-loja"
                                                data-edit-id="{{ $loja->id }}"
                                                data-edit-descricao="{{ $loja->descricao_loja }}"
                                                data-edit-morada="{{ $loja->bairro_loja }}"
                                                data-edit-contacto="{{ $loja->tel_loja }}"
                                                data-edit-tipo="{{ $loja->tipo_id }}"
                                                data-edit-sector="{{ $loja->sector_id }}"
                                                data-edit-regiao="{{ $loja->regiao_id }}"
                                                data-edit-colaborador="{{ $loja->colaborador_id }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#EditarLojaModal">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <!-- @endcan -->
                                        <!-- @can('loja.apagar') Permissao So para quem pode apagar loja -->
                                            <a href="#"
                                                data-loja-id="{{ $loja->id }}"
                                                data-loja-codigo="{{ $loja->cod_loja }}"
                                                data-loja-descricao="{{ $loja->descricao_loja }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ExlcuirLojaModal"
                                                class="btn btn-sm me-2 text-primary btn-sm btn-delete-loja">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        <!-- @endcan -->
                                    </td>
                                </tr>
                                 @empty
                             @endforelse
                        </tbody>
                    </table>
                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-4">
                        {{ $produtos->links() }}
                    </div>
                </div>
                {{-- fim de div responsive table --}}
                    </div>
                </div> <!-- Fim de Card body de venda-->
            </div><!-- Fim de Card de venda-->

                         </div>
                         <div class="col-md-3 m-0">
                                <div class="alert alert-info" role="alert">
                                 {{ __('Modulo em para mostrar artigos selecionados...') }}
                             </div>
                         </div>

                    </div>

                </div> <!-- FIM de CARD 8-->

                    </div> <!-- Fim do corpo do card para vendedor -->
                </div> <!-- Fim do card para vendedor -->
            </div> <!-- Fim da coluna para vendedor -->
        </div> <!-- Fim do bloco para vendedor -->
    @endhasrole <!-- Fim do bloco para vendedor -->
</div>

   <script>
        $(document).ready(function() {
            // $('#datatable').DataTable();
            var table = $('#t_produto').DataTable();

        });
</script>

@endsection
