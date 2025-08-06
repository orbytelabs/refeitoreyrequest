<?php

namespace App\Http\Controllers;

use App\Models\order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    //
    public function index()
    {
        return view('backend.orders.index');
    }

    public function list()
    {
        $orders = order::all();
        $orders->load(['client']);
        $table = [
            "draw" => request()->input('draw'),
            "recordsTotal" => count($orders),
            "recordsFiltered" => count($orders),
            'data' => $orders
        ];
        return $table;
    }
}
