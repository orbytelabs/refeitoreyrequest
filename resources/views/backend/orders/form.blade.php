<!-- Layout de Pedido com Adição Direta de Produtos -->
@extends('layouts.layout')
@section('title', request()->routeIs('orders.create') ? 'Novo Pedido' : 'Editar Pedido')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 font-weight-bold">
        {{ request()->routeIs('orders.create') ? 'Novo Pedido' : 'Editar Pedido #' . $order->id }}
    </h3>

        @if (request()->routeIs('orders.create')) <form method="POST" action="{{ route('orders.store') }}" id="order-form"> @else <form method="POST" action="{{ route('orders.update', $order->id) }}" id="order-form"> @method("PUT") @endif
        @csrf

        <div class="card mb-4">
            <div class="card-body">
                <div class="form-group">
                    <label for="client_id">Cliente</label>
                    <select name="client_id" id="client_id" class="form-control" required {{ request()->routeIs('orders.create') ? '' : 'disabled' }}>
                        <option value="">Selecione um cliente</option>
                        @foreach ($clients as $c)
                            <option value="{{ $c->id }}" {{ (!request()->routeIs('orders.create') && $order->client_id == $c->id) ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mt-3">
                    <label for="date">Data do Pedido</label>
                    <input type="date" id="date" name="date" class="form-control" value="{{ !request()->routeIs('orders.create') ? $order->date->format('Y-m-d') : Carbon\Carbon::now()->format('Y-m-d') }}" {{ request()->routeIs('orders.create') ? '' : 'disabled' }} required>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Itens do Pedido</strong>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addProductRow()">+ Adicionar Produto</button>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0" id="items-table">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 5%">#</th>
                            <th>Produto</th>
                            <th style="width: 15%">Qtd</th>
                            <th style="width: 20%">Unitário</th>
                            <th style="width: 20%">Total</th>
                            <th style="width: 5%"></th>
                        </tr>
                    </thead>
                    <tbody id="items-body">
                        @if (!empty($order) && $order->orderItems && $order->orderItems->count())
                            @foreach ($order->orderItems as $idx => $item)
                                <tr class="text-center" data-index="{{ $idx }}">
                                    <td class="align-middle text-center">{{ $idx + 1 }}</td>
                                    <td>
                                        <select name="items[{{ $idx }}][product_id]" class="form-control form-control-sm product-select" onchange="updatePrice(this)">
                                            <option value="">Selecione...</option>
                                            @foreach ($products as $p)
                                                <option value="{{ $p->id }}" data-price="{{ $p->product_price }}" {{ (int) $item->product_id === (int) $p->id ? 'selected' : '' }}>
                                                    {{ $p->product_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="items[{{ $idx }}][id]" value="{{ $item->id }}">
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $idx }}][quantity]" class="form-control form-control-sm text-center qty-input" value="{{ (int) ($item->quantity ?? 1) }}" min="1" onchange="recalculateTotal()">
                                    </td>
                                    <td>
                                        <input type="text" name="items[{{ $idx }}][price]" class="form-control form-control-sm text-center price-input" value="{{ number_format((float) ($item->price ?? $item->unit_price ?? 0), 2, ',', '') }}" readonly>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="line-total">R$ {{ number_format(((float) ($item->quantity ?? 0)) * ((float) ($item->price ?? $item->unit_price ?? 0)), 2, ',', '.') }}</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">&times;</button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        @if (empty($order) || !$order->orderItems || $order->orderItems->count() === 0)
                        <tr class="text-center text-muted" id="empty-row">
                            <td colspan="6">Nenhum produto adicionado.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-right">
                <strong>Total: <span id="order-total">R$ 0,00</span></strong>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Voltar</a>
            <button type="submit" class="btn btn-success">Salvar Pedido</button>
        </div>
    </form>
</div>

<script>
let productIndex = {{ (!empty($order) && $order->orderItems) ? $order->orderItems->count() : 0 }};
const products = @json($products);

function addProductRow(data = {}) {
    const tableBody = document.getElementById('items-body');
    const emptyRow = document.getElementById('empty-row');
    if (emptyRow) emptyRow.remove();

    const row = document.createElement('tr');
    row.setAttribute('data-index', productIndex);

    const options = products.map(p => `<option value="${p.id}" data-price="${p.product_price}">${p.product_name}</option>`).join('');

    row.innerHTML = `
        <td class="align-middle text-center">${productIndex + 1}</td>
        <td>
            <select name="items[${productIndex}][product_id]" class="form-control form-control-sm product-select" onchange="updatePrice(this)">
                <option value="">Selecione...</option>
                ${options}
            </select>
        </td>
        <td>
            <input type="number" name="items[${productIndex}][quantity]" class="form-control form-control-sm text-center qty-input" value="1" min="1" onchange="recalculateTotal()">
        </td>
        <td>
            <input type="text" name="items[${productIndex}][price]" class="form-control form-control-sm text-center price-input" readonly>
        </td>
        <td class="align-middle text-center"><span class="line-total">R$ 0,00</span></td>
        <td class="align-middle text-center">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">&times;</button>
        </td>
    `;

    tableBody.appendChild(row);
    productIndex++;
}

function updatePrice(selectEl) {
    const option = selectEl.options[selectEl.selectedIndex];
    const price = parseFloat(option.getAttribute('data-price')) || 0;
    const row = selectEl.closest('tr');
    const priceInput = row.querySelector('.price-input');
    priceInput.value = price.toFixed(2).replace('.', ',');
    recalculateTotal();
}

function removeRow(btn) {
    const row = btn.closest('tr');
    row.remove();
    const rows = document.querySelectorAll('#items-body tr');
    if (rows.length === 0) {
        document.getElementById('items-body').innerHTML = '<tr id="empty-row" class="text-center text-muted"><td colspan="6">Nenhum produto adicionado.</td></tr>';
    }
    recalculateTotal();
}

function recalculateTotal() {
    let total = 0;
    document.querySelectorAll('#items-body tr').forEach(row => {
        const qty = parseFloat(row.querySelector('.qty-input')?.value || 0);
        const priceText = row.querySelector('.price-input')?.value.replace(',', '.');
        const price = parseFloat(priceText || 0);
        const lineTotal = qty * price;
        const totalCell = row.querySelector('.line-total');
        if (totalCell) totalCell.textContent = 'R$ ' + lineTotal.toFixed(2).replace('.', ',');
        total += lineTotal;
    });
    document.getElementById('order-total').textContent = 'R$ ' + total.toFixed(2).replace('.', ',');
}
</script>
@endsection
