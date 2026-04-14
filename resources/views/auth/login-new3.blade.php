@extends('layouts.app')

@section('content')
<div class="container-fluid d-flex justify-content-center align-items-center min-vh-100 bg-light">
    <div class="row justify-content-center align-items-center w-100">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 p-4">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo-loja-digital.png') }}" alt="Logo Loja Digital" width="90" class="mb-2">
                    <h3 class="fw-bold text-primary mb-0">LOJA DIGITAL</h3>
                    <small class="text-muted">Gestão Inteligente · Estoque · Vendas</small>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-primary text-white border-0">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" class="form-control form-control-lg border-0 shadow-sm"
                               placeholder="Seu e-mail..." required>
                    </div>

                    <div class="input-group mb-4">
                        <span class="input-group-text bg-primary text-white border-0">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control form-control-lg border-0 shadow-sm"
                               placeholder="Seu código..." required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Iniciar Sessão
                    </button>
                </form>
                <div class="text-center mt-3">
                    <a href="#" class="text-muted small me-2">Política de Privacidade</a>
                    <a href="#" class="text-muted small">Termos de Uso</a>
                </div>
            </div>
        </div>

        <!-- Ilustração lateral -->
        <div class="col-md-5 d-none d-md-block text-center">
            <img src="{{ asset('images/cart-illustration.png') }}" alt="Carrinho Loja Digital"
                 class="img-fluid" style="max-width: 380px;">
        </div>
    </div>
</div>
@endsection
