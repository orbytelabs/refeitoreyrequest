@extends('layouts.auth.layout')
@section('title')
Solicitação
@endsection
@section('content')

<body class="animsition">
    <div class="page-wrapper">
        <div class="page-content--bge5">
            <div class="container">
                <div class="">
                    <div class="login-content">
                        {{-- <div class="login-logo">
                            <a href="#">
                                <img src="{{url ('images/icon/logo-hospital.png')}}" alt="HCMR">
                            </a>
                        </div> --}}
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

                        {{-- Produtos --}}
                        @isset($products)
                        <div class="mb-3">
                            <h5 class="mb-3">Selecione os produtos</h5>
                            <div class="row g-3" id="products-grid">
                                @forelse($products as $product)
                                    <div class="col-4 col-sm-6 col-md-3 col-lg-2">
                                        <div class="card h-100 shadow-sm product-card" data-product-id="{{ $product->id }}" data-price="{{ number_format((float)($product->product_price ?? 0), 2, '.', '') }}">
                                            <div class="card-img-top d-flex justify-content-center align-items-center" style="height:160px; background:#fafafa;">
                                                    <img src="{{ asset($product->product_image) }}" alt="{{ $product->product_name ?? 'Produto' }}" style="max-height:150px; max-width:100%; object-fit:contain;">
                                            </div>
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="card-title mb-1 text-center" title="{{ $product->product_name ?? 'Produto' }}">{{ $product->product_name ?? 'Produto' }}</h6>
                                                <div class="text-muted mb-2 text-center"><strong class="product-price" data-raw="{{ (float)($product->product_price ?? 0) }}">R$ {{ number_format((float)($product->product_price ?? 0), 2, ',', '.') }}</strong></div>
                                                <div class="d-flex align-items-center mt-auto">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm qty-minus" aria-label="Diminuir">−</button>
                                                    <input type="number" class="form-control form-control-sm mx-2 text-center qty-input" min="0" value="0" inputmode="numeric" style="max-width:70px;">
                                                    <button type="button" class="btn btn-primary btn-sm qty-plus" aria-label="Aumentar">+</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12"><div class="alert alert-info">Nenhum produto disponível.</div></div>
                                @endforelse
                            </div>
                        </div>
                        @endisset

                        {{-- Resumo / Total --}}
                        <div class="border rounded p-3 bg-light mb-3" id="order-summary">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small text-muted">Itens selecionados</div>
                                    <div id="summary-items" class="fw-semibold">0</div>
                                </div>
                                <div class="text-end">
                                    <div class="small text-muted">Total</div>
                                    <div id="summary-total" class="fs-5 fw-bold">R$ 0,00</div>
                                </div>
                            </div>
                        </div>

                        {{-- Formulário para salvar pedido --}}
                        <form action="{{ route('orders.storeForClient') }}" method="POST" id="order-form" class="text-center mt-3">
                            @csrf
                            <input type="hidden" name="client_id" value="{{ $client->id ?? '' }}">
                            <input type="hidden" name="items[]" id="order_items">
                            <input type="data" name="data" value="{{ now()->format('Y-m-d') }}" hidden>

                            <button type="submit" class="btn btn-success btn-lg">
                                Salvar Pedido
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function($){
        'use strict';

        function formatBRL(n){
            var v = Number(n) || 0;
            return v.toLocaleString('pt-BR', {style:'currency', currency:'BRL'});
        }

        function updateOrderSummary() {
            var total = 0;
            var itemCount = 0;
            var orderItems = [];

            $('.product-card').each(function() {
                var $card = $(this);
                var qty = parseInt($card.find('.qty-input').val(), 10) || 0;
                var price = parseFloat($card.data('price')) || 0;
                var productId = String($card.data('product-id'));

                if (qty > 0) {
                    total += qty * price;
                    itemCount += qty;
                    orderItems.push({ id: productId, qty: qty });
                }
            });

            $('#summary-total').text(formatBRL(total));
            $('#summary-items').text(itemCount);
            // Remove existing hidden inputs for items[]
            $('#order-form').find('input[name^="items["]').remove();
            // Append a hidden input for each item
            orderItems.forEach(function(item){
                $('#order-form').append('<input type="hidden" name="items['+item.id+']" value="'+item.qty+'">');
            });
        }

        $(function(){
            // Atualiza o resumo ao alterar a quantidade manualmente (delegado)
            $('#products-grid').on('input', '.qty-input', function(){
                var $input = $(this);
                var val = parseInt($input.val(), 10) || 0;
                if (val < 0) val = 0;
                $input.val(val);
                updateOrderSummary();
            });

            // Botão + (delegado)
            $('#products-grid').on('click', '.qty-plus', function(){
                var $input = $(this).siblings('.qty-input');
                var qty = parseInt($input.val(), 10) || 0;
                $input.val(qty + 1);
                updateOrderSummary();
            });

            // Botão − (delegado)
            $('#products-grid').on('click', '.qty-minus', function(){
                var $input = $(this).siblings('.qty-input');
                var qty = parseInt($input.val(), 10) || 0;
                if (qty > 0) $input.val(qty - 1);
                updateOrderSummary();
            });

            // Recalcula no carregamento
            updateOrderSummary();
        });
    })(jQuery);
</script>
@endpush
