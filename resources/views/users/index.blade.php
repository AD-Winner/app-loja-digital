@extends('layouts.app')
@section('content')
<div class="container">
    {{--  MODAL PARA ADICIONAR REGIÃO--}}
    <div class="modal fade" id="AdicionarCirculoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <!--Titre de modal-->
                    <h6 class="h6 modal-title font-weight-bold text-primary" id="exampleModalLongTitle">
                        <i class="fas fa-user-plus me-2"></i>
                        Adicionar Utilizador

                    </h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <!-- Corp de Modal-->
                <form  method="POST" action=" {{route('user.store')}} " >
                @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name" class="">{{ __('Name') }}</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                        </div>
                         <div class="form-group">
                            <label for="email" class="">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                        </div>
                         <!-- CHAMPS POUR PERFIL DE L'UTILISATEUR -->
                         <div class="form-group font-weight-bold ">
                            <label for="perfil" class="">{{ __('Perfil: ') }}</label>
                                {{-- <input id="profil" type="text" class="form-control" name="profil"> --}}
                                <select name="perfil" id="perfil" class="form-control perfil">
                                    <option value="">..selecione perfil...</option>
                                    {{-- @foreach($roles as $role)
                                        <option value="{{$role->name}}">
                                            @if ($role->name=="dev"){{ 'Desenvolvedor' }}
                                            @elseif ($role->name=="admin"){{ 'Administrador' }}
                                            @elseif ($role->name=="coordenador-nacional"){{ 'Coordenador Nacional' }}
                                            @elseif ($role->name=="supervisor"){{ 'Supervisor' }}
                                            @elseif ($role->name=="coordenador-regional") {{ 'Coordenador Regional' }}
                                            @elseif ($role->name=="coordenador-provincia") {{ 'Coordenador de Provincia' }}
                                            @else {{$role->name}}
                                            @endif
                                        </option>
                                    @endforeach --}}
                                </select>
                          </div>

                           <!-- CHAMPS REGIAO -->

                         <div class="form-group" id="grupo-regiao">
                            <label for="regiao_id">Região:</label>
                            <select name="regiao_id" class="form-control regiao" id="" >
                                <option  > selecione uma região</option>

                            </select>
                        </div>
                         <div class="form-group" id="grupo-circulo">
                            <label for="circulo_id">Circulo Eleitoral:</label>
                            <select name="circulo_id" class="form-control circulo" id="" >
                                <option  > selecione uma circulo</option>

                            </select>
                        </div>
                         <div class="form-group" id="grupo-sector">
                            <label for="sector_id">Sector:</label>
                            <select name="sector_id" class="form-control sector" id="" >
                                <option  > selecione um sector</option>

                            </select>
                        </div>

                         <div class="form-group">
                            <label for="password" class="">{{ __('Codigo:') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                        </div>

                         <div class="form-group">
                            <label for="password-confirm">{{ __('Confirmação de codigo :') }}</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-plus"></i> Adicionar</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" data-dismiss="modal">Voltar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--FIN DE MODAL D'AJOUT DE REGION-->

ci
    <div class="row bg-white pt-3 mt-1">
        <div class="col-sm-12">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                        </ul>
                    </div>
                @endif
             <!-- ALERT DE SUCCESS -->
                {{-- @if(\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success')}}</p>
                    </div>
                @endif --}}

                @session('success')
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong> Success!</strong> {{ @value }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
                @endsession
             <!-- ALERT DE ERROR -->
                @if(\Session::has('error'))
                    <div class="alert alert-danger">
                        <p>{{ \Session::get('error')}}</p>
                    </div>
                @endif
             <hr class="featurette-divider">
            <div class="row">
                <div class="col-sm-12">
                    <div class="float-right">
                        <!-- Botton de la modal d'ajout de Region-->
                        <button type="button" class="btn btn-sm btn-outline-primary mr-4 float-right rounded-pill" data-toggle="modal" data-target="#AdicionarCirculoModal">
                            <i class="fas fa-plus"></i><i class="fas fa-user"></i> Utilizador
                        </button>
                        {{-- <a class="btn btn-sm btn-outline-secondary" href=""><i class="fas fa-print"></i> PDF </a> --}}
                    </div>
                </div>
                <div class="col-sm-12 ">
                        <h6 class="h6 font-weight-bold">Total <span class="text-primary"> {{$tot}} </span> </h6>
                </div>
                <div class="d-flex  m-1">
                    <div class="btn-group-horizontal btn-group-xs">
                        <a href=" " class="btn btn-sm  btn-outline-info rounded-pill"> <i class="fas fa-"></i>  Online</a>
                        <a href=" " class="btn btn-sm  btn-outline-primary rounded-pill"> <i class="fas fa-user"></i>  Perfil</a>
                        <a href=" "  class="btn btn-sm btn-outline-primary rounded-pill"> <i class="fas fa-edit"></i> Permissões</a>

                    </div>
               </div>
            </div>

            <div class="row float-right">

               <!--Button Ajouter et de PDF -->
            </div>
                {{-- <hr class="featurette-divider"> --}}
        </div>

        <div class="row">
            <div class="table-responsive">
                    <table id="datatable" class="table  table-sm   table-hover ">
                        <thead class="table-primary " >
                            <tr>

                                <th  scope="col">Nome</th>
                                <th  scope="col">Email</th>
                                <th  scope="col">Perfil</th>
                                <th  scope="col">Estado</th>
                                 <th  scope="col">Último Acesso</th>
                                <th  scope="col" class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tfoot class="table-primary " >
                            <tr>
                                <th  scope="col">Nome</th>
                                <th  scope="col">Email</th>
                                <th  scope="col">Perfil</th>
                                <th  scope="col">Estado</th>
                                <th  scope="col" class="text-center">Ações</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach ($users as $user )
                                <tr>
                                    {{-- <td class="text-center"> {{$circulo->cod_regiao}} </td> --}}
                                    <td> {{$user->name}} </td>
                                    <td> {{$user->email}} </td>
                                    <td>
                                        {{-- @foreach ($user->roles as $role)
                                        @if ($role->name=="dev"){{ 'Desenvolvedor' }}
                                        @elseif ($role->name=="admin"){{ 'Administrador' }}
                                        @elseif ($role->name=="coordenador-nacional"){{ 'Coordenador Nacional' }}
                                        @elseif ($role->name=="supervisor"){{ 'Supervisor' }}
                                        @elseif ($role->name=="coordenador-regional") {{ 'Coordenador de Regional' }}
                                        @elseif ($role->name=="coordenador-provincia") {{ 'Coordenador de Provincia' }}
                                        @else {{$role->name}}
                                        @endif
                                        @endforeach --}}

                                    </td>
                                    <td> {{$user->is_active ? 'Activo' : 'Inactivo'}} </td>
                                    {{-- <td> {{$sistemaOperacional}} </td> --}}
                                    <td class="d-flex justify-content-center ">
                                        <a href=" {{route('user.check', $user->id)}}" data-toggle="check" data-placement="top" title="Ativar ou Desactivar"
                                            @if($user->is_active==true)
                                            class="btn btn-sm  text-danger mr-2 rounded-pill"
                                            @elseif ($user->is_active==false)
                                            class="btn btn-sm mr-2 text-success rounded-pill"
                                            @endif
                                            ><i class="fas fa-check "></i> <!--Check -->
                                        </a>
                                        <a href=" {{route('user.show',$user->id)}}" data-toggle="configurar" data-placement="top" title="Configurar"  class="btn btn-sm text-info mr-2 rounded-pill"> <i class="fas text-primary fa-cog"></i> <!--Modifier --></a>
                                        <a href=" {{route('user.edit',$user->id)}} " data-toggle="editar" data-placement="top" title="Editar"  class="btn btn-sm text-info mr-2 rounded-pill"> <i class="fas text-primary fa-edit"></i> <!--Modifier --></a>
                                        <form action=" {{route('user.destroy', $user->id)}}  " method="post"
                                            onsubmit=" return confirm('Atenção! Apagando dados... Tem certeza?');">
                                         @csrf
                                         @method('DELETE')
                                         <button data-toggle="apagar" data-placement="top" title="Apagar" type="submit" class="btn btn-sm text-primary ml-1 rounded-pill "><i class="fas fa-trash"></i> </button> <!--<i class="fa fa-trash"></i>-->
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                </table>

            </div>
        </div>
    </div>


</div>

@endsection

@extends('layouts.app')
@section('content')
<div class="container ">
    <div class="modal fade" id="AdicionarUsuarioModal" tabindex="-1" role="dialog" aria-labelledby="AdicionarUsuarioModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <!--Titre de modal-->
                    <h6 class="h6 modal-title fs-5 font-weight-bold text-primary" id="AdicionarUsuarioModalLongTitle">
                        <i class="fas fa-user-plus me-2"></i>
                        Adicionar Utilizador;
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" >

                    </button>
                </div>
               <!-- Corp de Modal-->
               <div class="modal-body">
                <form method="POST" action="{{ route('user.store') }}">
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
                                <select name="perfil" id="perfil" class="form-control perfil">
                                    <option value="">..selecione perfil...</option>
                                    @foreach($roles as $role)
                                        <option value="{{$role->name}}">
                                            @if ($role->name=="dev"){{ 'Desenvolvedor' }}
                                            @elseif ($role->name=="super_admin"){{ 'Administrador' }}
                                            @elseif ($role->name=="owner"){{ 'Empresário' }}
                                            @elseif ($role->name=="manager"){{ 'Gerente' }}
                                            @elseif ($role->name=="seller") {{ 'Vendedor' }}
                                            {{-- @elseif ($role->name=="coordenador-provincia") {{ 'Coordenador de Provincia' }} --}}
                                            @else {{$role->name}}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                             </div>
                          </div>

                           <div class="row mb-3">
                            <label for="colaborador_id" class="col-md-4 col-form-label text-md-end">{{ __('Parceiro: ') }}</label>
                                {{-- <input id="profil" type="text" class="form-control" name="profil"> --}}
                             <div class="col-md-6">
                                <select name="colaborador_id" id="colaborador_id" class="form-control">
                                    <option value="">..selecione colaborador...</option>
                                    @foreach($colaboradores as $colaborador)
                                        <option value="{{$colaborador->id}}">{{$colaborador->sigla}}</option>
                                    @endforeach
                                </select>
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
        {{-- <div class="modal fade" id="editarUsuarioModal" tabindex="-1" aria-labelledby="tituloEditarUsuario" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                <div class="modal-header  text-center">
                    <h6 class="modal-title fs-5  h6 font-weight-bold text-primary"  id="tituloEditarUsuario">
                        <i class="fas fa-user-edit me-2"></i>
                        Atualizar Utilizador
                    </h6> --}}
                <div class="modal fade" id="editarUsuarioModal" tabindex="-1" aria-labelledby="tituloEditarUsuario" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h6 class="modal-title fs-5 h6 font-weight-bold text-primary" id="tituloEditarUsuario">
                                    <i class="fas fa-user-edit me-2"></i>
                                    Atualizar Utilizador
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <!-- Corp de Modal-->
                            <form method="POST"  action="" id="formEditarUsuario">
                                <input type="hidden" id="route-update-user" value="{{ route('user.update', ':id') }}">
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
                                <select name="perfil" id="edit-perfil" class="form-control perfil">
                                    <option value="">..selecione perfil...</option>
                                    @foreach($roles as $role)
                                        <option value="{{$role->name}}">
                                            @if ($role->name=="dev"){{ 'Desenvolvedor' }}
                                            @elseif ($role->name=="super_admin"){{ 'Administrador' }}
                                            @elseif ($role->name=="owner"){{ 'Gerente Principal' }}
                                            @elseif ($role->name=="manager"){{ 'Gerente' }}
                                            @elseif ($role->name=="seller") {{ 'Vendedor' }}
                                            {{-- @elseif ($role->name=="coordenador-provincia") {{ 'Coordenador de Provincia' }} --}}
                                            @else {{$role->name}}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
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
                                 {{-- <p class="mb-0">
                                    <strong class="text-primary">Perfil:</strong>
                                    <span id="delete-user-perfil" class="text-danger fw-bold" @disabled(true)></span>
                                </p> --}}
                            </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <form action="" id="formExcluirUsuario" method="POST" class="d-inline-block" onsubmit="">
                            <input type="hidden" id="route-delete-user" value="{{ route('user.destroy', ':id') }}">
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
                    {{ __('Utilizadores') }}
                </div>
                <div class="card-body">
                    {{-- <div class="d-flex justify-content-end mb-3"> --}}
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-end ">
                                <!-- Botton de la modal d'ajout de Region-->
                                <button type="button" class="btn btn-sm btn-outline-primary mr-4 float-end rounded-pill"
                                    data-bs-toggle="modal"
                                    data-bs-target="#AdicionarUsuarioModal">
                                    <i class="fas fa-plus"></i><i class="fas fa-user"></i> {{ __('Utilizador') }}
                                </button>
                                {{-- <a class="btn btn-sm btn-outline-secondary" href=""><i class="fas fa-print"></i> PDF </a> --}}
                            </div>
                        </div>
                        <div class="col-sm-12">
                               <h6 class="h6 font-weight-bold">Total <span class="text-primary"> {{$tot}} </span> Utilizadores  </h6>
                        </div>
                    </div>
                {{-- </div> --}}
                <div class="table-responsive">
                    <table id="t_users" class="table table-bordered table-sm   table-hover border  table-striped">
                        <thead>
                            <tr>
                                <th  scope="col">{{ __('Nome') }}</th>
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
                                <td scope="row" class="text-capitalize">{{$user->getRoleNames()->first() ?? 'Sem Perfil' }}</td>
                                <td >{{ $user->is_active ? 'Ativo' : 'Inativo' }}</td>
                                {{-- <td>{{ $user->last_seen ? \Carbon\Carbon::parse($user->last_seen)->diffForHumans() . ' (' . $user->last_seen->format('d/m/Y H:i') . ')'
                                 : 'Nunca' }}
                                 </td> --}}
                                <td class="d-flex justify-content-center align-items-center">
                                        @can('editar')
                                            <a href=" {{route('user.check', $user->id)}}"
                                            class="btn btn-sm rounded-pill
                                            {{ $user->is_active ? 'text-danger' : 'text-success' }}"
                                            title="Ativar ou Desativar">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        @endcan



                                        <a href="#"
                                            class="btn btn-sm me-2 text-primary btn-edit-user"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-perfil="{{ $user->getRoleNames()->first() ?? 'Sem Perfil' }}"
                                            title="Editar"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarUsuarioModal">

                                            <i class="fas fa-edit"></i>
                                        </a>


                                        <a href="#"
                                          data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#exlcuirUsuarioModal"
                                            title="Apagar"
                                            class="btn btn-sm me-2 text-primary btn-sm btn-delete-user">
                                            <i class="fas fa-trash"></i>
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

    // document.body.classList.remove('modal-open');
    // document.querySelectorAll('.modal-backdrop').forEach(e => e.remove());

    </script>
@endsection
