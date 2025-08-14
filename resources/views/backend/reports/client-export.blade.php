@extends('layouts.layout')
@section('title')
  Relatório de solicitações atendidas por funcionário
@endsection
@push('css')
@endpush
@section('content')
  <!-- Column -->
<div class="main-content">
  <div class="section__content section__content--p30">
    <div class="container-fluid">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">Relatorio mensal por cliente</div>
            <div class="card-body">
              <div class="card-title">
                  <h3 class="text-center title-2">Configurar relatório</h3>
              </div>
              <hr>
                <form class="form-horizontal" id="form_reports_employees" method="post" action="{{route('reports.clients.do')}}" role="form">
                  @csrf
                <div class="col-lg-12">
                    <div class="card">
                            <div class="card-body card-block">
                                <div class="row">
                                    <div class="form-group col col-md-8">
                                        <label for="start">Nome do cliente:</label>
                                        <select
                                        id="select-client_id"
                                        name="client_id"
                                        class="form-control select2"
                                        required
                                        class="form-control select2-single select2-hidden-accessible h-100" tabindex="-1" aria-hidden="true"
                                        data-validation-required-message="Esse campo é obrigatório">
                                        </select>
                                    </div>
                                    <div class="form-group col col-md-4">
                                        <label for="start">Mês:</label>
                                        <input  type="month" id="period" name="period"  class="form-control" value="{{ Carbon\Carbon::now()->format('Y-m') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit"  class="btn btn-primary font-medium">
                                    <i class="fa  fa-search"></i> Procurar
                                </button>
                            </div>
                        </div>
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

     $(function(){

      $("#select-client_id").select2({
        placeholder: 'Selecine um funcionario',
        ajax: {
          url: '{{route("clients.all")}}',
          type: 'get',
          dataType: 'json',
          delay: 250,
          processResults: function (data) {
            return {
              results: $.map(data, function(obj) {
                return { id: obj.id, text: obj.name };
              })
            };
          },
          cache: true
        }
      });
    });



</script>

@endpush
