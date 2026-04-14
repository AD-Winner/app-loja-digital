@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center min-vh-100" style="background: url('{{ asset('images/bg-login.svg') }}') no-repeat center center / cover;">
    <div class="col-md-4 bg-white bg-opacity-75 rounded-4 shadow-lg p-4">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Loja Digital" width="90" class="mb-2">
            <h3 class="fw-bold text-primary">LOJA DIGITAL</h3>
            <small class="text-muted">Gestão Inteligente • Estoque • Vendas</small>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="input-group mb-3">
                <span class="input-group-text bg-primary text-white"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control form-control-lg" placeholder="Seu e-mail..." required>
            </div>
            <div class="input-group mb-4">
                <span class="input-group-text bg-primary text-white"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control form-control-lg" placeholder="Seu código..." required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill">
                <i class="bi bi-box-arrow-in-right me-2"></i> Iniciar Sessão
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="#" class="text-muted small">Política de Privacidade</a> •
            <a href="#" class="text-muted small">Termos de Uso</a>
        </div>
    </div>
</div>
@endsection
