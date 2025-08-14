<?php

namespace App\Http\Controllers;

use App\Models\Requests;
use App\Models\Employees;
use App\Models\Types;
use App\Models\Sector;
use App\Models\Config;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Exception;

class RequestController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        // Pegar todos os produtos de refeições
        $types = [];
        $sectors = Sector::all();
        date_default_timezone_set('America/Sao_Paulo');

        // puxar os dados necessarios para retornar junta da tela de requisição
        $erro = 'Você não pode realizar solicitações agora';

        return view('frontend.request', compact('types', 'erro', 'sectors'));
    }
}
