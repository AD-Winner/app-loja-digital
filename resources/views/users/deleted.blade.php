
@extends('layouts.app')
@section('content')
<div class="container ">




    {{-- FIM EXCLUIR USUARIO MODAL --}}
    <div class="modal fade" id="exlcuirUsuarioModal" tabindex="-1" aria-labelledby="tituloExcluirUsuario" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 text-primary" id="tituloExcluirUsuario">
                            <i class="fas fa-user-times me-2"></i>  {{ __('Excluir Utilizador') }}
                        </h1>
                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center m-0">
                            {{ __('Tem certeza que deseja excluir este usuário?') }}
                        </p>
                           <div class=" text-center">
                                <p class="mb-1">
                                    <strong class="text-primary">Nome:</strong>
                                    <span id="delete-user-name" class="text-danger fw-bold"></span>


                                <p class="mb-0">
                                    <strong class="text-primary">Email:</strong>
                                    <span id="delete-user-email" class="text-danger fw-bold"></span>
                                </p>

                            </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <form action="" id="formExcluirUsuario" method="POST" class="d-inline-block" onsubmit="">
                            <input type="hidden" id="route-force-delete-user" value="{{ route('user.forceDestroy', ':id') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" id="btnConfirmDelete" class="btn btn-sm btn-outline-primary rounded-pill px-4">
                                {{-- <i class="fas fa-trash-alt me-2"></i> --}}
                                {{ __('Exclusão Definitivo') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <div class="row justify-content-center ">
        <div class="col-md-12 col-xl-10">
            {{-- SE HOUVER ERRO RECARREGAR MODAL DE REGISTO --}}

           @if ($errors->any())
            {{-- <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var modalEl = document.getElementById('AdicionarUsuarioModal');
                    if (modalEl) {
                        var myModal = new bootstrap.Modal(modalEl);
                        myModal.show();
                    } else {
                        console.error('Modal não encontrado: #AdicionarUsuarioModal');
                    }
                });
            </script> --}}
            @endif

            {{-- success message --}}
            @include('piquenas.success-message')
            @include('piquenas.error-message')

            <div class="card bg-white border-1 shadow-sm">
                <div class="card-header">
                    <i class="fas fa-users"></i>
                    {{ __('Utilizadores Eliminados') }}

                     <span class="text-muted badge rounded ml-2  d-flex float-end btn-sm btn-outline-primary">
                            <a href=" {{ route('user.index') }}" class=""
                            title="Voltar ">
                                <i class="fas fa-arrow-left "></i>
                            </a>
                        </span>
                </div>
                <div class="card-body">
                    {{-- <div class="d-flex justify-content-end mb-3"> --}}
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-end ">
                                <!-- Botton de la modal d'ajout de Region-->

                                {{-- <a class="btn btn-sm btn-outline-secondary" href=""><i class="fas fa-print"></i> PDF </a> --}}
                            </div>
                        </div>
                        <div class="col-sm-12">
                               <h6 class="h6 font-weight-bold">

                                Total <span class="text-primary"> {{$tot}} </span> Utilizadores  </h6>
                        </div>
                    </div>
                {{-- </div> --}}
                <div class="table-responsive">
                    <table id="t_users" class="table table-bordered table-sm   table-hover border  table-striped">
                        <thead>
                            <tr>
                                <th  scope="col">{{ __('Nome') }}</th>
                                <th  scope="col">{{__('Email')}}</th>
                                <th  scope="col">{{__('Email')}}</th>
                                <th  scope="col">{{ __('Perfil') }}</th>
                                <th  scope="col">{{ __('Estado') }}</th>
                                {{-- <th  scope="col">{{ __('Último Acesso') }}</th> --}}
                                <th   scope="col" class="text-center">{{ __('Ações') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                   <td>{{ $user->colaborador?->sigla ?? 'N/A' }}</td>
                                <td scope="row" class="text-capitalize">{{$user->getRoleNames()->first() ?? 'Sem Perfil' }}</td>
                                <td >{{ $user->is_active ? 'Ativo' : 'Inativo' }}</td>
                                {{-- <td>{{ $user->last_seen ? \Carbon\Carbon::parse($user->last_seen)->diffForHumans() . ' (' . $user->last_seen->format('d/m/Y H:i') . ')'
                                 : 'Nunca' }}
                                 </td> --}}
                                <td class="d-flex justify-content-center align-items-center">
                                        @can('editar')
                                            <a href=" {{route('user.restore', $user->id)}}"
                                            class="btn btn-sm rounded-pill
                                            {{ $user->is_active ? 'text-danger' : 'text-success' }}"
                                            title="Ativar ou Desativar">
                                                <i class="fas fa-rotate-left"></i>
                                            </a>
                                        @endcan



                                        <a href="#"
                                            class="btn btn-sm me-2 text-primary btn-edit-user"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-perfil="{{ $user->getRoleNames()->first() ?? 'Sem Perfil' }}"
                                            title="Restourar"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarUsuarioModal">
                                            <i class="fas fa-undo">

                                            </i>
                                        </a>


                                        <a href="#"
                                          data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#exlcuirUsuarioModal"
                                            title="Apagar definitivo"
                                            class="btn btn-sm me-2 text-primary btn-sm btn-delete-user">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>

                                </td>

                            </tr>
                                 @empty
                                    <td colspan="4" class="text-center">Nenhum usuário encontrado.</td>                            @endforelse
                        </tbody>
                    </table>
                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-4"> {{ $users->links() }}   </div>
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
                    let route = document.getElementById('route-force-delete-user').value;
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

    // document.body.classList.remove('modal-open');
    // document.querySelectorAll('.modal-backdrop').forEach(e => e.remove());

    </script>
@endsection
