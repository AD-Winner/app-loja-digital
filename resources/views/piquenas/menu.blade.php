<ul class="nav  nav-tabs ">
                        <li class="nav-item">
                            <a class="nav-link
                            @if(\Route::current()->getName() == 'home') active bg-primary text-white fw-bold text-primary @endif
                            " aria-current="page" 
                            title="Inicio"
                            href=" {{ route('home') }}">

                            <i class="fa fa-home me-1"></i>
                            {{ __('Inicio') }}
                        </a>
                        </li>
                        @role('owner')
                        <li class="nav-item">
                            <a class="nav-link   @if(\Route::current()->getName() == 'loja.index') bg-primary text-white active font-weight-bold text-white @endif"
                                aria-current="page"
                                title="Lojas"
                                    href=" {{ route('loja.index') }}">
                                    <i class="fas fa-store-alt"> </i>
                                     {{ __('Lojas') }}
                             </a>
                        </li>
                        @endrole
                        <li class="nav-item">
                            <a class="nav-link
                            @if(\Route::current()->getName() == 'produto.index')  bg-primary text-white  active fw-bold text-primary @endif
                            " 
                            title="Produtos"
                            href="{{ route('produto.index') }}">
                            <i class="fa fa-box me-1"></i>
                            {{ ('Produtos') }}</a>
                        </li>
                        @role(['owner', 'manager'])
                            <li class="nav-item">
                                <a class="nav-link
                                    @if(\Route::current()->getName() == 'despesa.index') bg-primary active fw-bold text-white @endif
                                "
                                title="Despesas"
                                href="{{ route('despesa.index') }}">
                                <i class="fa fa-dollar "></i>
                                    {{('Despesas') }}
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="fa fa-cart-shopping"></i>
                                    {{('Compras') }}
                                </a>
                            </li> --}}
                        
                            <li class="nav-item">
                                <a class="nav-link
                                @if(\Route::current()->getName() == 'user.index') bg-primary active fw-bold text-white @endif
                                "
                                title="Utilizadores"
                                href=" {{ route('user.index') }}">
                                    <i class="fa fa-users"></i>
                                    {{('') }}
                                </a>
                            </li>
                        @endrole
                        <li class="nav-item">
                            <a class="nav-link disabled " aria-disabled="true">
                                <span class="small text-muted ">
                                 {{ __('Hoje : ') }} {{ now()->format('d/m/Y') }}
                                 </span>
                            </a>
                        </li>
                     </ul>
