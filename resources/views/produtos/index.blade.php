@extends('layouts.app')

@section('content')
<div class="container ">
    <div class="modal fade" id="AdicionarColaboradorModal" tabindex="-1" role="dialog" aria-labelledby="AdicionarColaboradorModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <!--Titre de modal-->
                    <h6 class="h6 modal-title fs-5 font-weight-bold text-primary" id="AdicionarColaboradorModalLongTitle">


                        <i class="fas fa-plus"></i>
                        <i class="fas fa-box me-2"></i>
                        Adicionar Produto

                </h6>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" >

                    </button>
                </div>
               <!-- Corp de Modal-->
               <div class="modal-body">
                <form method="POST" action=" {{ route('produto.store') }}">
                        @csrf

                            <div class="row mb-3">
                                <label for="nome_produto" class="col-md-4 col-form-label text-md-end">{{ __('Nome: ') }}</label>
                                <div class="col-md-6">
                                    <input id="nome_produto" type="text" class="form-control @error('nome_produto') is-invalid @enderror" name="nome_produto" value="{{ old('nome_produto') }}" required autocomplete="descricao_loja" autofocus>
                                    @error('nome_produto')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                              <div class="row mb-3">
                                <label for="descricao_produto" class="col-md-4 col-form-label text-md-end">{{ __('Descrição: ') }}</label>
                                <div class="col-md-6">
                                    <input id="descricao_produto" type="text" class="form-control @error('descricao_produto') is-invalid @enderror" name="descricao_produto" value="{{ old('nome_produto') }}" required autocomplete="descricao_loja" autofocus>
                                    @error('descricao_produto')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="preco_produto" class="col-md-4 col-form-label text-md-end">{{ __('Preço : ') }}</label>
                                <div class="col-md-6">
                                    <input id="preco_produto"
                                    type="number" class="form-control
                                    @error('preco_produto') is-invalid @enderror" name="preco_produto" value="{{ old('preco_produto') }}" required autocomplete="preco_produto" autofocus>
                                    @error('preco_produto')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- CHAMPS POUR PERFIL DE L'UTILISATEUR -->

                            <div class="modal-footer">
                                  <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill">
                                        {{ __('Register') }}
                                    </button>
                            </div>
                         </form>
               </div>
            </div>
        </div>
    </div>


    {{-- EDITAR USUARIO MODAL --}}
                <div class="modal fade" id="EditarProdutoModal" tabindex="-1" aria-labelledby="tituloEditarProduto" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h6 class="modal-title fs-5 h6 font-weight-bold text-primary" id="tituloEditarProduto">
                                    {{-- <i class="fas fa-store-alt"></i> --}}
                                    <i class="fas fa-edit me-2"></i>
                                    {{-- Titulo de modal para atualizar loja --}}
                                  {{ __('Atualizar dados de Produto') }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <!-- Corp de Modal-->
                            <form method="POST"  action="" id="formEditarProduto">
                                <input type="hidden" id="route-update-produto" value="{{ route('produto.update', ':id') }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="row mb-3">
                                        <label for="edit_nome_produto" class="col-md-4 col-form-label text-md-end">{{ __('Nome: ') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit_nome_produto" type="text" class="form-control
                                            @error('edit_nome_produto') is-invalid @enderror" name="edit_nome_produto"
                                            value="{{ old('edit_nome_produto') }}" required autocomplete="edit_nome_produto" autofocus>
                                            @error('edit_nome_produto')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="edit_descricao_produto" class="col-md-4 col-form-label text-md-end">{{ __('Descrição: ') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit_descricao_produto" type="text" class="form-control
                                            @error('edit_descricao_produto') is-invalid @enderror"
                                                name="edit_descricao_produto"
                                                value="{{ old('edit_descricao_produto') }}"
                                                 autocomplete="edit_descricao_produto" autofocus>
                                            @error('edit_descricao_produto')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="edit_preco_produto" class="col-md-4 col-form-label text-md-end">{{ __('Preço : ') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit_preco_produto"
                                            type="number" class="form-control
                                            @error('edit_preco_produto') is-invalid @enderror" name="edit_preco_produto" value="{{ old('edit_preco_produto') }}"  autocomplete="edit_preco_produto" autofocus>
                                            @error('edit_preco_produto')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>


                                <div class="modal-footer">
                                    <button type="submit" form="formEditarProduto" class="btn btn-md btn-outline-primary    rounded-pill">
                                        {{ __('Atualizar') }}
                                    </button>
                                </div>
                        </div>
                    </form> <!-- Fim do form de edição de usuário -->
                 </div>
            </div>
        </div>
    {{-- FIM DO MODAL EDITAR USUARIO --}}
    {{-- EXCLUIR USUARIO MODAL --}}
        <div class="modal fade" id="ExlcuirLojaModal" tabindex="-1" aria-labelledby="tituloExcluirCColaborador" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 text-primary" id="tituloExcluirLoja">
                            <i class="fas fa-trash text-primary"></i>
                            {{-- <i class="fas fa-times text-danger"></i>   --}}
                            {{ __('Excluir Loja') }}
                        </h1>
                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center m-0">
                            {{ __('Tem certeza que deseja excluir esta loja ?') }}
                        </p>
                           <div class=" text-center">
                                <p class="mb-1">
                                    <strong class="text-primary">{{ __('Código :') }}</strong>
                                    <span id="delete-loja-codigo" class="text-dark fw-bold"></span>


                                <p class="mb-0 mt-0">
                                    <strong class="text-primary">{{ __('Descrição : ') }}</strong>
                                    <span id="delete-loja-descricao" class="text-dark fw-bold"></span>
                                </p>
                                 {{-- <p class="mb-0">
                                    <strong class="text-primary">Perfil:</strong>
                                    <span id="delete-user-perfil" class="text-danger fw-bold" @disabled(true)></span>
                                </p> --}}
                            </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <form action="" id="formExcluirLoja" method="POST" class="d-inline-block" onsubmit="">
                            <input type="hidden" id="route-delete-loja" value="{{ route('loja.destroy', ':id') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" id="btnConfirmDelete" class="btn btn-md btn-outline-primary rounded-pill font-weight-bold px-3">
                                {{-- <i class="fas fa-trash-alt me-2"></i> --}}
                                {{ __('Excluir') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    {{-- FIM EXCLUIR USUARIO MODAL --}}
  <div class="row justify-content-center ">
        <div class="col-md-12 col-xl-10">
            {{-- SE HOUVER ERRO RECARREGAR MODAL DE REGISTO --}}
            {{-- success message --}}
            @include('piquenas.success-message')
            @include('piquenas.error-message')

            <div class="card bg-white border-1 shadow-sm">
                <div class="card-header">
                    <i class="fas fa-box"></i>
                    {{ __('Produtos') }}
                         <span class="text-muted badge rounded ml-2  d-flex float-end">
                              {{  (auth()->user()->roles->pluck('name')->first() ? 'Empresa' : '') }}
                            {{ auth()->user()->colaborador?->sigla ? '-' . (auth()->user()->colaborador->sigla) : '-'. now()->format('d F Y') }}
                        </span>
                </div>
                <div class="card-body">
                              {{-- Inicio de nav bar --}}
                    {{-- <ul class="nav  nav-tabs ">
                        <li class="nav-item">
                            <a class="nav-link
                                @if(\Route::current()->getName() == 'home') active fw-bold text-primary @endif
                                " aria-current="page" href="{{ route('home') }}">

                                <i class="fa fa-home me-1"></i>
                                {{ __('Inicio') }}
                          </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link
                            @if(\Route::current()->getName() == 'produto.index') active fw-bold text-primary @endif
                            " href="{{ route('produto.index') }}">
                            <i class="fa fa-box me-1"></i>
                            {{ ('Produtos') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link
                            @if(\Route::current()->getName() == 'despesa.index') active fw-bold text-primary @endif
                            "
                            href="{{ route('despesa.index') }}">
                                <i class="fa fa-dollar "></i>
                                {{('Despesas') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">{{('Vendas') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link disabled " aria-disabled="true">
                                <span class="small text-muted ">
                                 {{ __('Hoje : ') }} {{ now()->format('d/m/Y') }}
                                 </span>
                            </a>
                        </li>
                    </ul> --}}
                      @include('piquenas.menu')
                    {{-- <div class="d-flex justify-content-end mb-3"> --}}
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-end ">
                                <!-- Botton de la modal d'ajout de Region-->
                                <button type="button" class="btn btn-sm btn-outline-primary mr-4 float-end rounded-pill mt-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#AdicionarColaboradorModal">
                                    <i class="fas fa-plus"></i>
                                    <i class="fas fa-box"></i>
                                    {{ __('Produto') }}
                                </button>
                                {{-- <a class="btn btn-sm btn-outline-secondary" href=""><i class="fas fa-print"></i> PDF </a> --}}
                            </div>
                        </div>
                        <div class="col-sm-12">
                               <h6 class="h6 font-weight-bold">Total <span class="text-primary font-weight-bold"> {{$tot}} </span> {{ __('Produtos') }}  </h6>
                        </div>
                    </div>
                {{-- </div> --}}
                <div class="table-responsive">
                    <table id="t_produto" class="table table-bordered table-sm   table-hover border  table-striped">
                        <thead>
                            <tr>
                                <th  scope="col">{{ __('Código') }}</th>
                                <th  scope="col">{{ __('Nome') }}</th>
                                <th  scope="col">{{ __('Descrição') }}</th>
                                <th  scope="col">{{ __('Preço') }}</th>

                                <th   scope="col" class="text-center">{{ __('Ações') }}</th>
                            </tr>
                        </thead>
                     <tbody>
                            @forelse($produtos as $produto)
                                <tr>
                                    <td> {{ $produto->cod_produto }}</td>
                                      <td class="text-capitalize"> {{ $produto->nome_produto }}</td>
                                    <td class="text-capitalize"> {{ $produto->descricao_produto }}</td>
                                     <td> {{number_format($produto->preco_produto) }}</td>

                                    <td class="d-flex justify-content-center align-items-center">
                                        {{-- <!-- @can('loja.ver') Permissao So para quem pode criar loja --> --}}
                                            <a href="#"
                                                class="btn btn-sm me-2 text-primary btn-show-loja"
                                                data-id="{{ $produto->id }}"
                                                data-cod_produto="{{ $produto->cod_produto }}"
                                                data-nome_produto="{{ $produto->nome_produto }}"
                                                data-descricao_produto="{{ $produto->descricao_produto }}"
                                                data-preco_produto="{{ $produto->preco_produto }}"
                                                data-bs-toggle="modal"
                                                title="Detalhes"
                                                data-bs-target="#ShowLojaModal">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        {{-- <!-- @endcan --> --}}
                                        {{-- <!-- @can('loja.editar') Permissao So para quem pode editar dados loja --> --}}
                                            <a href="#"
                                                class="btn btn-sm me-2 text-primary btn-edit-produto"
                                                edit-id="{{ $produto->id }}"
                                                edit-nome_produto="{{ $produto->nome_produto }}"
                                                edit-descricao_produto="{{ $produto->descricao_produto }}"
                                                edit-preco_produto="{{ $produto->preco_produto }}"
                                                data-bs-toggle="modal"
                                                title="Editar"
                                                data-bs-target="#EditarProdutoModal">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        {{-- <!-- @endcan --> --}}
                                        {{-- <!-- @can('loja.apagar') Permissao So para quem pode apagar loja --> --}}
                                            <a href="#"
                                                data-produto-id="{{ $produto->id }}"
                                                data-produto-codigo="{{ $produto->cod_produto }}"
                                                data-produto-descricao="{{ $produto->nome_produto }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ExlcuirProdutoModal"
                                                title="Excluir"
                                                class="btn btn-sm me-2 text-primary btn-sm btn-delete-produto">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        {{-- <!-- @endcan --> --}}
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
            </div>
        </div>
    </div>
    </div>

    {{-- Modais --}}

      {{-- JAVASCRIPT --}}
    <script>
        $(document).ready(function() {
            // $('#datatable').DataTable();
            var table = $('#t_produto').DataTable();

        });

         $('#data-regiao').on('change', function(){
                let regiaoID = $(this).val();
                $('#data-sector').html(' <option value=""> A carregar... </option>');
                if(regiaoID){
                    $.ajax({
                        url: "{{ url('/get-sectores') }}/"+ regiaoID,
                        type: 'GET',
                        success: function(data){
                            $('#data-sector').empty();
                            $('#data-sector').append('<option value = "" > Selecione um sector </option>')
                            $.each(data, function (key, sector){
                                // $('#data-sector').append('<option> value"' + sector.id +'">' + sector.sector + '</option>');
                                $('#data-sector').append('<option value="' + sector.id + '">' + sector.cod_sector + '-'+ sector.sector + '</option>');

                            });

                        }
                    });
                }else{
                    $('#data-sector').html('<option> value = ""> Selecione uma região primeiro </option>');
                }
            });

        // --- BOTÕES DE EDITAR ---
        document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit-produto');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const produtoId = this.getAttribute('edit-id');
                    const produtoNome = this.getAttribute('edit-nome_produto');
                    const produtoDescricao = this.getAttribute('edit-descricao_produto');
                    const produtoPreco = this.getAttribute('edit-preco_produto');



                    // Preencher os campos do modal com os dados do usuário
                    document.getElementById('edit_nome_produto').value = produtoNome;
                    document.getElementById('edit_preco_produto').value = produtoPreco;
                    document.getElementById('edit_descricao_produto').value = produtoDescricao;

                    // Construir rota correta
                    let route = document.getElementById('route-update-produto').value;
                    route = route.replace(':id', produtoId);
                    // Atualizar action do formulário
                    document.getElementById('formEditarProduto').action = route;

                }); //Fim de botao click
            }); // Fim botao editButtons

      const deleteButtons = document.querySelectorAll('.btn-delete-loja');
             deleteButtons.forEach(button => {

                button.addEventListener('click', function() {
                    // Id usuario
                    const lojaId = this.getAttribute('data-loja-id');
                    const lojaCodigo = this.getAttribute('data-loja-codigo');
                    const lojaDescricao = this.getAttribute('data-loja-descricao');
                    //  const userPerfil = this.getAttribute('data-perfil');
                    //Mostrar nome no modal

                    document.getElementById('delete-loja-codigo').textContent = lojaCodigo;
                    document.getElementById('delete-loja-descricao').textContent = lojaDescricao;
                    // Se não tiver perfil, selecionar a primeira opção

                    // document.getElementById('delete-user-perfil').textContent = userPerfil || 'Sem Perfil';
                    let route = document.getElementById('route-delete-loja').value;
                    route = route.replace(':id', lojaId);
                    document.getElementById('formExcluirLoja').action = route;

                });

        }); // FIM DE BUTTON DELETEE



        });


    </script>
@endsection
