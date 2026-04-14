@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    {{ __('Bem-vindo ') }}</div>

                <div class="card-body  text-center">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h1 class="h1 font-weight-bold "> Loja Digital </h1>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
