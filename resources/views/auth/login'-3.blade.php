@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100 bg-light">
    <div class="col-md-4">
        <div class="card shadow-lg rounded-4 border-0">
            <div class="card-body p-4 text-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Loja Digital" width="80" class="mb-3">
                <h3 class="fw-bold text-primary mb-0">LOJA DIGITAL</h3>
                <small class="text-muted">Gestão Inteligente • Estoque • Vendas</small>

                <form method="POST" action="{{ route('login') }}" class="mt-4">
                    @csrf
                    <div class="mb-3 text-start">
                        <label class="form-label fw-semibold">Seu e-mail</label>
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="exemplo@dominio.com" required>
                    </div>
                    <div class="mb-4 text-start">
                        <label class="form-label fw-semibold">Seu código</label>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Digite seu código" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Iniciar Sessão
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
