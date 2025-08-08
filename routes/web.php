<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*RequestControllerrefectory_employee/showModel
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Auth::routes(["verify" => true]);


Route::get("/",                                                                                 ["as" => "refectory_request.index",   "uses" => "RequestController@index"]);
Route::get("/cancel",                                                                           ["as" => "refectory_request.cancel_form",   "uses" => "RequestController@cancelForm"]);
Route::get("/extract",                                                                          ["as" => "refectory_request.extract",   "uses" => "RequestController@extract"]);
Route::get("refectory_employee/showModel/{request_code}",                                       ["as" => "refectory_employee.showModel", "uses" => "ClientController@showModel"]);
Route::post("refectory_request/store",                                                          ["as" => "refectory_request.store",   "uses" => "RequestController@store"]);
Route::post("refectory_request/cancelRequest",                                                  ["as" => "refectory_request.cancelRequest",   "uses" => "RequestController@cancelRequest"]);
Route::post("refectory_reports/employeepdf",                                                    ["as" => "refectory_reports.employeeReportsPDF", "uses" =>  "ClientController@employeeReportsPDF"]);

Route::group(["middleware" => "auth"], function () {


    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name = "home";

    // Usuarios
    Route::group(["prefix" => "users"], function () {
        Route::get("/",                                                               ["as" => "users.index", "uses" => "UserController@index"]);
        Route::get("/list",                                                           ["as" => "users_list.list", "uses" => "UserController@list"]);
        Route::delete("/users_delete/{id}",                                           ["as" => "users.delete_user", "uses" => "UserController@destroy"]);
        Route::get("/users_edit/{id}",                                                ["as" => "users.edit_user", "uses" => "UserController@edit"]);
        Route::match(["put", "patch"], "/users_edit_update/{id}",                      ["as" => "users.edit_update_user", "uses" => "UserController@update"]);
    });

    // Funcionarios
    Route::group(["prefix" => "clients"], function () {
        Route::get("/",                                                               ["as" => "clients.index", "uses" => "ClientController@index"]);
        Route::get("/list",                                                           ["as" => "clients.list", "uses" => "ClientController@list"]);
        Route::post("/store",                                                         ["as" => "clients.store", "uses" => "ClientController@store"]);
        Route::delete("{client}",                               ["as" => "clients.delete_client", "uses" => "ClientController@destroy"]);
        Route::get("{client}",                                    ["as" => "clients.edit_client", "uses" => "ClientController@edit"]);
        Route::match(["put", "patch"], "{client}",          ["as" => "clients.edit_update_client", "uses" => "ClientController@update"]);
        Route::get("/client",                                                       ["as" => "clients.findClient", "uses" => "ClientController@findClient"]);
        Route::get("/getClients",                                                   ["as" => "clients.getClients", "uses" => "ClientController@getClients"]);
    });
    // Solicitação de refeições
    Route::group(["prefix" => "refectory_request"], function () {
        Route::get("/listRequest",                                                     ["as" => "refectory_request.listRequest", "uses" => "RequestController@listRequest"]);
        Route::get("/showrequest",                                                     ["as" => "refectory_request.showrequest", "uses" => "RequestController@show"]);
        Route::get("/list",                                                            ["as" => "refectory_request.list", "uses" => "RequestController@list"]);
        Route::get("/requestday",                                                      ["as" => "refectory_request.requestsOfDay", "uses" => "RequestController@requestsOfDay"]);
        Route::get("/listRequestDay",                                                  ["as" => "refectory_request.listRequestDay", "uses" => "RequestController@ListRequestsOfDay"]);
        Route::match(["put", "patch"], "/request_status_delete/{id_request}",           ["as" => "refectory_request.request_status_delete", "uses" => "RequestController@RequestStatusDelete"]);
        Route::match(["put", "patch"], "/request_status_approve/{id_request}",          ["as" => "refectory_request.request_status_approve", "uses" => "RequestController@RequestStatusApprove"]);
        Route::post("/transfer",                                                       ["as" => "refectory_request.trasnfer", "uses" => "RequestController@Transfer"]);
    });

    // Pedidos
    Route::group(["prefix" => "orders"], function () {
        Route::get("/",                                                                 ["as" => "orders.index", "uses" => "OrderController@index"]);
        Route::get("/today",                                                            ["as" => "orders.today", "uses" => "OrderController@today"]);
        Route::get("/list",                                                             ["as" => "orders.list", "uses" => "OrderController@list"]);
        Route::get("/listToday",                                                        ["as" => "orders.listToday", "uses" => "OrderController@listToday"]);
        Route::get("/create",                                                           ["as" => "orders.create", "uses" => "OrderController@create"]);
        Route::post("/store",                                                           ["as" => "orders.store", "uses" => "OrderController@store"]);
        Route::get("/edit/{order}",                                                     ["as" => "orders.edit", "uses" => "OrderController@edit"]);
        Route::match(["put", "patch"], "/update/{order}",                               ["as" => "orders.update", "uses" => "OrderController@update"]);
        Route::delete("{order}",                                                        ["as" => "orders.delete", "uses" => "OrderController@destroy"]);
        Route::put("{order}/aprove",                                                    ["as" => "orders.approve", "uses" => "OrderController@approve"]);
        Route::get("{order}",                                                           ["as" => "orders.show", "uses" => "OrderController@show"]);
    });

    // Produtos
    Route::group(["prefix" => "products"], function () {
        Route::get("/",                                                               ["as" => "types.index", "uses" => "ProductController@index"]);
        Route::get("/list",                                                           ["as" => "types.list", "uses" => "ProductController@list"]);
        Route::get("/status/{product}",                                          ["as" => "products.status", "uses" => "ProductController@status"]);
        Route::post("/store",                                                         ["as" => "types.store", "uses" => "ProductController@store"]);
        Route::delete("/product_delete/{product}",                                    ["as" => "types.delete", "uses" => "ProductController@destroy"]);
        Route::get("/product_edit/{product}",                                         ["as" => "types.edit", "uses" => "ProductController@edit"]);
        Route::post("/product_edit_update/{product}",                                 ["as" => "types.edit_update", "uses" => "ProductController@update"]);
    });

    // Setores
    Route::group(["prefix" => "sectors"], function () {
        Route::get("/",                                                                 ["as" => "sectors.index", "uses" => "SectorController@index"]);
        Route::get("/list",                                                             ["as" => "sectors.list", "uses" => "SectorController@list"]);
        Route::post("/store",                                                           ["as" => "sectors.store", "uses" => "SectorController@store"]);
        Route::delete("/sectors_delete/{id_sector}",                                    ["as" => "sectors.delete", "uses" => "SectorController@destroy"]);
        Route::get("/sectors_edit/{id_sector}",                                         ["as" => "sectors.edit", "uses" => "SectorController@edit"]);
        Route::match(["put", "patch"], "/sectors_edit_update/{id_sector}",               ["as" => "sectors.edit_update", "uses" => "SectorController@update"]);
    });

    // Configuração
    Route::group(["prefix" => "refectory_config"], function () {
        Route::get("/",                                                                 ["as" => "refectory_config.index", "uses" =>  "ConfigController@index"]);
        Route::post("/store",                                                           ["as" => "refectory_config.store",   "uses" => "ConfigController@store"]);
    });

    //Relatórios

    Route::group(["prefix" => "refectory_reports"], function () {
        Route::get("/",                                                                ["as" => "refectory_reports.index", "uses" =>  "ConfigController@index"]);
        Route::get("/employeeReports",                                                 ["as" => "refectory_reports.employeeReports", "uses" =>  "RequestController@employeeReports"]);
        Route::get("/monthReports",                                                    ["as" => "refectory_reports.monthReports", "uses" =>  "RequestController@monthReports"]);
        Route::post("/momthpdf",                                                       ["as" => "refectory_reports.monthReportsPDF", "uses" =>  "ClientController@monthReportsPDF"]);
        Route::get("/requestsToDay",                                                   ["as" => "refectory_reports.requestsToDay", "uses" =>  "ClientController@requestsToDay"]);
        Route::post("/store",                                                          ["as" => "refectory_reports.store",   "uses" => "ConfigController@store"]);
    });
});
