@extends('layouts.app')

@section('content')
<div class="container ">
    <div class="modal fade" id="AdicionarRegiaoModal" tabindex="-1" role="dialog" aria-labelledby="AdicionarRegiaoModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <!--Titre de modal-->
                    <h6 class="h6 modal-title fs-5 font-weight-bold text-primary" id="AdicionarRegiaoModalLongTitle">
                       {{-- <i class="fas fa-add"></i> --}}
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Adicionar Região
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" >
                             
                    </button>
                </div>
               <!-- Corp de Modal-->
               <div class="modal-body">
                <form method="POST" action="{{ route('regiao.store') }}">
                        @csrf
                            <div class="row mb-3">
                                <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                                <div class="col-md-6">
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>



                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                                <div class="col-md-6">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                               <!-- CHAMPS POUR PERFIL DE L'UTILISATEUR -->
                         <div class="row mb-3">
                            <label for="perfil" class="col-md-4 col-form-label text-md-end">{{ __('Perfil: ') }}</label>
                                {{-- <input id="profil" type="text" class="form-control" name="profil"> --}}
                             <div class="col-md-6">

                             </div>
                          </div>

                            <div class="row mb-3">
                                <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>
                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                                <div class="col-md-6">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>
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

                <div class="modal fade" id="EditarRegiaoModal" tabindex="-1" aria-labelledby="tituloEditarRegiao" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h6 class="modal-title fs-5 h6 font-weight-bold text-primary" id="tituloEditarRegiao">
                                    <i class="fas fa-edit me-2"></i>
                                    Atualizar Região
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <!-- Corp de Modal-->
                            <form method="POST"  action="" id="formEditarRegiao">
                                <input type="hidden" id="route-update-regiao" value="{{ route('regiao.update', ':id') }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                 <div class="row mb-3">
                                    <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                                        <div class="col-md-6">
                                            <input id="edit-name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                            </div>

                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                                <div class="col-md-6">
                                    <input id="edit-email" type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" required autocomplete="email">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                                  <!-- CHAMPS POUR PERFIL DE L'UTILISATEUR -->
                         <div class="row mb-3">
                            <label for="perfil" class="col-md-4 col-form-label text-md-end">{{ __('Perfil: ') }}</label>
                                {{-- <input id="profil" type="text" class="form-control" name="profil"> --}}
                             <div class="col-md-6">

                             </div>
                          </div>

                             {{-- Password (opcional) --}}
                            <div class="row mb-3">
                                <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>
                                <div class="col-md-6">
                                    <input id="edit-password" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password"  autocomplete="new-password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                                <div class="col-md-6">
                                    <input id="edit-password-confirm"
                                        type="password"
                                        class="form-control" name="password_confirmation"
                                         autocomplete="new-password">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" form="formEditarUsuario" class="btn btn-sm btn-outline-primary    rounded-pill">
                                {{ __('Atualizar') }}
                            </button>
                        </div>
                    </form> <!-- Fim do form de edição de usuário -->
                 </div>
            </div>
        </div>
    {{-- FIM DO MODAL EDITAR USUARIO --}}
    {{-- EXCLUIR USUARIO MODAL --}}
        <div class="modal fade" id="ExlcuirRegiaoModal" tabindex="-1" aria-labelledby="tituloExcluirRegiao" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 text-primary" id="tituloExcluirRegiao">
                            <i class="fas fa-trash me-2"></i>  {{ __('Excluir Região') }}
                        </h1>
                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center m-0">
                            {{ __('Tem certeza que deseja excluir esta região?') }}
                        </p>
                           <div class=" text-center">
                                <p class="mb-1">
                                    <strong class="text-primary">{{ __('Código :') }}</strong>
                                    <span id="delete-user-name" class="text-danger fw-bold"></span>


                                <p class="mb-0">
                                    <strong class="text-primary">{{ __('Região : ') }}</strong>
                                    <span id="delete-user-email" class="text-danger fw-bold"></span>
                                </p>
                                 {{-- <p class="mb-0">
                                    <strong class="text-primary">Perfil:</strong>
                                    <span id="delete-user-perfil" class="text-danger fw-bold" @disabled(true)></span>
                                </p> --}}
                            </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <form action="" id="formExcluirUsuario" method="POST" class="d-inline-block" onsubmit="">
                            <input type="hidden" id="route-delete-regiao" value="{{ route('regiao.destroy', ':id') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" id="btnConfirmDelete" class="btn btn-sm btn-outline-primary rounded-pill px-4">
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
                    <i class="fas fa-map-marker-alt"></i>
                    {{ __('Regiões') }}
                </div>
                <div class="card-body">
                    {{-- <div class="d-flex justify-content-end mb-3"> --}}
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-end ">
                                <!-- Botton de la modal d'ajout de Region-->
                                <button type="button" class="btn btn-sm btn-outline-primary mr-4 float-end rounded-pill"
                                    data-bs-toggle="modal"
                                    data-bs-target="#AdicionarRegiaoModal">
                                    <i class="fas fa-plus"></i>
                                    {{-- <i class="fas fa-map-marker-alt"></i> --}}
                                    {{ __('Região') }}
                                </button>
                                {{-- <a class="btn btn-sm btn-outline-secondary" href=""><i class="fas fa-print"></i> PDF </a> --}}
                            </div>
                        </div>
                        <div class="col-sm-12">
                               <h6 class="h6 font-weight-bold">Total <span class="text-primary font-weight-bold"> {{$tot}} </span> Regiões  </h6>
                        </div>
                    </div>
                {{-- </div> --}}
                <div class="table-responsive">
                    <table id="t_regiao" class="table table-bordered table-sm  table-hover border  table-striped">
                        <thead>
                            <tr>

                                <th  scope="col">{{ __('Código') }}</th>
                                <th  scope="col">{{ __('Região') }}</th>
                                 <th  scope="col">{{ __('Provincia') }}</th>
                                  <th  scope="col">{{ __('Sectores') }}</th>
                                <th   scope="col" class="text-center">{{ __('Ações') }}</th>
                            </tr>
                        </thead>
                     <tbody>
                            @forelse($regiaos as $regiao)
                                <tr>
                                    <td> {{ $regiao->cod_regiao }}</td>
                                    <td> {{ $regiao->regiao }}</td>
                                     <td> {{ $regiao->provincia }}</td>
                                    <td>{{ $regiao->sectors->count() }}</td>
                                    <td class="d-flex justify-content-center align-items-center">
                                          <a href="#"
                                            class="btn btn-sm me-2 text-primary btn-show-regiao"
                                            data-id="{{ $regiao->id }}"
                                            data-name="{{ $regiao->name }}"
                                            data-cod-regiao="{{ $regiao->cod_regiao }}"
                                            data-regiao="{{ $regiao->regiao }}"
                                            data-provincia="{{ $regiao->provincia }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ShowRegiaoModal">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="#"
                                            class="btn btn-sm me-2 text-primary btn-edit-regiao"
                                            data-id="{{ $regiao->id }}"
                                            data-cod-regiao="{{ $regiao->cod_regiao }}"
                                            data-regiao="{{ $regiao->regiao }}"
                                             data-provincia="{{ $regiao->provincia }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#EditarRegiaoModal">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="#"
                                            data-id="{{ $regiao->id }}"
                                            data-cod-regiao="{{ $regiao->cod_regiao }}"
                                            data-regiao="{{ $regiao->regiao }}"
                                            data-provincia="{{ $regiao->provincia }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ExlcuirRegiaoModal"
                                            class="btn btn-sm me-2 text-primary btn-sm btn-delete-regiao">
                                            <i class="fas fa-trash"></i>
                                        </a>

                                    </td>
                                </tr>
                                 @empty
                                    <td colspan="4" class="text-center">Nenhuma Região encontrado.</td>                            @endforelse
                        </tbody>



                    </table>
                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-4">
                        {{-- {{ $users->links() }} --}}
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
            var table = $('#t_regiao').DataTable();

        });

        // --- BOTÕES DE EDITAR ---
        document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit-user');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const userId = this.getAttribute('data-id');
                    const userName = this.getAttribute('data-name');
                    const userEmail = this.getAttribute('data-email');
                    const userPerfil = this.getAttribute('data-perfil');

                    // Preencher os campos do modal com os dados do usuário
                    document.getElementById('edit-name').value = userName;
                    document.getElementById('edit-email').value = userEmail;
                      // Preencher select do perfil

                    document.getElementById('edit-perfil').value = userPerfil;
                         // Se não tiver perfil, selecionar a primeira opção
                    if (!userPerfil) {
                        document.getElementById('edit-perfil').selectedIndex = 0;
                    }


                    //Preencher os campos de password com vazio para evitar mostrar a senha atual
                    document.getElementById('edit-password').value = '';
                    document.getElementById('edit-password-confirm').value = '';


                    // Construir rota correta
                    let route = document.getElementById('route-update-user').value;
                    route = route.replace(':id', userId);
                    // Atualizar action do formulário
                    document.getElementById('formEditarUsuario').action = route;
                    // document.getElementById('formEditarUsuario').action = "/users/" + userId;
                }); //Fim de botao click
            }); // Fim botao editButtons

      const deleteButtons = document.querySelectorAll('.btn-delete-user');
             deleteButtons.forEach(button => {

                button.addEventListener('click', function() {
                    // Id usuario
                    const userId = this.getAttribute('data-id');
                    const userName = this.getAttribute('data-name');
                    const userEmail = this.getAttribute('data-email');
                    //  const userPerfil = this.getAttribute('data-perfil');
                    //Mostrar nome no modal

                    document.getElementById('delete-user-name').textContent = userName;
                    document.getElementById('delete-user-email').textContent = userEmail;
                    // Se não tiver perfil, selecionar a primeira opção

                    // document.getElementById('delete-user-perfil').textContent = userPerfil || 'Sem Perfil';
                    let route = document.getElementById('route-delete-user').value;
                    route = route.replace(':id', userId);
                    document.getElementById('formExcluirUsuario').action = route;

                });

        }); // FIM DE BUTTON DELETEE



        });



    </script>
@endsection
