@extends('layouts.app')

@section('content')
<div class="container ">
    <div class="modal" id="AdicionarColaboradorModal" tabindex="-1" role="dialog" aria-labelledby="AdicionarColaboradorModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <!--Titre de modal-->
                    <h6 class="h6 modal-title fs-5 font-weight-bold text-primary" id="AdicionarColaboradorModalLongTitle">
                       {{-- <i class="fas fa-plus"></i> --}}
                        <i class="fas fa-handshake me-2"></i>
                       {{__(' Adicionar Parceiro')}}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" >

                    </button>
                </div>
               <!-- Corp de Modal-->
               <div class="modal-body">
                <form method="POST" action="{{ route('colaborador.store') }}" enctype="multipart/form-data" id="formAdicionarColaborador">
                        @csrf
                            <div class="row mb-3">
                                <label for="data-tipo" class="col-md-4 col-form-label text-md-end">{{ __('Tipo : ') }}</label>
                                    {{-- <input id="profil" type="text" class="form-control" name="profil"> --}}
                                <div class="col-md-6">
                                    <select name="tipo_id" id="data-tipo" class="form-control data-tipo @error('tipo') is-invalid @enderror" required>
                                        <option value="">Selecione um tipo</option>
                                        @foreach($tipo_colaboradores as $tipo)
                                            <option value="{{ $tipo->id }}"> {{ $tipo->id }} - {{ $tipo->tipo }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Logotipo de colaborador -->
                            <div class="row mb-3">
                                <label for="logo" class="col-md-4 col-form-label text-md-end">{{ __('Logo : ') }}</label>
                                <div class="col-md-6">
                                    <input id="logo" type="file" class="form-control @error('logo') is-invalid @enderror" name="logo" value="{{ old('logo') }}" required autocomplete="logo" autofocus>
                                      <small class="text-muted text-small">
                                         Formato: JPG, JPEG, PNG - Máx: 2MB
                                     </small>
                                    @error('logo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="data-regiao" class="col-md-4 col-form-label text-md-end">{{ __('Região: ') }}</label>
                                    {{-- <input id="profil" type="text" class="form-control" name="profil"> --}}
                                <div class="col-md-6">
                                    <select name="regiao_id" id="data-regiao" class="form-control data-regiao @error('regiao') is-invalid @enderror" required>
                                        <option value="">Selecione uma região</option>
                                        @foreach($regioes as $regiao)
                                            <option value="{{ $regiao->id }}"> {{ $regiao->cod_regiao }} - {{ $regiao->regiao }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="data-sector" class="col-md-4 col-form-label text-md-end">{{ __('Setor: ') }}</label>
                                    {{-- <input id="profil" type="text" class="form-control" name="profil"> --}}
                                <div class="col-md-6">
                                    <select name="sector_id" id="data-sector" class="form-control data-sector @error('sector') is-invalid @enderror" required>
                                        <option value="">Selecione um setor</option>
                                        @foreach($sectores as $sector)
                                            <option value="{{ $sector->id }}">{{ $sector->cod_sector }} - {{ $sector->sector }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- NIF DE COLABORADOR --}}
                            <div class="row mb-3">
                                <label for="nif" class="col-md-4 col-form-label text-md-end">{{ __('Contribuinte (NIF) : ') }}</label>
                                <div class="col-md-6">
                                    <input id="nif" type="text" class="form-control @error('nif') is-invalid @enderror"
                                    name="nif" value="{{ old('nif') }}"
                                        autocomplete="nif"
                                    placeholder="Numero de Contribuinte..."
                                    plaautofocus>
                                    @error('nif')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="sigla" class="col-md-4 col-form-label text-md-end">{{ __('Nome :') }}</label>
                                <div class="col-md-6">
                                    <input id="sigla" type="text" class="form-control @error('sigla') is-invalid @enderror" name="sigla" value="{{ old('sigla') }}"
                                     required autocomplete="sigla"
                                     placeholder="Nome abreviado..."
                                     autofocus>
                                    @error('sigla')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="denominacao" class="col-md-4 col-form-label text-md-end">{{ __('Denominação :') }}</label>
                                <div class="col-md-6">
                                    <input id="denominacao" type="text" class="form-control @error('denominacao') is-invalid @enderror"
                                    placeholder="Descrição da empresa..."
                                    name="denominacao" value="{{ old('denominacao') }}" required autocomplete="denominacao" autofocus>

                                    @error('denominacao')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                             <div class="row mb-3">
                                <label for="morada" class="col-md-4 col-form-label text-md-end">{{ __('Morada : ') }}</label>
                                <div class="col-md-6">
                                    <input id="morada" type="text" class="form-control @error('morada') is-invalid @enderror" name="morada"
                                    placeholder="Onde fica situada..."
                                    value="{{ old('morada') }}" required autocomplete="morada" autofocus>
                                    @error('morada')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                             <div class="row mb-3">
                                <label for="contacto" class="col-md-4 col-form-label text-md-end">{{ __('Contacto : ') }}</label>
                                <div class="col-md-6">
                                    {{-- <span class="input-group">+245</span> --}}
                                    <input id="contacto" type="text" class="form-control @error('contacto') is-invalid @enderror"
                                     name="contacto"

                                     value="{{ old('contacto', '+245') }}"
                                     placeholder="9X XXX XX XX"
                                     value="{{ old('contacto') }}"
                                     required>

                                    @error('contacto')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            {{-- EMAIL PARA COLABORADOR OU PARCEIRO --}}
                              <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address : ') }}</label>
                                <div class="col-md-6">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" required autocomplete="email">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- DEFINIR UM PASSWORD PARA O COLABORADOR --}}
                             {{-- Password (opcional) --}}
                            <div class="row mb-3">
                                <label for="edit-password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>
                                <div class="col-md-6">
                                    <input id="edit-password" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password"

                                    autocomplete="new-password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- CONFIRMAR PASSWORD --}}
                            <div class="row mb-3">
                                <label for="edit-password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>
                                <div class="col-md-6">
                                    <input id="edit-password-confirm"
                                        type="password"
                                        class="form-control" name="password_confirmation"
                                         autocomplete="new-password">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="observacao" class="col-md-4 col-form-label text-md-end">{{ __('Observação : ') }}</label>
                                <div class="col-md-6">
                                    <input id="observacao" type="text" class="form-control @error('observacao') is-invalid @enderror"
                                    placeholder="Deixa anotações sobre..."
                                    name="observacao" value="{{ old('observacao') }}"  autocomplete="observacao" autofocus>
                                    @error('observacao')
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

                <div class="modal" id="EditarColaboradorModal" tabindex="-1" aria-labelledby="tituloEditarColaborador" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h6 class="modal-title fs-5 h6 font-weight-bold text-primary" id="tituloEditarColaborador">
                                    <i class="fas fa-edit me-2"></i>
                                    {{-- Titulo de modal para atualizar dados de parceiro --}}
                                   {{(__('Atualizar dados de parceiro'))}}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <!-- Corp de Modal-->
                            <div class="modal-body">
                        <form method="POST"  action="" enctype="multipart/form-data" id="formEditarColaborador">
                                <input type="hidden" id="route-update-colaborador" value="{{ route('colaborador.update', ':id') }}">
                                @csrf
                                @method('PUT')
                                <!-- IMAGEM NO TOPO, CENTRADA -->
                                <div class="text-center mb-3">
                                    <img id="preview-logo"
                                        src=""
                                        alt="Logo atual"
                                        style="max-width: 140px; border-radius: 8px;">
                                          {{-- <p id="logo-name" class="text-muted small"> </p> --}}
                                </div>
                                   <div class="row mb-3">
                                        <label for="edit-tipo" class="col-md-4 col-form-label text-md-end">{{ __('Tipo: ') }}</label>
                                        <div class="col-md-6">
                                            <select name="edit-tipo" id="edit-tipo"
                                            class="form-control
                                            @error('edit-tipo') is-invalid @enderror" required>
                                                <option value="">Selecione um tipo</option>
                                                @foreach($tipo_colaboradores as $tipo)
                                                    <option value="{{ $tipo->id }}"> {{ $tipo->id }} - {{ $tipo->tipo }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                     <div class="row mb-3">
                                     <label for="data-regiao-id" class="col-md-4 col-form-label text-md-end">{{ __('Região: ') }}</label>
                                        <div class="col-md-6">
                                            <select name="regiao_id" id="data-regiao-id" class="form-control @error('regiao') is-invalid @enderror" required>
                                                <option value="">Selecione uma região</option>
                                                @foreach($regioes as $regiao)
                                                    <option value="{{ $regiao->id }}"> {{ $regiao->cod_regiao }} - {{ $regiao->regiao }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="data-sector-id" class="col-md-4 col-form-label text-md-end">{{ __('Setor: ') }}</label>
                                            {{-- <input id="profil" type="text" class="form-control" name="profil"> --}}
                                        <div class="col-md-6">
                                            <select name="sector_id" id="data-sector-id" class="form-control  @error('sector') is-invalid @enderror" required>
                                                <option value="">Selecione um setor</option>
                                                @foreach($sectores as $sector)
                                                    <option value="{{ $sector->id }}">{{ $sector->cod_sector }} - {{ $sector->sector }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    {{-- NIF DE COLABORADOR --}}
                                    <div class="row mb-3">
                                        <label for="edit-nif" class="col-md-4 col-form-label text-md-end">{{ __('Contribuinte (NIF)') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit-nif" type="text" class="form-control @error('edit-nif') is-invalid @enderror"
                                            name="edit-nif" value="{{ old('edit-nif') }}"
                                             autocomplete="nif"
                                            placeholder="Numero de contribuinte..."
                                            plaautofocus>
                                            @error('edit-nif')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                       </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="edit-nome" class="col-md-4 col-form-label text-md-end">{{ __('Nome') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit-nome" type="text" class="form-control @error('edit-nome') is-invalid @enderror"
                                            name="edit-nome" value="{{ old('edit-nome') }}"
                                            required autocomplete="nome"
                                            placeholder="Sigla..."
                                            plaautofocus>
                                            @error('edit-nome')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                       </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="edit-denominacao" class="col-md-4 col-form-label text-md-end">{{ __('Denominação') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit-denominacao" type="text" class="form-control @error('edit-denominacao') is-invalid @enderror" name="edit-denominacao" value="{{ old('edit-denominacao') }}" required autocomplete="denominacao" autofocus>

                                            @error('edit-denominacao')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="edit-morada" class="col-md-4 col-form-label text-md-end">{{ __('Morada') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit-morada" type="text" class="form-control @error('edit-morada') is-invalid @enderror"
                                            name="edit-morada"
                                            value="{{ old('edit-morada') }}" required autocomplete="morada" autofocus>
                                            @error('edit-morada')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                <div class="row mb-3">
                                    <label for="edit-contacto" class="col-md-4 col-form-label text-md-end">{{ __('Contacto') }}</label>
                                    <div class="col-md-6">
                                        <input id="edit-contacto" type="text" class="form-control @error('edit-contacto') is-invalid @enderror"
                                        name="edit-contacto" value="{{ old('edit-contacto', '+245') }}"
                                        placeholder="9X XXX XX XX"
                                        value="{{ old('edit-contacto') }}"
                                        required>
                                        @error('edit-contacto')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                 <div class="row mb-3">
                                        <label for="edit-email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>
                                        <div class="col-md-6">
                                            <input id="edit-email" type="edit-email" class="form-control @error('edit-email') is-invalid @enderror"
                                            name="edit-email" value="{{ old('edit-email') }}" required autocomplete="edit-email">
                                            @error('edit-email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                             <div class="row mb-3">
                                    <label for="edit-logo" class="col-md-4 col-form-label text-md-end">{{ __('Logo: ') }}</label>
                                    <div class="col-md-6">
                                        <input id="edit-logo" type="file" class="form-control @error('edit-logo') is-invalid @enderror"
                                        name="edit-logo" value="{{ old('edit-logo') }}" autocomplete="edit-logo" autofocus>
                                            {{-- <input type="file" id="edit-logo"> --}}
                                            {{-- <img id="preview-logo" src="" alt="Logo" style="max-width: 150px;"> --}}
                                        <small class="text-muted text-small badge bg-light text-danger">
                                            Formato: JPG, JPEG, PNG - Máx: 2MB
                                        </small>


                                        @error('edit-logo')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            <div class="row mb-3">
                                <label for="edit-observacao" class="col-md-4 col-form-label text-md-end">{{ __('Observação: ') }}</label>
                                <div class="col-md-6">
                                    <input id="edit-observacao" type="text" class="form-control @error('edit-observacao') is-invalid @enderror" name="edit-observacao" value="{{ old('edit-observacao') }}" required autocomplete="observacao" autofocus>
                                    @error('edit-observacao')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" form="formEditarColaborador" class="btn btn-sm btn-outline-primary    rounded-pill">
                                    {{ __('Atualizar') }}
                                </button>
                            </div>
                        </form> <!-- Fim do form de edição de usuário -->
                        </div> {{-- Fim de Modal body --}}
                 </div>
            </div>
        </div>
    {{-- FIM DO MODAL EDITAR USUARIO --}}


    {{-- EXCLUIR USUARIO MODAL --}}
        <div class="modal" id="ExlcuirColaboradorModal" tabindex="-1" aria-labelledby="tituloExcluirCColaborador" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5 text-primary" id="tituloExcluirColaborador">
                            <i class="fas fa-trash-alt"></i>
                            {{-- <i class="fas fa-times"></i> --}}
                            {{ __('Excluir Dados deste Parceiro') }}
                        </h1>
                        <button type="button" class="btn-close btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-center m-0">
                            {{ __('Tem certeza que deseja excluir este Parceiro ?') }}
                        </p>
                           <div class=" text-center">
                                <p class="mb-1">
                                    <strong class="text-primary">{{ __('Nome :') }}</strong>
                                    <span id="delete-colaborador-name" class="text-danger fw-bold"></span>
                                {{-- <p class="mb-0">
                                    <strong class="text-primary">{{ __('Região : ') }}</strong>
                                    <span id="delete-colaborador-email" class="text-danger fw-bold"></span>
                                </p> --}}
                                 {{-- <p class="mb-0">
                                    <strong class="text-primary">Perfil:</strong>
                                    <span id="delete-colaborador-perfil" class="text-danger fw-bold" @disabled(true)></span>
                                </p> --}}
                            </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <form action="" id="formExcluirColaborador" method="POST" class="d-inline-block" onsubmit="">
                            <input type="hidden" id="route-delete-colaborador" value="{{ route('colaborador.destroy', ':id') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" id="btnConfirmDelete" class="btn btn-sm btn-outline-primary rounded-pill px-4">
                                {{-- <i class="fas fa-trash-alt me-2"></i> --}}
                                {{ __('Excluir') }}
                            </button>
                        </form>
                    </div>

                </div> {{-- Fim de Modal Content --}}
            </div> {{-- Fim de Modal Dialog --}}
        </div>  {{-- fim do modal excluir --}}
    {{-- FIM EXCLUIR USUARIO MODAL --}}

        {{-- SHOW PACERCEIRO MODAL --}}

        <div class="modal " id="modalShowColaboradorModal" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content shadow-lg border-0">
                        <!-- HEADER -->
                        <div class="modal-header bg-light text-primary ">
                            <h5 class="modal-title text-center fw-bold">
                                <i class="fa fa-book"></i> Detalhes do Colaborador
                            </h5>
                            <button type="button" class="btn-close btn-close-primary" data-bs-dismiss="modal"></button>
                        </div>

                        <!-- BODY -->
                        <div class="modal-body p-4">
                            <!-- LOGO NO TOPO E CENTRADO -->
                            {{-- <div class="text-center mb-4">
                                <img id="show-logo"
                                    class="img-fluid rounded shadow-sm border"
                                    style="max-height: 130px; object-fit: contain;">
                            </div> --}}
                                 <!-- IMAGEM NO TOPO, CENTRADA -->
                                <div class="text-center mb-3">
                                    <img id="preview-show-logo"
                                        src=""
                                        alt="Logo atual"
                                        style="max-width: 140px; border-radius: 8px;">
                                          {{-- <p id="logo-name" class="text-muted small"> </p> --}}
                                </div>

                                <hr>
                            {{-- <hr class="mb-4"> --}}
                              <div class="col-md-12 fw-bold">
                                    <label class="fw-bold text-secondary">Estado :  <span id="show-estado" class="text-primary"> </span></label>
                                    <label class="fw-bold text-secondary">Nif :  <span id="show-nif" class="text-primary"> </span></label>
                                    {{-- <div class=" bg-light" id="show-estado"></div> --}}
                                </div>



                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="fw-bold text-secondary">Região : </label>
                                    <div class="form-control bg-light" id="show-regiao"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="fw-bold text-secondary">Setor : </label>
                                    <div class="form-control bg-light" id="show-sector"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="fw-bold text-secondary">Tipo</label>
                                    <div class="form-control bg-light" id="show-tipo"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="fw-bold text-secondary">Sigla : </label>
                                    <div class="form-control bg-light" id="show-sigla"></div>
                                </div>



                                <div class="col-md-12">
                                    <label class="fw-bold text-secondary">Descrição : </label>
                                    <div class="form-control bg-light" id="show-denominacao"></div>
                                </div>


                                <div class="col-md-6">
                                    <label class="fw-bold text-secondary">Total Lojas : </label>
                                    <div class="form-control bg-light text-primary" id="show-total-lojas"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold text-secondary">Total Utilizadores : </label>
                                    <div class="form-control bg-light text-primary" id="show-total-users"></div>
                                </div>

                                <div class="col-md-12">
                                    <label class="fw-bold text-secondary">Morada : </label>
                                    <div class="form-control bg-light" id="show-morada"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="fw-bold text-secondary">Contacto : </label>
                                    <div class="form-control bg-light" id="show-contacto"></div>
                                </div>

                                <div class="col-md-6">
                                    <label class="fw-bold text-secondary">Email</label>
                                    <div class="form-control bg-light" id="show-email"></div>
                                </div>

                                <div class="col-md-12">
                                    <label class="fw-bold text-secondary">Observação</label>
                                    <div class="form-control bg-light" id="show-observacao"></div>
                                </div>



                            </div>
                        </div>

                        <!-- FOOTER -->
                        <div class="modal-footer">
                            <button class="btn btn-outline-primary rounded-pill" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle"></i> Fechar
                            </button>
                        </div>

                    </div>
                </div>
            </div>


  <div class="row justify-content-center ">
        <div class="col-md-12 col-xl-10">
            {{-- SE HOUVER ERRO RECARREGAR MODAL DE REGISTO --}}
            {{-- success message --}}
            @include('piquenas.success-message')
            @include('piquenas.error-message')

            <div class="card bg-white border-1 shadow-sm">
                <div class="card-header">
                    <i class="fas fa-handshake"></i>
                    {{ __('Parceiros') }}
                </div>
                <div class="card-body">
                    {{-- <div class="d-flex justify-content-end mb-3"> --}}
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-end ">
                                <!-- Botton de la modal d'ajout de Region-->
                                <button type="button" class="btn btn-sm btn-outline-primary mr-4 float-end rounded-pill"
                                    data-bs-toggle="modal"
                                    data-bs-target="#AdicionarColaboradorModal">
                                    <i class="fas fa-handshake"></i>
                                    <i class="fas fa-plus"></i>
                                    {{ __('Parceiro') }}
                                </button>
                                {{-- <a class="btn btn-sm btn-outline-secondary" href=""><i class="fas fa-print"></i> PDF </a> --}}
                            </div>
                        </div>
                        <div class="col-sm-12">
                               <h6 class="h6 font-weight-bold">Total <span class="text-primary font-weight-bold"> {{$tot}} </span> Parceiros  </h6>
                        </div>
                    </div>
                {{-- </div> --}}
                <div class="table-responsive">
                    <table id="t_colaborador" class="table table-bordered table-sm   table-hover border  table-striped">
                        <thead class="table-primary">
                            <tr >
                                <th  scope="col">{{ __('Nome') }}</th>
                                <th  scope="col" class="text-nowrap">{{ __('Descrição') }}</th>
                                 <th  scope="col">{{ __('E-mail') }}</th>
                                <th  scope="col">{{ __('Telefone') }}</th>
                                <th  scope="col">{{ __('Estado') }}</th>
                                <th  scope="col">{{ __('Tipo') }}</th>
                                <th  scope="col">{{ __('Lojas') }}</th>
                                <th  scope="col">{{ __('Usuários') }}</th>
                                <th   scope="col" class="text-center">{{ __('Ações') }}</th>
                            </tr>
                        </thead>
                     <tbody>
                            @forelse($colaboradors as $colaborador)
                                <tr>
                                    <td> {{ $colaborador->sigla }}</td>
                                    <td class="text-nowrap"> {{ $colaborador->denominacao }}</td>
                                     <td> {{ $colaborador->email }}</td>
                                    <td>{{ $colaborador->contacto }}</td>
                                    <td>{{ $colaborador->is_active ? 'Ativo' : 'Inativo' }}</td>
                                    <td> {{ $colaborador->tipo->tipo? $colaborador->tipo->tipo: 'N/A' }}</td>
                                    <td>{{ $colaborador->lojas->count() }}</td>
                                    <td> {{ $colaborador->users->count() }}
                                    <td class="d-flex justify-content-center align-items-center">

                                         <a href=" {{route('colaborador.check', $colaborador->id)}}"
                                            class="btn btn-sm rounded-pill
                                            {{ $colaborador->is_active ? 'text-danger' : 'text-success' }}"
                                            title="Ativar ou Desativar">
                                                <i class="fas fa-check"></i>
                                            </a>

                                          <a href="#"
                                            class="btn btn-sm me-2 text-primary btn-show-colaborador"
                                            data-show-id="{{ $colaborador->id }}"
                                            data-show-regiao="{{ $colaborador->regiao->regiao ? $colaborador->regiao->regiao : 'N/A' }}"
                                            data-show-sector="{{ $colaborador->sector->sector ? $colaborador->sector->sector : 'N/A'}}"
                                            data-show-sigla="{{ $colaborador->sigla }}"
                                            data-show-denominacao="{{ $colaborador->denominacao }}"
                                            data-show-nif="{{ $colaborador->nif }}"
                                            data-show-email="{{ $colaborador->email }}"
                                            data-show-contacto="{{ $colaborador->contacto }}"
                                            data-show-tipo="{{ $colaborador->tipo->tipo ? $colaborador->tipo->tipo : 'N/A' }}"
                                            data-show-estado="{{ $colaborador->is_active ? 'Ativo':'Inativo' }}"
                                            data-show-morada = " {{ $colaborador->morada }}";
                                            data-show-observacao ="{{ $colaborador->observacao }}"
                                            data-show-logo="{{ $colaborador->logo }}"
                                            data-show-lojas = " {{ $colaborador->lojas->count() }}"
                                            data-show-users = " {{ $colaborador->users->count() }}"
                                            data-bs-toggle="modal"
                                            title="Ver detalhes"
                                            data-bs-target="#modalShowColaboradorModal">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="#"
                                            class="btn btn-sm me-2 text-primary btn-edit-colaborador"
                                            data-id="{{ $colaborador->id }}"
                                            data-regiao-id =" {{ $colaborador->regiao_id}} "
                                            data-sector-id = "{{ $colaborador->sector_id}}"
                                            data-tipo="{{ $colaborador->tipo_id }}"
                                            data-sigla="{{ $colaborador->sigla }}"
                                            data-denominacao="{{ $colaborador->denominacao }}"
                                            data-email="{{ $colaborador->email }}"
                                            data-contacto="{{ $colaborador->contacto }}"
                                            data-morada="{{ $colaborador->morada }}"
                                            data-is-active="{{ $colaborador->is_active }}"
                                            data-logo = "{{ $colaborador->logo }}"
                                            data-nif = "{{ $colaborador->nif }}"
                                            data-observacao = "{{ $colaborador->observacao }}"
                                            data-bs-toggle="modal"
                                            title="Editar"
                                            data-bs-target="#EditarColaboradorModal">
                                        <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="#"
                                            data-id="{{ $colaborador->id }}"
                                            data-sigla="{{ $colaborador->sigla }}"
                                            data-denominacao="{{ $colaborador->denominacao }}"
                                            data-bs-toggle="modal"
                                            title="Apagar"
                                            data-bs-target="#ExlcuirColaboradorModal"
                                            class="btn btn-sm me-2 text-primary btn-sm btn-delete-colaborador">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                 @empty
                             @endforelse
                        </tbody>
                    </table>
                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-4">
                        {{ $colaboradors->links() }}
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
            var table = $('#t_colaborador').DataTable();

            $('#data-regiao').on('change', function(){
                let regiaoID = $(this).val();

                $('#data-sector').html(' <option value=""> A carregar... </option>');
                if(regiaoID){
                    $.ajax({
                        url: "{{ url('/get-sectores') }}/"+ regiaoID,
                        type: 'GET',
                        success: function(data){
                            console.log(data);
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
        });

        $('#data-regiao-id').on('change', function(){
                let regiaoID = $(this).val();
                $('#data-sector').html(' <option value=""> A carregar... </option>');
                if(regiaoID){
                    $.ajax({
                        url: "{{ url('/get-sectores') }}/"+ regiaoID,
                        type: 'GET',
                        success: function(data){
                            $('#data-sector-id').empty();
                            $('#data-sector-id').append('<option value = "" > Selecione um sector </option>')
                            $.each(data, function (key, sector){
                                // $('#data-sector').append('<option> value"' + sector.id +'">' + sector.sector + '</option>');
                                $('#data-sector-id').append('<option value="' + sector.id + '">' + sector.cod_sector + '-'+ sector.sector + '</option>');
                            });

                        }
                    });
                }else{
                    $('#data-sector').html('<option> value = ""> Selecione uma região primeiro </option>');
                }
            });

        // --- BOTÕES DE EDITAR ---
        document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btn-edit-colaborador');
            editButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const colaboradorId = this.getAttribute('data-id');
                    const colaboradorRegiaoId = this.getAttribute('data-regiao-id');
                    const colaboradorSectorId = this.getAttribute('data-sector-id');
                    const colaboradorTipo = this.getAttribute('data-tipo');
                    const colaboradorNome = this.getAttribute('data-sigla');
                    const colaboradorDenominacao = this.getAttribute('data-denominacao');
                    const colaboradorEmail = this.getAttribute('data-email');
                    const colaboradorContacto = this.getAttribute('data-contacto');
                    const colaboradorMorada = this.getAttribute('data-morada');
                    const colaboradorIsActive = this.getAttribute('data-is-active');
                    const colaboradorObservacao = this.getAttribute('data-observacao');
                    const colaboradorLogo = this.getAttribute('data-logo');
                    const colaboradorNif = this.getAttribute('data-nif')
                    // Preencher os campos do modal com os dados do usuário
                    document.getElementById('edit-nome').value = colaboradorNome;
                    document.getElementById('edit-email').value = colaboradorEmail;
                    document.getElementById('edit-contacto').value = colaboradorContacto;
                    document.getElementById('edit-denominacao').value = colaboradorDenominacao;
                    document.getElementById('edit-nif').value = colaboradorNif;
                    document.getElementById('edit-morada').value = colaboradorMorada;
                    document.getElementById('edit-observacao').value = colaboradorObservacao;
                    // document.getElementById('logo-name').textContent = colaboradorLogo;
                    document.getElementById('preview-logo').src =  "{{ asset('storage') }}/" + colaboradorLogo;
                    // document.getElementById('edit-is-active').checked = colaboradorIsActive === '1';
                    document.getElementById('edit-tipo').value = colaboradorTipo;
                    document.getElementById('data-regiao-id').value = colaboradorRegiaoId;
                    document.getElementById('data-sector-id').value = colaboradorSectorId;
                    // Construir rota correta
                    let route = document.getElementById('route-update-colaborador').value;
                    route = route.replace(':id', colaboradorId);
                    // Atualizar action do formulário
                    document.getElementById('formEditarColaborador').action = route;

                }); //Fim de botao click
            }); // Fim botao editButtons


         const deleteButtons = document.querySelectorAll('.btn-delete-colaborador');
             deleteButtons.forEach(button => {

                button.addEventListener('click', function() {
                    // Id usuario
                    const colaboradorId = this.getAttribute('data-id');
                    const colaboradorName = this.getAttribute('data-sigla');
                    document.getElementById('delete-colaborador-name').textContent = colaboradorName;
                    // document.getElementById('delete-colaborador-perfil').textContent = userPerfil || 'Sem Perfil';
                    let route = document.getElementById('route-delete-colaborador').value;
                    route = route.replace(':id', colaboradorId);
                    document.getElementById('formExcluirColaborador').action = route;

                });
        }); // FIM DE BUTTON DELETEE

        //
        const showButtons = document.querySelectorAll('.btn-show-colaborador');
        showButtons.forEach(button => {
            button.addEventListener('click', function() {

                const colaboradorLogo = this.getAttribute('data-show-logo');
                const colaboradorRegiao = this.getAttribute('data-show-regiao');
                const colaboradorSector = this.getAttribute('data-show-sector');
                const colaboradorTipo = this.getAttribute('data-show-tipo')
                const colaboradorEstado = this.getAttribute('data-show-estado')
                const colaboradorMorada = this.getAttribute('data-show-morada');
                const colaboradorTotalLojas = this.getAttribute('data-show-lojas');
                const colaboradorTotalUsers = this.getAttribute('data-show-users');
                const colaboradorNif = this.getAttribute('data-show-nif');
                document.getElementById('show-regiao').textContent = colaboradorRegiao;
                document.getElementById('show-sector').textContent = colaboradorSector;
                document.getElementById('show-tipo').textContent = colaboradorTipo;
                document.getElementById('show-morada').textContent = colaboradorMorada;
                document.getElementById('show-estado').textContent = colaboradorEstado;
                document.getElementById('show-sigla').textContent = this.dataset.showSigla;
                document.getElementById('show-denominacao').textContent = this.dataset.showDenominacao;
                document.getElementById('show-email').textContent = this.dataset.showEmail;
                document.getElementById('show-contacto').textContent = this.dataset.showContacto;
                document.getElementById('show-observacao').textContent = this.dataset.showObservacao;
                document.getElementById('show-total-users').textContent = colaboradorTotalUsers;
                document.getElementById('show-total-lojas').textContent = colaboradorTotalLojas;
                document.getElementById('show-nif').textContent = colaboradorNif;
                // LOGO
                // const logo = this.dataset.showLogo;
                document.getElementById('preview-show-logo').src = "{{ asset('storage') }}/" + colaboradorLogo;
            });
        });

        });
    </script>
@endsection
