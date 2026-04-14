@extends('layouts.app')

@section('content')
<div class="container ">
    <div class="modal fade" id="AdicionarColaboradorModal" tabindex="-1" role="dialog" aria-labelledby="AdicionarColaboradorModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <!--Titre de modal-->
                    <h6 class="h6 modal-title fs-5 font-weight-bold text-primary" id="AdicionarColaboradorModalLongTitle">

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
                <form method="POST" action="">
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
                                    <input id="valor_despesa" type="text" class="form-control @error('valor_despesa') is-invalid @enderror" name="valor_despesa" value="{{ old('morada') }}" required autocomplete="morada" autofocus>

                                    @error('valor_despesa')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="compravativo_despesa" class="col-md-4 col-form-label text-md-end">{{ __('Observação: ') }}</label>
                                <div class="col-md-6">
                                    <input id="compravativo_despesa" type="text" class="form-control @error('compravativo_despesa') is-invalid @enderror" name="compravativo_despesa" value="{{ old('compravativo_despesa') }}" required autocomplete="descricao_loja" autofocus>
                                    @error('compravativo_despesa')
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
                <div class="modal fade" id="EditarLojaModal" tabindex="-1" aria-labelledby="tituloEditarLoja" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h6 class="modal-title fs-5 h6 font-weight-bold text-primary" id="tituloEditarLoja">
                                    {{-- <i class="fas fa-store-alt"></i> --}}
                                    <i class="fas fa-edit me-2"></i>
                                    {{-- Titulo de modal para atualizar loja --}}
                                  {{ __('Atualizar informações da Loja') }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <!-- Corp de Modal-->
                            <form method="POST"  action="" id="formEditarLoja">
                                <input type="hidden" id="route-update-loja" value="{{ route('loja.update', ':id') }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">






                            {{-- SO SUPER ADMINISTRADOR PODE ESCOLHER EMPRESARIO DA LOJA CASO NECESSAIO,  --}}





                                    {{-- Editar colaborador responsável --}}
                                    {{-- editar descrição da loja --}}
                                    <div class="row mb-3">
                                        <label for="edit-descricao-loja" class="col-md-4 col-form-label text-md-end">{{ __('Descrição: ') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit-descricao-loja" type="text" class="form-control @error('descricao_loja') is-invalid @enderror" name="descricao_loja" value="{{ old('descricao_loja') }}" required autocomplete="descricao_loja" autofocus>
                                            @error('descricao_loja')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                     <div class="row mb-3">
                                        <label for="edit-loja-morada" class="col-md-4 col-form-label text-md-end">{{ __('Morada:') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit-loja-morada" type="text" class="form-control @error('morada') is-invalid @enderror" name="morada" value="{{ old('morada') }}" required autocomplete="morada" autofocus>

                                            @error('morada')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                     <div class="row mb-3">
                                        <label for="edit-tel-loja" class="col-md-4 col-form-label text-md-end">{{ __('Contacto : ') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit-tel-loja" type="text" class="form-control @error('tel_loja') is-invalid @enderror" name="tel_loja" value="{{ old('tel_loja') }}" required autocomplete="tel_loja" autofocus>
                                            @error('tel_loja')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                             <div class="modal-footer">
                                <button type="submit" form="formEditarLoja" class="btn btn-md btn-outline-primary    rounded-pill">
                                    {{ __('Atualizar') }}
                                </button>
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
                                    data-bs-target="#AdicionarColaboradorModal">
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
                                <th  scope="col">{{ __('Código') }}</th>
                                <th  scope="col">{{ __('Motivo') }}</th>
                                <th  scope="col">{{ __('Valor') }}</th>
                                 <th  scope="col">{{ __('Observações') }}</th>

                                <th   scope="col" class="text-center">{{ __('Ações') }}</th>
                            </tr>
                        </thead>
                     <tbody>
                            @forelse($despesas as $despesa)
                                <tr>
                                    <td> {{ $despesa->codigo_despesa }}</td>
                                    <td> {{ $despesa->motivo_despesa }}</td>
                                    <td> {{ $despesa->valor_despesa }}
                                     <td> {{ $despesa->comprovativo_despesa }}</td>


                                    <td class="d-flex justify-content-center align-items-center">
                                        <!-- @can('loja.ver') Permissao So para quem pode criar loja -->
                                            <a href="#"
                                            class="btn btn-sm me-2 text-primary btn-show-loja"
                                            data-id="{{ $despesa->id }}"
                                            data-codigo="{{ $despesa->codigo_despesa }}"
                                            data-denominacao="{{ $despesa->motivo_despesa  }}"
                                            data-telefone="{{ $despesa->valor_despesa  }}"
                                            data-morada="{{ $despesa->comprovativo_despesa }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ShowLojaModal">
                                            <i class="fas fa-eye"></i>
                                            </a>
                                        <!-- @endcan -->
                                        <!-- @can('loja.editar') Permissao So para quem pode editar dados loja -->
                                            <a href="#"
                                                class="btn btn-sm me-2 text-primary btn-edit-loja"
                                                data-id="{{ $despesa->id }}"
                                                data-codigo="{{ $despesa->codigo_despesa }}"
                                                data-denominacao="{{ $despesa->motivo_despesa  }}"
                                                data-telefone="{{ $despesa->valor_despesa  }}"
                                                data-morada="{{ $despesa->comprovativo_despesa }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#EditarLojaModal">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <!-- @endcan -->
                                        <!-- @can('loja.apagar') Permissao So para quem pode apagar loja -->
                                            <a href="#"
                                                 data-id="{{ $despesa->id }}"
                                                data-codigo="{{ $despesa->codigo_despesa }}"
                                                data-denominacao="{{ $despesa->motivo_despesa  }}"
                                                data-telefone="{{ $despesa->valor_despesa  }}"
                                                data-morada="{{ $despesa->comprovativo_despesa }}"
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
            var table = $('#t_despesa').DataTable();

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
        const editButtons = document.querySelectorAll('.btn-edit-loja');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const lojaId = this.getAttribute('data-edit-id');
                    const lojaDescricao = this.getAttribute('data-edit-descricao');
                    const lojaMorada = this.getAttribute('data-edit-morada');
                    const lojaContacto = this.getAttribute('data-edit-contacto');
                    const lojaTipo = this.getAttribute('data-edit-tipo');
                    const lojaColaborador = this.getAttribute('data-edit-colaborador');
                    const lojaRegiaoId = this.getAttribute('data-edit-regiao');
                    const lojaSectorId = this.getAttribute('data-edit-sector');


                    // Preencher os campos do modal com os dados do usuário
                    document.getElementById('edit-descricao-loja').value = lojaDescricao;
                    document.getElementById('edit-loja-morada').value = lojaMorada;
                    document.getElementById('edit-tel-loja').value = lojaContacto;
                    document.getElementById('edit-tipo-id').value = lojaTipo;
                    document.getElementById('data-colaborador').value = lojaColaborador;
                    document.getElementById('data-regiao').value = lojaRegiaoId;
                    document.getElementById('data-sector').value = lojaSectorId;
                         // Se não tiver perfil, selecionar a primeira opção
                    if (!lojaTipo) {
                        document.getElementById('edit-tipo-id').selectedIndex = 0;
                    }

                    // Construir rota correta
                    let route = document.getElementById('route-update-loja').value;
                    route = route.replace(':id', lojaId);
                    // Atualizar action do formulário
                    document.getElementById('formEditarLoja').action = route;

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
