@extends('layouts.app')
@section('content')
<div class="container text-white p-5">
    <div class="d-flex   align-items-center flex-column justify-content-center pt-4 my-3">
        {{-- <i class="fa fa-store-alt" ></i> --}}
         {{-- <i class="fas fa-store-alt me-2 text-danger" height="400" width="400" ></i> --}}

        <img  src="{{ asset('img/logo.png') }} " alt="logo" height="" width="300" class="img pt-2 rounded-pill">
         {{-- <h4 class="h4   text-white mb-0 font-weight-bold">SICOD</h4> --}}
         {{-- <h6 class="h6 text-uppercase mt-2 font-weight-bold small m-0 p-0">Sistema de Gestão de Eleitores </h6> --}}
         {{-- <h6 class="h6 text-warning mt-2 font-weight-bold small m-0 p-0 ">Se identifique, por favor...</h6> --}}
         <div class="col-md-12 col-lg-5">
                    @if(\Session::has('error'))
                        <div class="alert alert-warning text-center text-danger">
                            <p>{{ \Session::get('error')}}</p>
                        </div>
                    @endif
            </div>
            <form action="{{ route('login') }}" method="POST" class="col-md-12 col-lg-6 col-sm-12  mt-2 ">
            @csrf
                    <div class="form-group m-2 p-3 border rounded-pill border-primary" >
                        <input type="email" id="email" class="btn-md form-control  bg-white font-weight-bold rounded-pill
                            @error('email') is-invalid @enderror"
                            name="email"
                            placeholder="Seu e-mail..." value="{{ old('email') }}"
                            required autocomplete="email" autofocus/>
                            @error('email')
                                <span class="invalid-feedback alert-danger text-center " role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                    </div>
                            <div class="form-group m-2 p-3 border rounded-pill border-primary" >
                                <input id="password" type="password" class=" btn-md form-control  bg-white font-weight-bold rounded-pill
                                 @error('password') is-invalid @enderror"
                                        name="password" required autocomplete="current-password" placeholder="Seu codigo..." />
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                            <div class="form-group   p-1 text-center">
                                <button class="btn btn-primary  btn-lg rounded-pill font-weight-bold  " type="submit">
                                    <i class="fas fa-sign-in-alt"> </i> {{ __('Login') }} </button>
                            </div>

            </form>



    </div>
</div>
<style>
    body{

        /* background: linear-gradient(90deg, rgba(250,255,32,0.8) 10%, rgba(255,255,213,0) 100%, rgba(255,255,23,0.5) 100%); */

        /* background-color: #22a548; */
        /* background-color: rgb(8, 57, 59); */
        /* background-color:  #0c1a45; */
       /* background-color:  #0b4294;*/
        /*background-color:  #0a58ca;*/
        background-color:  #ffffff;

    }
</style>

@endsection
