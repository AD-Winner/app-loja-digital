@extends('layouts.app') {{-- Layout simplificado sem sidebar complexa --}}

@section('content')
<div class="container-fluid py-3">
    <div class="row g-3">
        <div class="col-lg-7 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-search me-2"></i>Registrar Venda</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label text-muted small">Pesquisar por Nome ou Código de Barras</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-upc-scan"></i></span>
                            <input type="text" class="form-control bg-light border-start-0" placeholder="Ex: Sapato Social ou 789123...">
                        </div>
                    </div>
                    <div class="row g-2 overflow-auto" style="max-height: 500px;">
                        {{-- Exemplo de Item de Produto --}}
                        @foreach(range(1, 6) as $i)
                            <div class="col-6 col-sm-4 col-md-6 col-xl-4">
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
                            </div>
                        @endforeach
                    </div>
                </div> <!-- Fim de Card body de venda-->
            </div><!-- Fim de Card de venda-->
        </div>
        <div class="col-lg-5 col-md-6">
            <div class="card shadow-sm border-0 h-100 bg-light">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Carrinho de Venda</h5>
                    <span class="badge bg-primary">3 Itens</span>
                </div>

                <div class="card-body d-flex flex-column">
                    <div class="flex-grow-1 overflow-auto mb-3" style="max-height: 400px;">
                        <ul class="list-group list-group-flush rounded shadow-sm">
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div class="me-auto">
                                    <h6 class="mb-0 fw-bold">Sapato Social Preto</h6>
                                    <small class="text-muted">Preço Unit: 45,00 €</small>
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
                                <span>145,00 €</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Desconto:</span>
                                <input type="text" class="form-control form-control-sm text-end" style="width: 80px;" placeholder="0.00">
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 fw-bold mb-0">TOTAL:</span>
                                <span class="h3 fw-bold text-success mb-0">145,00 €</span>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-success btn-lg w-100 py-3 fw-bold shadow">
                        <i class="bi bi-check2-circle me-2"></i> CONCLUIR VENDA (F10)
                    </button>
                    <button class="btn btn-link text-danger mt-2 w-100 btn-sm">Cancelar Venda</button>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        border-color: #0d6efd !important;
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .cursor-pointer { cursor: pointer; }
    body { background-color: #f4f7f6; }
</style>
@endsection
