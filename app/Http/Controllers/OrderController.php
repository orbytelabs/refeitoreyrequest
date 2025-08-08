<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Client;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    //
    public function index()
    {
        return view('backend.orders.index');
    }

    public function today()
    {
        return view('backend.orders.index', [
            'today' => true,
        ]);
    }

    public function create()
    {
        $clients = Client::all();
        $products = Product::where('is_active', 1)->get();
        return view('backend.orders.form', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        $order = $request->except(['items', '_token']);
        $items = $request->input('items', []);
        foreach ($items as &$item) {
            if (isset($item['price'])) {
                $item['price'] = (float) str_replace(',', '.', $item['price']);
            }
        }
        unset($item);
        $order = Order::create($order);
        $order->orderItems()->createMany($items);
        return redirect()->route('orders.show', $order);
    }

    public function edit(Order $order)
    {
        $order->load(['client', 'orderItems.product']);
        $clients = Client::all();
        $products = Product::where('is_active', 1)->get();
        return view('backend.orders.form', compact('order', 'clients', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        $dataOrder = $request->except(['items', '_token', '_method']);
        $items = $request->input('items', []);
        foreach ($items as &$item) {
            if (isset($item['price'])) {
                $item['price'] = (float) str_replace(',', '.', $item['price']);
            }
        }
        unset($item);
        $order->orderItems()->delete();
        $order->orderItems()->createMany($items);

        $order->update($dataOrder);
        return redirect()->route('orders.show', $order);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return json_encode(['message' => 'Pedido excluído com sucesso!']);
    }

    public function list()
    {
        $orders = Order::all();
        $orders->load(['client']);
        $table = [
            "draw" => request()->input('draw'),
            "recordsTotal" => count($orders),
            "recordsFiltered" => count($orders),
            'data' => $orders
        ];
        return $table;
    }

    public function listToday()
    {
        $today = now()->format('Y-m-d');
        $orders = Order::whereDate('created_at', $today)->get();
        $orders->load(['client']);
        $table = [
            "draw" => request()->input('draw'),
            "recordsTotal" => count($orders),
            "recordsFiltered" => count($orders),
            'data' => $orders
        ];
        return $table;
    }

    /**
     * Approve an order.
     *
     * @param  \App\Models\order  $order
     * @return \Illuminate\Http\JsonResponse
     */

    public function approve(Order $order)
    {
        $order->status = 2; // Assuming 2 is the status for approved orders
        $order->save();
        return response()->json(['message' => 'Pedido aprovado com sucesso!'], 200);
    }

    public function show(Order $order)
    {
        $order->load(['client', 'orderItems.product']);
        return view('backend.orders.show', compact('order'));
    }
}
