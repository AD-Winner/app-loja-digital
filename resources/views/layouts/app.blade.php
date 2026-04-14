<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

            <!-- jQuery primeiro -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

        <!-- DataTables core -->
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

        <!-- DataTables Bootstrap 5 -->
        <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
        <!-- CSS do DataTables -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

        <!-- DataTables Language (Portuguese) -->
        <script  src="{{ asset('js/datatables-lang.js') }}"></script>

    <!-- Fonts -->
    {{-- SWEET ALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- <link href="{{asset('fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css"> --}}
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">


    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
    @auth

    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Loja Digital') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->



                    <ul class="navbar-nav me-auto">

                        @canany(['utilizador.ver', 'utilizador.criar', 'utilizador.editar', 'utilizador.apagar']) <!-- Verifica se o usuário tem permissão para ver, criar, editar ou apagar utilizadores -->
                            <li class="nav-item dropdown bg-light"> <!-- Dropdown para utilizadores, perfis e permissões -->
                                <a id="navbarDropdown" class="nav-link text-center dropdown-toggle
                                    @if(\Route::current()->getName() == 'user.index') active font-weight-bold text-primary @endif
                                    @if(\Route::current()->getName() == 'role.index') active font-weight-bold text-primary @endif
                                    @if(\Route::current()->getName() == 'permission.index') active font-weight-bold text-primary @endif
                                " href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="fa fa-shield-alt"></i>  {{ __('Acesso') }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-right animated--fade-in" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item   @if(\Route::current()->getName() == 'user.index') active font-weight-bold active text-white @endif"
                                        href=" {{ route('user.index') }}">
                                        <i class="fa fa-users"></i>   {{ __('Utilizadores') }}
                                    </a>
                                    @role('super_admin')
                                        {{-- <div class="dropdown-divider"></div> --}}
                                        <a class="dropdown-item  @if(\Route::current()->getName() == 'role.index') active font-weight-bold  text-white @endif"
                                            href=" {{ route('role.index') }} ">
                                            <i class="fa fa-user-tag"></i> {{ __('Perfis') }}
                                        </a>
                                        {{-- <div class="dropdown-divider m- p-0"></div> --}}
                                        <a class="dropdown-item @if(\Route::current()->getName() == 'permission.index') active font-weight-bold  text-white @endif"
                                            href=" {{ route('permission.index') }} ">
                                            <i class="fas fa-key"></i> {{ __('Permissões') }}
                                        </a>
                                        @endrole
                                    </div>
                            </li>
                        @endcanany <!-- Fim da verificação de permissão para utilizadores, perfis ou permissões -->

                        @role('super_admin') <!-- Dropdown para parceiros so para super_admin -->
                            <li class="nav-item dropdown bg-light"> <!-- Dropdown para parceiros -->
                                <a id="navbarDropdown" class="nav-link text-center dropdown-toggle
                                    @if(\Route::current()->getName() == 'colaborador.index') active font-weight-bold text-primary @endif
                                    " href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="fa fa-handshake"></i>  {{ __('Parceiros') }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-right animated--fade-in" aria-labelledby="navbarDropdown">

                                    {{-- <div class="dropdown-divider"></div> --}}
                                    <a class="dropdown-item @if(\Route::current()->getName() == 'colaborador.index') active font-weight-bold  text-white @endif"
                                        href=" {{ route('colaborador.index') }} ">
                                        <i class="fa fa-building"></i> {{ __('Empresas Parceiras') }}
                                    </a>

                                    {{-- <a class="dropdown-item @if(\Route::current()->getName() == 'permission.index') active font-weight-bold  text-white @endif"
                                        href=" ">
                                        <i class="fa fa-people-arrows"></i> {{ __('Colaboradores Externos') }}
                                    </a> --}}
                                </div>
                            </li>
                        @endrole <!-- Fim do dropdown para parceiros so para super_admin -->
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        {{-- @role('super-admin')  <!-- Links de localidade so para desenvolvidor --> --}}
                        {{-- @canany(['regiao.ver', 'sector.ver']) <!-- Verifica se o usuário tem permissão para ver regiões ou sectores --> --}}
                        @role('super_admin')
                            <li class="nav-item dropdown bg-light"> <!-- Dropdown para regiões e sectores -->
                                    <a id="navbarDropdown" class="nav-link text-center dropdown-toggle
                                    @if(\Route::current()->getName() == 'sector.index') active font-weight-bold text-primary @endif
                                    @if(\Route::current()->getName() == 'regiao.index') active font-weight-bold text-primary @endif
                                    " href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="fa fa-globe-africa"></i> {{ __('Localidade') }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-right animated--fade-in" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item   @if(\Route::current()->getName() == 'regiao.index') active font-weight-bold text-white @endif"
                                        href=" {{ route('regiao.index') }}">
                                        <i class="fa fa-map-pin"></i>
                                        {{ __('Regiões') }}
                                    </a>
                                    <a class="dropdown-item   @if(\Route::current()->getName() == 'sector.index') active font-weight-bold text-white @endif"
                                        href=" {{ route('sector.index') }}">
                                    <i class="fa fa-location-arrow"></i>
                                        {{ __('Sectores') }}
                                    </a>
                                </div>
                            </li> <!-- Fim do dropdown para regiões e sectores -->
                        {{-- @endcanany <!-- Fim da verificação de permissão para regiões ou sectores --> --}}
                    @endrole


                    {{-- @can(['produto.ver', 'despesa.ver', 'loja.ver']) <!-- Verifica se o usuário tem permissão para ver produtos, despesas ou lojas --> --}}
                    @role(['owner', 'super_admin'])
                        <li class="nav-item dropdown bg-light">
                                <a id="navbarDropdown" class="nav-link text-center dropdown-toggle
                                @if(\Route::current()->getName() == 'produto.index') active font-weight-bold text-primary @endif
                                @if(\Route::current()->getName() == 'despesas.index') active font-weight-bold text-primary @endif
                                @if(\Route::current()->getName() == 'loja.index') active font-weight-bold text-primary @endif
                                " href="#" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                              <i class="fa fa-layer-group"></i>  {{ __('Operações') }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-right animated--fade-in" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item   @if(\Route::current()->getName() == 'loja.index') active font-weight-bold text-white @endif"
                                    href=" {{ route('loja.index') }}">
                                    <i class="fas fa-store-alt"> </i>
                                     {{ __('Lojas') }}
                                </a>
                                <a class="dropdown-item   @if(\Route::current()->getName() == 'despesa.index') active font-weight-bold text-white @endif"
                                    href=" {{ route('despesa.index') }}">
                                    <i class="fa fa-file-invoice-dollar"></i>
                                     {{ __('Despesas') }}
                                </a>

                                {{-- <a class="dropdown-item   @if(\Route::current()->getName() == 'sector.index') active font-weight-bold text-white @endif"
                                    href="">
                                    <i class="fa fa-boxes"></i>
                                     <i class="fa fa-clipboard-list"></i>
                                    {{ __('Estoque') }}
                                </a> --}}
                                <a class="dropdown-item   @if(\Route::current()->getName() == 'produto.index') active font-weight-bold text-white @endif"
                                    href=" {{ route('produto.index') }}">
                                     <i class="fa fa-box"></i>
                                     {{ __('Produtos') }}
                                </a>
                                 {{-- <a class="dropdown-item   @if(\Route::current()->getName() == 'sector.index') active font-weight-bold text-white @endif"
                                    href="">
                                     <i class="fa fa-users"></i>
                                     {{ __('Clientes') }}
                                </a>
                                    <a class="dropdown-item   @if(\Route::current()->getName() == 'sector.index') active font-weight-bold text-white @endif"
                                    href="">
                                     <i class="fa fa-box"></i>
                                     {{ __('Vendas') }}
                                </a> --}}
                            </div>
                        </li>

                    @endrole
                    {{-- @endcan <!-- Fim da verificação de permissão para produtos, despesas ou lojas --> --}}


                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                            <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                            @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="fa fa-user-circle"></i>
                                      {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">

                                        <i class="fas fa-sign-out-alt"></i>
                                        {{ __('Sair') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                            @endguest
                        </ul>
                </div>
            </div>
        </nav>
     @endauth
        <main class="py-4">
            @yield('content')
        </main>

    </div>




</body>
</html>

