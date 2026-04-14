@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-fw fa-tachometer-alt"></i>{{ __('Dashboard') }}</div>
                <div class="card-body  text-center">

                    <div class="row">
                        <!-- Coluna 1 -->
                        <div class="col-12 col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-dark border-0 py-3">
                                <h5 class="fw-bold mb-0 text-white"><i class="bi bi-search me-2"></i>Selecione Produtos </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-4">
                                    <label class="form-label text-muted small">Pesquisar por Nome ou Código de Barras</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fa-solid fa-bag-shopping"></i>
                                        </span>
                                        <input type="text" class="form-control bg-light border-start-0" placeholder="Ex: Produto Exemplo ou 789123...">
                                    </div>
                                </div>
                                <div class="row g-2 overflow-auto" style="max-height: 500px;">
                                    {{-- adicionar tabela de produtos aqui com dados dinâmicos --}}
                                       <div class="table-responsive">
                                        <table class="table table-hover table-sm table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">Produto</th>
                                                    <th scope="col">Preço</th>
                                                    <th scope="col">Ação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {{-- Exemplo de linha de produto --}}
                                                @foreach(range(1, 5) as $i)
                                                <tr>
                                                    <th scope="row">{{ $i }}</th>
                                                    <td>Produto Exemplo {{ $i }}</td>
                                                    <td>50 fcfa</td>
                                                    <td><button class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-plus "></i> Adicionar</button></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                    </div>

                                    {{-- Exemplo de Item de Produto --}}
                                    {{-- @foreach(range(1, 3) as $i) --}}
                                        {{-- <div class="col-6 col-sm-4 col-md-6 col-xl-4">
                                            <div class="card h-100 border-light hover-shadow shadow-sm cursor-pointer border-2" style="transition: 0.3s;">
                                                <div class="card-body text-center p-2">
                                                    <div class="bg-light rounded py-3 mb-2">
                                                        <i class="bi bi-box text-secondary fs-3"></i>
                                                    </div>
                                                    <h6 class="mb-1 text-truncate">Produto Exemplo {{ $i }}</h6>
                                                    <p class="text-success fw-bold mb-2">50,00 €</p>
                                                    <button class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-plus"></i> Adicionar</button>
                                                </div>
                                            </div>
                                        </div> --}}
                                    {{-- @endforeach --}}
                                    {{-- FIm for eaech --}}
                                </div> <!-- Fim de row -->
                            </div> <!-- Fim de card-body -->
                        </div><!-- Fim de card-body  Registar Vendar-->
                            </div>
                        </div>

                        <!-- Coluna 2 -->
                        <div class="col-12 col-md-6 mb-3">
                            <div class="p-3 border rounded">
                                 <div class="card shadow-sm border-0 h-100 bg-light">
                                    <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0 fw-bold">Produtos de Venda</h5>
                                        <span class="badge bg-primary"> cantagem Itens</span>
                                    </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="flex-grow-1 overflow-auto mb-3" style="max-height: 400px;">
                                        <ul class="list-group list-group-flush rounded shadow-sm">
                                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                                <div class="me-auto">
                                                    <h6 class="mb-0 fw-bold">Produto Exemplo 1</h6>
                                                    <small class="text-muted">Preço Unit: 50 fcfa</small>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <input type="number" class="form-control form-control-sm me-2" value="1" style="width: 60px;">
                                                    <button class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash"></i></button>
                                                </div>
                                            </li>
                                            {{-- Outros itens... --}}
                                        </ul>
                                    </div>
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Subtotal:</span>
                                            <span>500 fcfa</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Desconto:</span>
                                            <input type="text" class="form-control form-control-sm text-end" style="width: 80px;" placeholder="0.00">
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 fw-bold mb-0">TOTAL:</span>
                                            <span class="h3 fw-bold text-success mb-0">1400 fcfa</span>
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-outline-success btn-lg w-100 py-3 fw-bold rounded-pill shadow">
                                    <i class="bi bi-check2-circle me-2"></i> CONCLUIR VENDA
                                </button>
                                <button class="btn btn-link text-danger mt-2 w-100 btn-sm">Cancelar Venda</button>
                        </div>
                    </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-lg-5 col-md-6"> --}}
                          <!-- Coluna 1 -->

        </div>
        </div>
    </div>
</div>
@endsection
