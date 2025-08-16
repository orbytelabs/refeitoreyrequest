@extends('layouts.layout')
@push('css')
@endpush
@section('title')
    Visualização do Pedido
@endsection
@section('content')
<div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                    <div class="col-lg-12">
                            <div class="card">
                                    <div class="card-header">
                                        Visualização do Pedido - #{{$order->id}}
                                    </div>
                                    <div class="card-body card-block">
                                        <form id="form-create-config" method="post" class="form-horizontal">
                                            @csrf
                                            <div class="row form-group">
                                                <div class="col-6">
                                                    <label for="cc-payment" class="control-label mb-1">Cliente</label>
                                                    <select class="form-control" disabled>
                                                        <option value="{{$order->client->id}}">{{$order->client->name}}</option>
                                                    </select>
                                                </div>
                                                <div class="col-4">
                                                    <label for="cc-payment" class="control-label mb-1">Data do Pedido</label>
                                                    <input type="text" id="order_date" name="order_date"  value="{{ $order->created_at?->format('d/m/Y') }}" class="form-control" disabled>
                                                </div>
                                            </div>
                                            <div class="row form-group mt-5">
                                                <div class="col-12">
                                                    <table class="table table-striped">
                                                        <thead class="text-center">
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Produto</th>
                                                                <th>Quantidade</th>
                                                                <th>Valor Unitário</th>
                                                                <th>Total</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="text-center">
                                                            @foreach($order->orderItems as $key => $item)
                                                                <tr>
                                                                    <td>{{ $key + 1 }}</td>
                                                                    <td>
                                                                            <div class="mt-2 text-center">
                                                                                <img id="previewImageCreate" src="{{ asset($item?->product?->product_image) }}" alt="Prévia" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                                                                {{ $item?->product?->product_name?? 'Produto não identificado' }}
                                                                            </div>
                                                                    </td>
                                                                    <td>{{ $item->quantity }}</td>
                                                                    <td>R$ {{ number_format($item->price, 2, ',', '.') }}</td>
                                                                    <td>R$ {{ number_format($item->price * $item->quantity, 2, ',', '.') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <td colspan="4" class="text-right"><strong>Total Geral:</strong></td>
                                                                <td><strong>R$ {{ number_format($order->total_amount, 2, ',', '.') }}</strong></td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                    <div class="card-footer">
                                        <div class="row">
                                            <div class="col-12 d-flex justify-content-end">
                                                <a href="{{ route('orders.index') }}" type="button" class="btn btn-danger btn-sm mr-2">Voltar</a>
                                                @if ($order->status == 1)
                                                    <a href="{{ route('orders.edit', $order->id) }}" type="button" class="btn btn-warning btn-sm mr-2">Editar</a>
                                                    <a href="{{ route('orders.approve', $order->id) }}" type="button" class="btn btn-success btn-sm">Aprovar</a>
                                                @endif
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
    function createConfig(){
        $.ajax({
        url : "/refectory_config/store",
        type : 'post',
        data : $("#form-create-config").serialize(),
        beforeSend : function(){
            // chamar loading.
        }
        })
        .done(function(msg){
        // chamar função de acerto.
        successmsg("Configurações atualizada com sucesso!!!");
        })
        .fail(function(jqXHR, textStatus, msg){
        // chamar função de erro
        errormsg(jqXHR.responseJSON.message);
        });
    }
</script>
@endpush
