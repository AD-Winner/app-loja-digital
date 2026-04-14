@extends('layouts.app')

@section('content')
<div class="container-fluid d-flex justify-content-center align-items-center min-vh-100 bg-light">
    <div class="col-md-4 text-center">
        <div class="mb-4">
            {{-- <img src="{{ asset('img/logo.png') }}" alt="Logo Loja Digital" width="200"> --}}
            <h2 class="fw-bold text-primary mt-2">LOJA DIGITAL</h2>
            <p class="text-muted">Gestão Inteligente • Estoque • Vendas</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="p-4 bg-white rounded-4 shadow-sm">
            @csrf
            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="email" placeholder="Seu e-mail" required>
                <label for="email"><i class="bi bi-envelope me-2"></i>Seu e-mail</label>
            </div>
            <div class="form-floating mb-4">
                <input type="password" name="password" class="form-control" id="password" placeholder="Seu código" required>
                <label for="password"><i class="bi bi-lock me-2"></i>Seu código</label>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill">
                <i class="bi bi-box-arrow-in-right me-2"></i> Iniciar Sessão
            </button>
        </form>
    </div>
</div>
@endsection
