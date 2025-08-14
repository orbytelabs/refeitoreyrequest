<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\ReportController;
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

Route::get('/',                                                         [RequestController::class, 'index'])->name('index');
Route::get('/cancel',                                                   [RequestController::class, 'cancelForm'])->name('refectory_request.cancel_form');
Route::get('/extract',                                                  [RequestController::class, 'extract'])->name('refectory_request.extract');
Route::get('refectory_employee/showModel/{request_code}',               [ClientController::class, 'showModel'])->name('refectory_employee.showModel');
Route::post('refectory_request/store',                                  [RequestController::class, 'store'])->name('refectory_request.store');
Route::post('refectory_request/cancelRequest',                          [RequestController::class, 'cancelRequest'])->name('refectory_request.cancelRequest');
Route::post('refectory_reports/employeepdf',                            [ClientController::class, 'employeeReportsPDF'])->name('refectory_reports.employeeReportsPDF');

Route::get('orders/createForClient/{client_name}',                           [OrderController::class, 'createForClient'])->name('orders.createForClient');
Route::post('orders/storeForClient',                                      [OrderController::class, 'storeForClient'])->name('orders.storeForClient');

Route::group(['middleware' => 'auth'], function () {
    Route::get('/home',                                                 [HomeController::class, 'index'])->name('home');

    // Usuarios
    Route::group(['prefix' => 'users'], function () {
        Route::get('/',                                                  [UserController::class, 'index'])->name('users.index');
        Route::get('/list',                                              [UserController::class, 'list'])->name('users_list.list');
        Route::delete('/users_delete/{id}',                              [UserController::class, 'destroy'])->name('users.delete_user');
        Route::get('/users_edit/{id}',                                   [UserController::class, 'edit'])->name('users.edit_user');
        Route::match(['put', 'patch'], '/users_edit_update/{id}',        [UserController::class, 'update'])->name('users.edit_update_user');
    });

    // Clientes
    Route::group(['prefix' => 'clients'], function () {
        Route::get('/',                                                   [ClientController::class, 'index'])->name('clients.index');
        Route::get('/list',                                               [ClientController::class, 'list'])->name('clients.list');
        Route::get('/all',                                                [ClientController::class, 'all'])->name('clients.all');
        Route::post('/store',                                             [ClientController::class, 'store'])->name('clients.store');
        Route::delete('{client}',                                         [ClientController::class, 'destroy'])->name('clients.delete_client');
        Route::get('{client}',                                            [ClientController::class, 'edit'])->name('clients.edit_client');
        Route::match(['put', 'patch'], '{client}',                        [ClientController::class, 'update'])->name('clients.edit_update_client');
        Route::get('/client',                                             [ClientController::class, 'findClient'])->name('clients.findClient');
        Route::get('/getClients',                                         [ClientController::class, 'getClients'])->name('clients.getClients');
    });

    // Pedidos
    Route::group(['prefix' => 'orders'], function () {
        Route::get('/',                                                   [OrderController::class, 'index'])->name('orders.index');
        Route::get('/today',                                              [OrderController::class, 'today'])->name('orders.today');
        Route::get('/list',                                               [OrderController::class, 'list'])->name('orders.list');
        Route::get('/listToday',                                          [OrderController::class, 'listToday'])->name('orders.listToday');
        Route::get('/create',                                             [OrderController::class, 'create'])->name('orders.create');
        Route::post('/store',                                             [OrderController::class, 'store'])->name('orders.store');
        Route::get('/edit/{order}',                                       [OrderController::class, 'edit'])->name('orders.edit');
        Route::match(['put', 'patch'], '/update/{order}',                 [OrderController::class, 'update'])->name('orders.update');
        Route::delete('{order}',                                          [OrderController::class, 'destroy'])->name('orders.delete');
        Route::put('{order}/aprove',                                      [OrderController::class, 'approve'])->name('orders.approve');
        Route::get('{order}/aprove',                                      [OrderController::class, 'approveGet'])->name('orders.approve');
        Route::get('{order}',                                             [OrderController::class, 'show'])->name('orders.show');
    });

    // Produtos
    Route::group(['prefix' => 'products'], function () {
        Route::get('/',                                                   [ProductController::class, 'index'])->name('types.index');
        Route::get('/list',                                               [ProductController::class, 'list'])->name('types.list');
        Route::get('/status/{product}',                                   [ProductController::class, 'status'])->name('products.status');
        Route::post('/store',                                             [ProductController::class, 'store'])->name('types.store');
        Route::delete('/product_delete/{product}',                        [ProductController::class, 'destroy'])->name('types.delete');
        Route::get('/product_edit/{product}',                             [ProductController::class, 'edit'])->name('types.edit');
        Route::post('/product_edit_update/{product}',                     [ProductController::class, 'update'])->name('types.edit_update');
    });

    // Configuração
    Route::group(['prefix' => 'refectory_config'], function () {
        Route::get('/',                                                   [ConfigController::class, 'index'])->name('refectory_config.index');
        Route::post('/store',                                             [ConfigController::class, 'store'])->name('refectory_config.store');
    });

    // Relatórios
    Route::group(['prefix' => 'reports'], function () {
        Route::get('/',                                                   [ConfigController::class, 'index'])->name('refectory_reports.index');
        Route::get('clients',                                             [ReportController::class, 'formClients'])->name('reports.clients');
        Route::post('clients/do',                                          [ReportController::class, 'clientsDo'])->name('reports.clients.do');
        Route::get('/employeeReports',                                    [RequestController::class, 'employeeReports'])->name('refectory_reports.employeeReports');
        Route::get('/monthReports',                                       [RequestController::class, 'monthReports'])->name('refectory_reports.monthReports');
        Route::post('/momthpdf',                                          [ClientController::class, 'monthReportsPDF'])->name('refectory_reports.monthReportsPDF');
        Route::get('/requestsToDay',                                      [ClientController::class, 'requestsToDay'])->name('refectory_reports.requestsToDay');
        Route::post('/store',                                             [ConfigController::class, 'store'])->name('refectory_reports.store');
    });
});
