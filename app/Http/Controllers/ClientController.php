<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Requests;
use Illuminate\Http\Request;

class ClientController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        return view('backend.clients.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $input = $request->all();

        $input['status'] = isset($input['status']) ? $input['status'] : 0;

        $client = Client::create($input);

        return view("backend.clients.index");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Client  $employees
     * @return \Illuminate\Http\Response
     */
    public function list(Request $request)
    {

        $employees = Client::all();

        $table = [
            "draw" => $request->input('draw'),
            "recordsTotal" => count($employees),
            "recordsFiltered" => count($employees),
            'data' => $employees,
        ];

        return $table;
    }

    public function all()
    {
        return Client::all();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Client  $employees
     * @return \Illuminate\Http\Response
     */
    public function edit(Client $client)
    {

        return $client;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Client  $employees
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Client $client)
    {
        //

        $input = $request->all();
        $input['status'] = isset($input['status']) ? $input['status'] : 0;
        $client->update($input);

        return view("backend.clients.index");
    }

    public function showModel($request_code = null)
    {
        if ($request_code) {
            return Client::selectRaw('employee_name, employee_sector, id_employee')
                ->where('employee_code', $request_code)
                ->where('employee_status', 1)
                ->get()->first();
        } else {
            return FALSE;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Client  $employees
     * @return \Illuminate\Http\Response
     */
    public function destroy(Client $client)
    {

        return $client->delete();
    }

    public function findClient(Request $request)
    {


        $input = $request->all();
        $client = Client::where('employee_code', $input['id_employee'])->where('employee_status', 1)->first();

        return $client;
    }

    public function getClients(Request $request)
    {

        $search = $request->has('q') ? $request->q : '';

        $employees = Client::selectRaw("id_employee, employee_name, employee_status ")
            ->where('employee_status', 1)
            ->whereRaw('employee_name like "%' . $search . '%"')
            ->get();


        return $employees;
    }

    public function clientReportsPDF(Request $request)
    {

        $input = $request->all();
        $total = 0;

        if (isset($input['id_employee'])) {
            $client = Requests::selectRaw("requests.id_request,date_format(requests.created_at, '%d/%m/%Y  %H:%i:%s') as request_date_formated,date_format(requests.updated_at, '%d/%m/%Y  %H:%i:%s') as updated_date_formated, requests.request_status, requests.request_value, emp.employee_sector, emp.employee_code, emp.employee_name, tp.type_description")
                ->leftJoin('employees as emp', 'requests.id_employee', '=', 'emp.id_employee')
                ->leftJoin('types as tp', 'requests.id_type', '=', 'tp.id_type')
                ->whereIn('requests.request_status', [2, 3])
                ->where('emp.id_employee', $input['id_employee'])
                ->whereRaw("date_format(requests.request_date,'%Y-%m') =" . "'" . date('Y-m', strtotime($input['reports_month'])) . "'")
                ->get()
                ->toArray();

            $total = Requests::selectRaw('SUM(requests.request_value) as total')
                ->where('id_employee', $input['id_employee'])
                ->whereIn('requests.request_status', [2, 3])
                ->whereRaw("date_format(requests.request_date,'%Y-%m') =" . "'" . date('Y-m', strtotime($input['reports_month'])) . "'")
                ->first();
        } else {

            $client = Requests::selectRaw("requests.id_request,date_format(requests.created_at, '%d/%m/%Y  %H:%i:%s') as request_date_formated,date_format(requests.updated_at, '%d/%m/%Y  %H:%i:%s') as updated_date_formated, requests.request_status, requests.request_value,emp.id_employee, emp.employee_sector, emp.employee_code, emp.employee_name, tp.type_description")
                ->leftJoin('employees as emp', 'requests.id_employee', '=', 'emp.id_employee')
                ->leftJoin('types as tp', 'requests.id_type', '=', 'tp.id_type')
                ->whereIn('requests.request_status', [2, 3])
                ->where('emp.employee_code', $input['request_code'])
                ->get()
                ->toArray();

            if (isset($client[0]['id_employee'])) {
                $total = Requests::selectRaw('SUM(requests.request_value) as total')
                    ->where('id_employee', $client[0]['id_employee'])
                    ->whereIn('requests.request_status', [2, 3])
                    ->first();
            }
        }
        return  view('backend.requests.reportsEmployee', compact('client', 'total'));
    }

    public function monthReportsPDF(Request $request)
    {
        $input = $request->all();
        $requests = Requests::selectRaw("emp.employee_code,emp.employee_name,emp.employee_sector,COUNT(requests.request_value) as qtd, SUM(requests.request_value) as request_value")
            ->leftJoin('employees as emp', 'requests.id_employee', '=', 'emp.id_employee')
            ->leftJoin('types as tp', 'requests.id_type', '=', 'tp.id_type')
            ->whereIn('requests.request_status', [2, 3])
            ->whereRaw("date_format(requests.request_date,'%Y-%m') =" . "'" . date('Y-m', strtotime($input['reports_month'])) . "'")
            ->groupBy('emp.employee_code')
            ->groupBy('emp.employee_name')
            ->groupBy('emp.employee_sector')
            ->get()
            ->toArray();


        return  view('backend.requests.reportsMonth', compact('requests'));
    }

    public function requestsToDay(Request $request)
    {
        $input = $request->all();
        $requests = Requests::selectRaw("tp.type_description, COUNT(requests.request_value) as qtd, requests.is_dinner")
            ->leftJoin('types as tp', 'requests.id_type', '=', 'tp.id_type')
            ->where('requests.request_status', 1)
            ->whereRaw("date_format(requests.request_date,'%Y-%m-%d') =" . "'" . date('Y-m-d') . "'")
            ->groupBy('tp.type_description', 'is_dinner')
            ->orderBy('tp.type_description', 'DESC')
            ->get()
            ->toArray();

        // dd($requests);

        return  view('backend.requests.report_today', compact('requests'));
    }
}
