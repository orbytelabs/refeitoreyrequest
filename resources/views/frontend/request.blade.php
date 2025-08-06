@extends('layouts.auth.layout')
@section('title')
Solicitação
@endsection
@section('content')

<body class="animsition">
    <div class="page-wrapper">
        <div class="page-content--bge5">
            <div class="container">
                <div class="login-wrap">
                    <div class="login-content">
                        <div class="login-logo">
                            <a href="#">
                                <img src="{{url ('images/icon/logo-hospital.png')}}" alt="HCMR">
                            </a>
                        </div>
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li> {{$error}} </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger" role="alert">
                                        <p>{{ session('error') }}</p><br />
                                    </div>
                                @endif
                                @if(session('warning'))
                                    <div class="alert alert-warning" role="alert">
                                        <p>{{ session('warning') }}</p>
                                    </div>
                                @endif

                        <div class="login-form">
                            @csrf
                            <div class="form-group">
                                <label>Solicitar lanche</label>
                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                    </div>
                                    <input type="text" id="name" name="name" placeholder="Nome e Sobrenome" class="form-control">
                                </div>
                            </div>
                                <button class="au-btn au-btn--block au-btn--green m-b-20" href="#" class="btn btn-secondary mb-1" onclick="openModalRequest()">Iniciar pedido</button>
                            <div class="register-link">
                                {{-- <div class="social-login-content">
                                    <div class="social-button">
                                        <a class="au-btn au-btn--block au-btn--blue m-b-20"  href="{{route('refectory_request.extract')}}">Ver Extrato</a>
                                    </div>
                                </div> --}}
                                <br>
                                <p>
                                    Cancelar pedido?
                                    <a href="{{route('refectory_request.cancel_form')}}">clique aqui</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>


        $('#form-model-request').submit(function(){

            $('#btn-submit').attr('disabled', 'disabled');
        });


    </script>
@endpush
