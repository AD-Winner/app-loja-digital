@extends('layouts.app') {{-- Assumindo que você tem um layout base --}}

@section('content')
{{-- <div class="container-fluid px-4"> --}}
    <div class="container">

        {{-- <div class="container "> --}}
    {{-- <div class="modal fade" id="AdicionarColaboradorModal" tabindex="-1" role="dialog" aria-labelledby="AdicionarColaboradorModalLongTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <!--Titre de modal-->
                    <h6 class="h6 modal-title fs-5 font-weight-bold text-primary" id="AdicionarColaboradorModalLongTitle">
                       <i class="fas fa-plus"></i>
                        <i class="fas fa-store-alt me-2"></i>
                        Adicionar Loja
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" >

                    </button>
                </div>
               <!-- Corp de Modal-->
               <div class="modal-body"> </div>
            </div>
        </div> --}}

    <div class="d-flex justify-content-between align-items-center py-4 border-bottom mb-4 bg-white rounded shadow-sm px-3">
        <div class="d-flex align-items-center">
            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                <i class="bi bi-box-seam fs-5"></i>
            </div>
            <h1 class="h3 mb-0 text-success fw-bold">CONTROLE GERAL DE COMÉRCIO</h1>
        </div>
        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle d-flex align-items-center" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <span class="fw-bold d-block text-start">ANONIMO</span>
                    <small class="text-muted d-block text-start">Desenvolvedor</small>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                <li><a class="dropdown-menu-item" href="#"><i class="bi bi-gear me-2"></i>Configurações</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-menu-item text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i>Sair</a></li>
            </ul>
        </div>
    </div>


    <div class="row g-4">
        <div class="col-xl-4 col-md-5">

            <div class="card shadow-sm border-0 mb-4 bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-subtitle mb-2 opacity-75">Valor Total do Estoque</h6>
                            <h2 class="card-title mb-0 fw-bold">2 560 000,00 €</h2>
                        </div>
                        <i class="bi bi-currency-euro fs-1 opacity-50"></i>
                    </div>
                    <div class="mt-3 fs-7 opacity-75">Atualizado agora</div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark">Estoque Disponível</h5>
                    <button class="btn btn-outline-success btn-sm">
                        <i class="bi bi-download me-1"></i> Export
                    </button>
                </div>
                <div class="card-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" placeholder="Procurar produto...">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-striped-columns align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th class="text-end">Compras</th>
                                    <th class="text-end">Vendas</th>
                                    <th class="text-end fw-bold text-success">Estoque</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Loop real viria aqui: @foreach ($estoque as $item) --}}
                                <tr>
                                    <td>Prod1</td>
                                    <td class="text-end">20</td>
                                    <td class="text-end">5</td>
                                    <td class="text-end fw-bold text-success">15</td>
                                </tr>
                                <tr>
                                    <td>Prod2</td>
                                    <td class="text-end">40</td>
                                    <td class="text-end">2</td>
                                    <td class="text-end fw-bold text-success">38</td>
                                </tr>
                                <tr>
                                    <td>Prod3</td>
                                    <td class="text-end">10</td>
                                    <td class="text-end">4</td>
                                    <td class="text-end fw-bold text-success">6</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-md-7">

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="row align-items-center g-3">
                        <div class="col-md-5 d-flex align-items-center justify-content-between">
                            <h5 class="card-title mb-0 fw-bold text-dark">Registro de Transações</h5>
                            <button class="btn btn-success">
                                <i class="bi bi-plus-lg me-1"></i> Novo Registro
                            </button>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block text-muted small mb-1">Tipo de Transação</label>
                            <div class="btn-group w-100" role="group" aria-label="Filtro Tipo">
                                <input type="radio" class="btn-check" name="tipoFiltro" id="btn_compra" autocomplete="off">
                                <label class="btn btn-outline-success btn-sm" for="btn_compra"><i class="bi bi-cart-plus me-1"></i>Compra</label>

                                <input type="radio" class="btn-check" name="tipoFiltro" id="btn_venda" autocomplete="off">
                                <label class="btn btn-outline-danger btn-sm" for="btn_venda"><i class="bi bi-cart-dash me-1"></i>Venda</label>

                                <input type="radio" class="btn-check" name="tipoFiltro" id="btn_todas" autocomplete="off" checked>
                                <label class="btn btn-outline-secondary btn-sm" for="btn_todas">Todas</label>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label for="filtroData" class="form-label text-muted small mb-1">Filtrar por Data</label>
                            <input type="date" class="form-control form-control-sm" id="filtroData" value="2026-01-25">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0 text-muted">Histórico Recente</h6>
                    <div class="d-flex align-items-center text-muted small">
                        <span>Total Transações: <strong class="text-dark">6</strong></span>
                        <span class="mx-3">|</span>
                        <span>Total Geral: <strong class="text-dark">3 003 000,00 €</strong></span>
                        <button class="btn btn-link btn-sm text-success p-0 ms-3"><i class="bi bi-download"></i> Export</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light text-uppercase fs-7 text-muted">
                                <tr>
                                    <th class="ps-4">Produto</th>
                                    <th class="text-end">Qtd</th>
                                    <th>Tipo</th>
                                    <th class="text-end">Preço Unit. (PU)</th>
                                    <th>Data</th>
                                    <th class="text-end pe-4">Total</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Exemplo de Compra --}}
                                <tr>
                                    <td class="ps-4 fw-bold">Prod1</td>
                                    <td class="text-end">20</td>
                                    <td><span class="badge bg-success-subtle text-success rounded-pill">Compra</span></td>
                                    <td class="text-end">5 000</td>
                                    <td>18/11/2024</td>
                                    <td class="text-end fw-bold pe-4">100 000</td>
                                    <td>
                                        <button class="btn btn-sm btn-light text-primary p-1"><i class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-sm btn-light text-danger p-1"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                {{-- Exemplo de Venda --}}
                                <tr>
                                    <td class="ps-4 fw-bold">Prod2</td>
                                    <td class="text-end">2</td>
                                    <td><span class="badge bg-danger-subtle text-danger rounded-pill">Venda</span></td>
                                    <td class="text-end">85 000</td>
                                    <td>18/11/2024</td>
                                    <td class="text-end fw-bold pe-4">170 000</td>
                                    <td>
                                        <button class="btn btn-sm btn-light text-primary p-1"><i class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-sm btn-light text-danger p-1"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                {{-- ... mais linhas ... --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center text-muted py-4 mt-5 border-top fs-7">
        © 2026 - Gestão Comercial Pro v1.0 | Migrado de Excel VBA
    </footer>
</div>

{{-- Estilos Inline Apenas para este exemplo --}}
<style>
    /* Bootstrap 5 Utility classes extras e ajustes de tamanho */
    .fs-7 { font-size: 0.85rem; }

    /* Cores de badge sutis (subtle) - Se o seu Bootstrap for < 5.3, use classes customizadas */
    .bg-success-subtle { background-color: #d1e7dd; }
    .bg-danger-subtle { background-color: #f8d7da; }

    /* Ajuste para input de busca */
    .input-group-text { border-color: #dee2e6; }
    .form-control:focus { border-color: #198754; box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25); }

    /* Tabela */
    .table > :not(caption) > * > * { padding: 0.75rem 0.5rem; }
    .table-sm > :not(caption) > * > * { padding: 0.3rem 0.5rem; }
</style>

{{-- Incluir Bootstrap Icons (necessário para os ícones funcionarem) --}}
{{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css"> --}}
@endsection
