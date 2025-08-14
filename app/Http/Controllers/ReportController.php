<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //

    public function formClients()
    {
        return view('backend.reports.client-export');
    }

    public function clientsDo(Request $request)
    {
        $init = Carbon::createFromFormat('Y-m', $request->period)->startOfMonth();
        $end  = $init->copy()->endOfMonth();

        $orders = Order::where('client_id', $request->client_id)
            ->where('status', 2)
            ->whereBetween('created_at', [$init, $end])
            ->get();

        return view('backend.reports.client-report', compact('orders'));
    }
}
