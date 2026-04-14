@extends('layouts.app')
@section('title', 'Gestão de Permissões')
@section('content')
<div class="container ">
    <div class="modal fade" id="AdicionarPerfilModal" tabindex="-1" role="dialog" aria-labelledby="AdicionarPerfilModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <!--Titre de modal-->
                    <h6 class="h6 modal-title fs-5 font-weight-bold text-primary" id="AdicionarPerfilModalLongTitle">
                         <i class="fas fa-user-plus me-2"></i>
                        Adicionar Permissão
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" >
                             
                    </button>
                </div>
               <!-- Corp de Modal-->
               <div class="modal-body">
                <form method="POST" action="{{ route('role.store') }}">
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
        <div class="modal fade" id="EditarPerfilModal" tabindex="-1" aria-labelledby="tituloEditarUsuario" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                <div class="modal-header  text-center">
                    <h6 class="modal-title fs-5  h6 font-weight-bold text-primary"  id="tituloEditarUsuario">
                     <i class="fas fa-user-edit me-2"></i>
                        Atualizar Permissão
                    </h6>
                    <button type="button" class="btn-close bd-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                      <!-- Corp de Modal-->
                    <form method="POST"  action="" id="formEditarUsuario">
                        <input type="hidden" id="route-update-user" value="{{ route('user.update', ':id') }}">
                        @csrf
                        @method('PUT')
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
                            <button type="submit" form="formEditarPerfil" class="btn btn-sm btn-outline-primary    rounded-pill">
                                {{ __('Atualizar') }}
                            </button>
                        </div>
                    </form> <!-- Fim do form de edição de usuário -->
                 </div>
            </div>
        </div>
    {{-- FIM DO MODAL EDITAR USUARIO --}}
    {{-- EXCLUIR USUARIO MODAL --}}
        <div class="modal fade" id="exlcuirPerfilModal" tabindex="-1" aria-labelledby="tituloExcluirUsuario" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 text-primary" id="tituloExcluirUsuario">
                            <i class="fas fa-user-times me-2"></i>  {{ __('Excluir Permissão') }}
                        </h1>
                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center m-0">
                            {{ __('Tem certeza que deseja excluir este Permissão ?') }}
                        </p>
                           <div class=" text-center">
                                <p class="mb-1">
                                    <strong class="text-primary">Nome:</strong>
                                    <span id="delete-role-name" class="text-danger fw-bold"></span>
                            </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <form action="" id="formExcluirPerfil" method="POST" class="d-inline-block" onsubmit="">
                            <input type="hidden" id="route-delete-permission" value="{{ route('permission.destroy', ':id') }}">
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


            {{-- success message --}}
            @include('piquenas.success-message')
            @include('piquenas.error-message')

            <div class="card bg-white border-1 shadow-sm">
                <div class="card-header">
                    <i class="fas fa-key"></i>
                    {{ __('Permissões') }}
                </div>
                <div class="card-body">
                    {{-- <div class="d-flex justify-content-end mb-3"> --}}
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-end ">
                                <!-- Botton de la modal d'ajout de Region-->
                                <button type="button" class="btn btn-sm btn-outline-primary mr-4 float-end rounded-pill"
                                    data-bs-toggle="modal"
                                    data-bs-target="#AdicionarPerfilModal">
                                    <i class="fas fa-plus"></i><i class="fas fa-user"></i> {{ __('Permissão') }}
                                </button>
                                {{-- <a class="btn btn-sm btn-outline-secondary" href=""><i class="fas fa-print"></i> PDF </a> --}}
                            </div>
                        </div>
                        <div class="col-sm-12">
                               <h6 class="h6 font-weight-bold">Total <span class="text-primary"> {{$tot}} </span> Perfis  </h6>
                        </div>
                    </div>
                {{-- </div> --}}
                <div class="table-responsive">
                    <table id="t_users" class="table table-bordered table-sm   table-hover border  table-striped">
                        <thead>
                            <tr>

                                <th  scope="col">{{ __('Permissão') }}</th>
                                <th  scope="col">{{ __('Perfil') }}</th>
                                <th   scope="col" class="text-center">{{ __('Ações') }}</th>
                            </tr>
                        </thead>
                     <tbody>
                            @forelse($permissions as $permission)
                                <tr>
                                    <td class="text-capitalize">
                                        {{

                                        $permission->name

                                            }}
                                    </td>

                                    <td>
                                        @foreach ($permission->roles as $role)
                                           <span class="badge bg-primary text-capitalize">{{ $role->name }}</span>
                                        @endforeach


                                    </td>
                                    <td class="d-flex justify-content-center align-items-center">
                                        
                                         <a href="#"
                                            title="Editar"
                                            class="btn btn-sm me-2 text-primary btn-edit-permission">
                                            {{-- 
                                            data-id="{{ $role->id }}"
                                            data-name="{{ $role->name }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#EditarPerfilModal"> --}}
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="#"
                                        title="Excluir"
                                            {{-- data-id="{{ $role->id }}" --}}
                                            {{-- data-name="{{ $role->name }}" --}}
                                            {{-- data-bs-toggle="modal" --}}
                                            {{-- data-bs-target="#exlcuirPerfilModal" --}}
                                            class="btn btn-sm me-2 text-primary btn-sm btn-delete-permission">
                                            <i class="fas fa-trash"></i>
                                        </a>

                                    </td>
                                </tr>
                                 @empty
                                    <td colspan="4" class="text-center">Nenhum dado encontrado.</td>                            @endforelse
                        </tbody>



                    </table>
                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-4">
                        {{-- {{ $permissions->links() }} --}}
                         </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

 {{-- JAVASCRIPT --}}
    <script>
        $(document).ready(function() {
            // $('#datatable').DataTable();
            var table = $('#t_users').DataTable();

        });

        // --- BOTÕES DE EDITAR ---
        document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit-user');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const userId = this.getAttribute('data-id');
                    const userName = this.getAttribute('data-name');
                    const userEmail = this.getAttribute('data-email');

                    // Preencher os campos do modal com os dados do usuário
                    document.getElementById('edit-name').value = userName;
                    document.getElementById('edit-email').value = userEmail;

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
                    //Mostrar nome no modal
                    document.getElementById('delete-user-name').textContent = userName;
                       document.getElementById('delete-user-email').textContent = userEmail;
                    let route = document.getElementById('route-delete-user').value;
                    route = route.replace(':id', userId);
                    document.getElementById('formExcluirUsuario').action = route;

                });

        }); // FIM DE BUTTON DELETEE

        //  document.getElementById('btnConfirmDelete').addEventListener('click', function () {
        //     Swal.fire({
        //         title: "Tem certeza?",
        //         text: "Esta ação não pode ser desfeita",
        //         icon: "warning",
        //         showCancelButton: true,
        //         confirmButtonColor: "#d33",
        //         cancelButtonColor: "#3085d6",
        //         confirmButtonText: "Sim, excluir",
        //         cancelButtonText: "Cancelar"
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             document.getElementById('formExcluirUsuario').submit();
        //         }
        //     });
        //     });

        });
    </script>
@endsection
