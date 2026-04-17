@extends('layouts.app')

@section('content')
<div class="container ">
    <div class="modal fade" id="AdicionarDespesaModal" tabindex="-1" role="dialog" aria-labelledby="AdicionarDespesaModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <!--Titre de modal-->
                    <h6 class="h6 modal-title fs-5 font-weight-bold text-primary" id="AdicionarDespesaModalLongTitle">

                     {{-- @can('despesa.criar') <!--Permissao So para quem pode criar loja--> --}}
                        <i class="fas fa-plus"></i>
                        <i class="fas fa-dollar me-2"></i>
                        Adicionar Despesa
                    {{-- @endcan --}}
                </h6>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" >

                    </button>
                </div>
               <!-- Corp de Modal-->
               <div class="modal-body">
                <form method="POST" action="{{ route('despesa.store') }}">
                        @csrf


                         <!-- CHAMPS POUR PERFIL DE L'UTILISATEUR -->
                            {{-- Tipo de Lojas --}}
                            {{-- SO SUPER ADMINISTRADOR PODE ESCOLHER EMPRESARIO DA LOJA CASO NECESSAIO,  --}}
                            @role('super_admin')
                                <div class="row mb-3">
                                    <label for="gerente_id" class="col-md-4 col-form-label text-md-end">{{ __('Gerente : ') }}</label>
                                    <div class="col-md-6">
                                        <select name="gerente_id" id="data-gerente" class="form-control data-colaborador @error('colaborador_id') is-invalid @enderror" required>
                                            <option value="">Selecione um gerente</option>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endrole
                            <div class="row mb-3">
                                <label for="motivo_despesa" class="col-md-4 col-form-label text-md-end">{{ __('Motivo:') }}</label>
                                <div class="col-md-6">
                                    <input id="motivo_despesa" type="text" class="form-control @error('motivo_despesa') is-invalid @enderror" name="motivo_despesa" value="{{ old('motivo_despesa') }}" required autocomplete="morada" autofocus>
                                    @error('motivo_despesa')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="valor_despesa" class="col-md-4 col-form-label text-md-end">{{ __('Valor:') }}</label>
                                <div class="col-md-6">
                                    <input id="valor_despesa" type="text" class="form-control @error('valor_despesa') is-invalid @enderror" name="valor_despesa" value="{{ old('valor_despesa') }}" required autocomplete="morada" autofocus>

                                    @error('valor_despesa')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="comprovativo_despesa" class="col-md-4 col-form-label text-md-end">{{ __('Observação: ') }}</label>
                                <div class="col-md-6">
                                    <input id="comprovativo_despesa" type="text" class="form-control @error('comprovativo_despesa') is-invalid @enderror" name="comprovativo_despesa" value="{{ old('comprovativo_despesa') }}" required autocomplete="comprovativo_despesa" autofocus>
                                    @error('comprovativo_despesa')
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
                <div class="modal fade" id="EditarDespesaModal" tabindex="-1" aria-labelledby="tituloEditarDespesa" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h6 class="modal-title fs-5 h6 font-weight-bold text-primary" id="tituloEditarDespesa">
                                    {{-- <i class="fas fa-store-alt"></i> --}}
                                    <i class="fas fa-edit me-2"></i>
                                    {{-- Titulo de modal para atualizar loja --}}
                                  {{ __('Atualizar informações da Despesa') }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <!-- Corp de Modal-->
                            <form method="POST"  action="" id="formEditarDespesa">
                                <input type="hidden" id="route-update-despesa" value="{{ route('despesa.update', ':id') }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    {{-- Editar colaborador responsável --}}
                                    {{-- editar descrição da loja --}}
                                <div class="row mb-3">
                                <label for="edit_motivo_despesa" class="col-md-4 col-form-label text-md-end">{{ __('Motivo:') }}</label>
                                <div class="col-md-6">
                                    <input id="edit_motivo_despesa" type="text" class="form-control @error('edit_motivo_despesa') is-invalid @enderror"
                                    name="edit_motivo_despesa" value="{{ old('edit_motivo_despesa') }}" required autocomplete="edit_motivo_despesa" autofocus>
                                    @error('edit_motivo_despesa')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="edit_valor_despesa" class="col-md-4 col-form-label text-md-end">{{ __('Valor:') }}</label>
                                <div class="col-md-6">
                                    <input id="edit_valor_despesa" type="text" class="form-control
                                    @error('valor_despesa') is-invalid @enderror"
                                    name="edit_valor_despesa" value="{{ old('edit_valor_despesa') }}"
                                    required autocomplete="edit_valor_despesa" autofocus>

                                    @error('edit_valor_despesa')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="edit_comprovativo_despesa" class="col-md-4 col-form-label text-md-end">{{ __('Observação: ') }}</label>
                                <div class="col-md-6">
                                    <input id="edit_comprovativo_despesa" type="text" class="form-control
                                    @error('edit_comprovativo_despesa') is-invalid @enderror"
                                    name="edit_comprovativo_despesa" value="{{ old('edit_comprovativo_despesa') }}"
                                    required autocomplete="edit_comprovativo_despesa" autofocus>
                                    @error('edit_comprovativo_despesa')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>


                                </div>
                             <div class="modal-footer">
                                <button type="submit" form="formEditarDespesa" class="btn btn-md btn-outline-primary    rounded-pill">
                                    {{ __('Atualizar') }}
                                </button>
                            </div>
                    </form> <!-- Fim do form de edição de usuário -->
                 </div>
            </div>
        </div>
    {{-- FIM DO MODAL EDITAR USUARIO --}}
    {{-- EXCLUIR USUARIO MODAL --}}
        <div class="modal fade" id="ExlcuirDespesaModal" tabindex="-1" aria-labelledby="tituloExcluirDespesa" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 text-primary" id="tituloExcluirDespesa">
                            <i class="fas fa-trash text-primary"></i>
                            {{-- <i class="fas fa-times text-danger"></i>   --}}
                            {{ __('Excluir Despesa') }}
                        </h1>
                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center m-0">
                            {{ __('Tem certeza que deseja excluir dados da Despesa ?') }}
                        </p>
                           <div class=" text-center">
                                <p class="mb-1">
                                    <strong class="text-primary">{{ __('Código :') }}</strong>
                                    <span id="delete-despesa-codigo" class="text-dark fw-bold"></span>


                                <p class="mb-0 mt-0">
                                    <strong class="text-primary">{{ __('Motivo : ') }}</strong>
                                    <span id="delete-despesa-motivo" class="text-dark fw-bold"></span>
                                </p>
                                 {{-- <p class="mb-0">
                                    <strong class="text-primary">Perfil:</strong>
                                    <span id="delete-user-perfil" class="text-danger fw-bold" @disabled(true)></span>
                                </p> --}}
                            </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <form action="" id="formExcluirLoja" method="POST" class="d-inline-block" onsubmit="">
                            <input type="hidden" id="route-delete-despesa" value="{{ route('despesa.destroy', ':id') }}">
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
                    <i class="fas fa-file-invoice-dollar"></i>
                    {{ __('Despesas') }}
                         <span class="text-muted badge rounded ml-2  d-flex float-end">
                              {{  (auth()->user()->roles->pluck('name')->first() ? 'Empresa' : '') }}
                            {{ auth()->user()->colaborador?->sigla ? '-' . (auth()->user()->colaborador->sigla) : '-'. now()->format('d F Y') }}
                        </span>
                </div>
                <div class="card-body">
                        {{-- Inicio de nav bar --}}
                        @include('piquenas.menu')
                        {{-- {{ MENU DE ABAS }} --}}

                    {{-- <div class="d-flex justify-content-end mb-3"> --}}
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-end ">
                                <!-- Botton de la modal d'ajout de Region-->
                                <button type="button" class="btn btn-sm btn-outline-primary mr-4 float-end rounded-pill mt-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#AdicionarDespesaModal">
                                    <i class="fas fa-plus"></i>
                                    <i class="fas fa-dollar"></i>
                                    {{ __('Despesa') }}
                                </button>
                                {{-- <a class="btn btn-sm btn-outline-secondary" href=""><i class="fas fa-print"></i> PDF </a> --}}
                            </div>
                        </div>
                        <div class="col-sm-12">
                               <h6 class="h6 font-weight-bold">Total <span class="text-primary font-weight-bold"> {{$tot}} </span> {{ __('Despesas') }}  </h6>
                        </div>
                    </div>
                {{-- </div> --}}
                <div class="table-responsive">
                    <table id="t_despesa" class="table table-bordered table-sm   table-hover border  table-striped">
                        <thead>
                            <tr>
                                <th  scope="col">{{ __('#') }}</th>
                                <th  scope="col">{{ __('Código') }}</th>
                                <th  scope="col">{{ __('Motivo') }}</th>
                                <th  scope="col">{{ __('Valor') }}</th>
                                 <th  scope="col">{{ __('Observações') }}</th>
                                    <th  scope="col">{{ __('Registada') }}</th>

                                <th   scope="col" class="text-center">{{ __('Ações') }}</th>
                            </tr>
                        </thead>
                     <tbody>
                            @forelse($despesas as $despesa)
                                <tr>
                                    <td> {{ $despesa->id }}</td>
                                        <td> {{ $despesa->codigo_despesa }}</td>
                                    <td> {{ $despesa->motivo_despesa }}</td>
                                    <td> {{ number_format($despesa->valor_despesa) }}
                                     <td> {{ $despesa->comprovativo_despesa }}</td>
                                     <td> {{ $despesa->created_at->format('d-m-Y') }}</td>


                                    <td class="d-flex justify-content-center align-items-center">

                                            <a href="#"
                                                class="btn btn-sm me-2 text-primary btn-edit-despesa"
                                                data-id="{{ $despesa->id }}"
                                                data-motivo-despesa="{{ $despesa->motivo_despesa  }}"
                                                data-valor-despesa="{{ $despesa->valor_despesa  }}"
                                                data-comprovativo-despesa="{{ $despesa->comprovativo_despesa }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#EditarDespesaModal"
                                                title = "Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        {{-- <!-- @endcan --> --}}
                                        {{-- <!-- @can('despesa.apagar') Permissao So para quem pode apagar loja --> --}}
                                            <a href="#"
                                                 data-id="{{ $despesa->id }}"
                                                data-motivo="{{ $despesa->motivo_despesa  }}"
                                                data-codigo="{{ $despesa->codigo_despesa  }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ExlcuirDespesaModal"
                                                class="btn btn-sm me-2 text-primary btn-sm btn-delete-despesa"
                                                 title = "Excluir">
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
                        {{ $despesas->links() }}
                    </div>
                </div>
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
            var table = $('#t_despesa').DataTable({
                order : [[0, 'desc']]
            });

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
        const editButtons = document.querySelectorAll('.btn-edit-despesa');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const despesaId = this.getAttribute('data-id');
                    const despesaMotivo = this.getAttribute('data-motivo-despesa');
                    const despesaValor = this.getAttribute('data-valor-despesa');
                    const despesaComprovativo = this.getAttribute('data-comprovativo-despesa');
                    // Preencher os campos do modal com os dados do usuário
                    document.getElementById('edit_motivo_despesa').value = despesaMotivo;
                    document.getElementById('edit_valor_despesa').value = despesaValor;
                    document.getElementById('edit_comprovativo_despesa').value = despesaComprovativo;
                    // Construir rota correta
                    let route = document.getElementById('route-update-despesa').value;
                    route = route.replace(':id', despesaId);
                    // Atualizar action do formulário
                    document.getElementById('formEditarDespesa').action = route;

                }); //Fim de botao click
            }); // Fim botao editButtons

      const deleteButtons = document.querySelectorAll('.btn-delete-despesa');
             deleteButtons.forEach(button => {

                button.addEventListener('click', function() {
                    // Id usuario
                    const despesaId = this.getAttribute('data-id');
                    const despesaMotivo = this.getAttribute('data-motivo');
                    const despesaCodigo = this.getAttribute('data-codigo');
                    //  const userPerfil = this.getAttribute('data-perfil');
                    //Mostrar nome no modal

                    document.getElementById('delete-despesa-motivo').textContent = despesaMotivo;
                    document.getElementById('delete-despesa-codigo').textContent = despesaCodigo;
                    // Se não tiver perfil, selecionar a primeira opção

                    // document.getElementById('delete-user-perfil').textContent = userPerfil || 'Sem Perfil';
                    let route = document.getElementById('route-delete-despesa').value;
                    route = route.replace(':id', despesaId);
                    document.getElementById('formExcluirLoja').action = route;

                });

        }); // FIM DE BUTTON DELETEE



        });



    </script>
@endsection
