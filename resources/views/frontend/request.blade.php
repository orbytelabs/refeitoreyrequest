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
                                 @if(session('success'))
                                    <div class="alert alert-success" role="alert">
                                        <p>{{ session('success') }}</p>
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
                                <button class="au-btn au-btn--block au-btn--green m-b-20" href="/orders/createForClient" class="btn btn-secondary mb-1">Iniciar pedido</button>
                            {{-- <div class="register-link">
                                <p>
                                    Cancelar pedido?
                                    <a href="{{route('refectory_request.cancel_form')}}">clique aqui</a>
                                </p>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $('#name').focus();
    $('#name').on('input', function() {
        this.value = this.value.toUpperCase();
    });
    $('.au-btn').on('click', function(e) {
        e.preventDefault();
        var name = $('#name').val().trim();
        if (name === '') {
            alert('Por favor, preencha o campo Nome e Sobrenome.');
            return;
        }
        var url = $(this).attr('href') + '/' + encodeURIComponent(name);
        window.location.href = url;
    });


</script>
@endpush
