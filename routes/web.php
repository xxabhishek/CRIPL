<?php

use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DispatchController;
use App\Http\Controllers\Admin\InwardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ScrapController;
use App\Http\Controllers\Admin\SummaryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
Route::get('/dashboard/data', [App\Http\Controllers\HomeController::class, 'getChartData'])->name('dashboard.data');

//User Route

// Route::group(['middleware' => ['auth']], function () {
//     Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
//     Route::get('/users', [PermissionController::class, 'index'])->name('users.index');
//     Route::post('/users', [UserController::class, 'store'])->name('users.store');
//     Route::get('/users/{id}/show', [UserController::class, 'show'])->name('users.show');
//     Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
//     Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update');
//     Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
//     Route::get('/users/{user}/permissions', [PermissionController::class, 'managePermissions'])->name('users.permissions');
//     Route::put('/users/{user}/permissions', [PermissionController::class, 'updatePermissions'])->name('users.updatePermissions');
//     Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
// });

Route::group(['middleware' => ['auth', 'permission:show-users']], function () {
    Route::get('/users', [PermissionController::class, 'index'])->name('users.index')->middleware('permission:show-users');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create')->middleware('permission:add-users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store')->middleware('permission:add-users');
    Route::get('/users/{id}/show', [UserController::class, 'show'])->name('users.show')->middleware('permission:show-users');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('permission:edit-users');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('permission:edit-users');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus')->middleware('permission:edit-users');
    Route::get('/users/{user}/permissions', [PermissionController::class, 'managePermissions'])->name('users.permissions')->middleware('permission:manage-permissions');
    Route::put('/users/{user}/permissions', [PermissionController::class, 'updatePermissions'])->name('users.updatePermissions')->middleware('permission:manage-permissions');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('permission:delete-users');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('roles', RoleController::class);
});

//login
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login'); //view login page
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

//logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Client routes
Route::get('/clients', 'App\Http\Controllers\Admin\ClientController@index')->name('client.index');
Route::get('/clients/create', 'App\Http\Controllers\Admin\ClientController@create')->name('client.create');
Route::post('/clients', 'App\Http\Controllers\Admin\ClientController@store')->name('client.store');
Route::get('/clients/{id}', 'App\Http\Controllers\Admin\ClientController@show')->name('client.show');
Route::get('/clients/{id}/edit', 'App\Http\Controllers\Admin\ClientController@edit')->name('client.edit');
Route::put('/clients/{id}', 'App\Http\Controllers\Admin\ClientController@update')->name('client.update');
Route::delete('/clients/{id}', 'App\Http\Controllers\Admin\ClientController@destroy')->name('client.destroy');

Route::get('/get-state-code/{state}', [ClientController::class, 'getStateCode'])->name('get.state.code');

//Client Delievery Address routes
Route::get('/client/addresses', [ClientController::class, 'indexAddresses'])->name('client.addresses.index');
Route::get('/client/addresses/create', [ClientController::class, 'createAddress'])->name('client.addresses.create');
Route::post('/client/addresses', [ClientController::class, 'storeAddresses'])->name('client.addresses.store');
Route::put('/client/addresses/{client}', [ClientController::class, 'updateAddresses'])->name('client.addresses.update');
Route::get('/client/addresses/autocomplete', [ClientController::class, 'addressAutocomplete'])->name('client.addresses.autocomplete');

// ClientType routes
Route::get('/client-types', 'App\Http\Controllers\Admin\ClientTypeController@index')->name('client_type.index');
Route::get('/client-types/create', 'App\Http\Controllers\Admin\ClientTypeController@create')->name('client_type.create');
Route::post('/client-types', 'App\Http\Controllers\Admin\ClientTypeController@store')->name('client_type.store');
Route::get('/client-types/{id}', 'App\Http\Controllers\Admin\ClientTypeController@show')->name('client_type.show');
Route::get('/client-types/{id}/edit', 'App\Http\Controllers\Admin\ClientTypeController@edit')->name('client_type.edit');
Route::put('/client-types/{id}', 'App\Http\Controllers\Admin\ClientTypeController@update')->name('client_type.update');
Route::delete('/client-types/{id}', 'App\Http\Controllers\Admin\ClientTypeController@destroy')->name('client_type.destroy');

// Plant routes
Route::get('/plants', 'App\Http\Controllers\Admin\PlantController@index')->name('plant.index');
Route::get('/plants/create', 'App\Http\Controllers\Admin\PlantController@create')->name('plant.create');
Route::post('/plants', 'App\Http\Controllers\Admin\PlantController@store')->name('plant.store');
Route::get('/plants/{id}/edit', 'App\Http\Controllers\Admin\PlantController@edit')->name('plant.edit');
Route::put('/plants/{id}', 'App\Http\Controllers\Admin\PlantController@update')->name('plant.update');
Route::delete('/plants/{id}', 'App\Http\Controllers\Admin\PlantController@destroy')->name('plant.destroy');

// Line routes
Route::get('/lines', 'App\Http\Controllers\Admin\LineController@index')->name('line.index');
Route::get('/lines/create', 'App\Http\Controllers\Admin\LineController@create')->name('line.create');
Route::post('/lines', 'App\Http\Controllers\Admin\LineController@store')->name('line.store');
Route::get('/lines/{id}', 'App\Http\Controllers\Admin\LineController@show')->name('line.show');
Route::get('/lines/{id}/edit', 'App\Http\Controllers\Admin\LineController@edit')->name('line.edit');
Route::put('/lines/{id}', 'App\Http\Controllers\Admin\LineController@update')->name('line.update');
Route::delete('/lines/{id}', 'App\Http\Controllers\Admin\LineController@destroy')->name('line.destroy');

// Manufacturer routes
Route::get('/manufacturer', 'App\Http\Controllers\Admin\ManufacturerController@index')->name('manufacturer.index');
Route::get('/manufacturer/create', 'App\Http\Controllers\Admin\ManufacturerController@create')->name('manufacturer.create');
Route::post('/manufacturer', 'App\Http\Controllers\Admin\ManufacturerController@store')->name('manufacturer.store');
Route::get('/manufacturer/{id}', 'App\Http\Controllers\Admin\ManufacturerController@show')->name('manufacturer.show');
Route::get('/manufacturer/{id}/edit', 'App\Http\Controllers\Admin\ManufacturerController@edit')->name('manufacturer.edit');
Route::put('/manufacturer/{id}', 'App\Http\Controllers\Admin\ManufacturerController@update')->name('manufacturer.update');
Route::delete('/manufacturer/{id}', 'App\Http\Controllers\Admin\ManufacturerController@destroy')->name('manufacturer.destroy');

Route::get('/inward', [InwardController::class, 'index'])->name('inward.index');
Route::get('/inward/add', [InwardController::class, 'create'])->name('inward.create');
Route::post('/inward/store', [InwardController::class, 'store'])->name('inward.store');
Route::get('/inward/{inward}', [InwardController::class, 'show'])->name('inward.show');
Route::get('/inward/{id}/edit', [InwardController::class, 'edit'])->name('inward.edit');
Route::put('/inward/{id}', [InwardController::class, 'update'])->name('inward.update');
Route::delete('/inward/{id}', [InwardController::class, 'destroy'])->name('inward.destroy');
Route::post('/check-coil-no', [InwardController::class, 'checkCoilNo'])->name('checkCoilNo');
Route::post('/check-crr-no', [InwardController::class, 'checkCrrNo'])->name('checkCrrNo');
Route::get('/get-next-crr-no', [InwardController::class, 'getNextCrrNo'])->name('getNextCrrNo');
Route::get('/grades/search', [InwardController::class, 'getGradesSearch'])->name('grades.search');
Route::get('/getplantclients/{PlantId}', [InwardController::class, 'getplantclients'])->name('getplantclients');

Route::get('inward/{id}/download', [InwardController::class, 'download'])->name('inward.download');

Route::get('inward/{inward_id}/download-excel', [InwardController::class, 'downloadInwardExcel'])->name('inward.downloadExcel');



Route::get('/plans/summary-excel', [SummaryController::class, 'downloadSummaryExcel'])->name('plans.summaryExcel');
// Route::get('admin/plans/summary', [SummaryController::class, 'summary'])->name('plans.summary');
Route::get('admin/plans/details', [SummaryController::class, 'details'])->name('plans.details');



Route::middleware(['auth'])->group(function () {
    Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
    Route::get('/plans/create', [PlanController::class, 'create'])->name('plans.create');

    Route::get('/plans/recreate/{coil_id}', [PlanController::class, 'recreate'])->name('plans.recreate');
    Route::post('/plans/recreat', [PlanController::class, 'storeRecreate'])->name('plans.storeRecreate');
    Route::post('/plans', [PlanController::class, 'store'])->name('plans.store');
    Route::get('/plans/{plan}', [PlanController::class, 'show'])->name('plans.show');
    Route::get('/plans/{plan}/edit', [PlanController::class, 'edit'])->name('plans.edit');
    Route::put('/plans/{plan}', [PlanController::class, 'update'])->name('plans.update');

    Route::put('/plans/crs-cuts/{crs_cut_id})', [PlanController::class, 'update'])->name('plans.crs-cuts.destroy');

    Route::put('/plans/ctl-cuts/{ctl_cut_id})', [PlanController::class, 'update'])->name('plans.ctl-cuts.destroy');

    Route::delete('/plans/{plan}', [PlanController::class, 'destroy'])->name('plans.destroy');

    Route::get('/get-crr-info/{coilId}', [PlanController::class, 'getCrrinfoInward'])->name('getCrrinfoInward');
    Route::get('getClientinfoInward/{clientId}', [PlanController::class, 'getClientinfoInward'])->name('getClientinfoInward');
    Route::get('getCrrinfoInward/{coilId}', [PlanController::class, 'getCrrinfoInward'])->name('getCrrinfoInward');
    Route::get('plans/list', [PlanController::class, 'list'])->name('plans.list');

// plans status route
    Route::get('plans/{plan}/approve', [PlanController::class, 'approve'])->name('plans.approve');
    Route::get('plans/{plan}/under-production', [PlanController::class, 'underProduction'])->name('plans.underProduction');
    Route::get('updatePlanStatus/{plan_id}/{status}', [PlanController::class, 'updatePlanStatus'])->name('plans.updatePlanStatus');

    Route::post('plans/{id}/reject', [PlanController::class, 'reject'])->name('plans.reject');
    Route::post('plans/{id}/under-production', [PlanController::class, 'underProduction'])->name('plans.underProduction');

// update ststus for dispatch
    Route::get('/plans/{id}/status/{status}', [PlanController::class, 'updatePlanStatus'])->name('plans.updatePlanStatus');

    Route::get('/plans/{id}/ready-to-dispatch', [DispatchController::class, 'readyToDispatch'])->name('plans.readyToDispatch');
    Route::get('/plans/{id}/mark-ready-to-dispatch', [DispatchController::class, 'markReadyToDispatch'])->name('plans.markReadyToDispatch');
    Route::get('/plans/{planId}/download-excel', [App\Http\Controllers\Admin\PlanController::class, 'downloadPlanExcel'])->name('plans.downloadExcel');

});

Route::group(['middleware' => ['auth', 'permission:show-dispatch']], function () {
// Route::post('/plans/{id}/dispatch', [DispatchController::class, 'store'])->name('plans.dispatch');
    Route::get('/dispatches', [DispatchController::class, 'index'])->name('dispatches.index');
    Route::get('/dispatches/{id}', [DispatchController::class, 'show'])->name('dispatches.show');
    Route::post('/dispatch/{id}', [DispatchController::class, 'store'])->name('dispatch.store');
    Route::get('/dispatches/{plan}/download-dc', [DispatchController::class, 'downloadDC'])->name('download-dc');
});
//scrap

Route::prefix('admin')->group(function () {
    Route::get('/scrap-index', [ScrapController::class, 'index'])->name('scrap.index');

    Route::get('/scrap-details/{clientId}', [ScrapController::class, 'details'])->name('scrap.details');

    Route::get('/scrap-Dispatchindex', [ScrapController::class, 'Dispatchindex'])->name('scrap.Dispatchindex');

    Route::get('/scrap-dispatch-details/{clientId}', [ScrapController::class, 'Dispatchdetails'])->name('scrap.dispatched.details');

    Route::get('/scrap-create', [ScrapController::class, 'create'])->name('scrap.create');
    Route::post('/scrap-store', [ScrapController::class, 'store'])->name('scrap.store');
    Route::get('/scrap/coils/{clientId}', [ScrapController::class, 'getCoilDetails'])->name('scrap.coils');
    Route::post('/plans/save-production', [PlanController::class, 'saveProduction'])->name('plans.saveProduction');
    Route::post('/scrap/save-dispatch', [App\Http\Controllers\Admin\ScrapController::class, 'saveScrapDispatch'])->name('scrap.save-dispatch');
});
// Route::prefix('admin/scrap')->name('scrap.')->group(function () {
//     Route::get('/scrap-index', [ScrapController::class, 'index'])->name('scrap.index');
//     Route::get('/details/{clientId}', [ScrapController::class, 'details'])->name('details');
//     Route::post('/', [ScrapController::class, 'store'])->name('store');
//     Route::get('/create', [ScrapController::class, 'create'])->name('create');
// });



Route::post('/admin/scrap-dispatch', [ScrapDispatchController::class, 'store'])->name('scrap-dispatch.store');
Route::get('plans/{plan}/download-excel', [PlanController::class, 'downloadExcel'])->name('plans.downloadExcel');
Route::post('/plans/save-under-production', [PlanController::class, 'saveUnderProduction'])->name('plans.saveUnderProduction');

Route::post('/plans/save-dispatch', [PlanController::class, 'saveDispatch'])->name('plans.saveDispatch');

Route::post('plans/save-scrap', [ScrapController::class, 'saveScrap'])->name('plans.saveScrap');
Route::post('plans/{planId}/clear-local-storage', [PlanController::class, 'clearLocalStorage'])->name('plans.clearLocalStorage');
Route::get('/admin/scrap/coils/{clientId}', [ScrapController::class, 'getCoils'])->name('scrap.coils');
Route::get('/plans/{status}/indexStatus', [PlanController::class, 'indexStatus'])->name('plans.indexStatus');

Route::post('dispatch/update-transportation', [App\Http\Controllers\Admin\DispatchController::class, 'updateTransportation'])->name('dispatch.updateTransportation');
// routes/web.php
Route::get('dispatch/transportation/{plan_id}', [DispatchController::class, 'showTransportation'])->name('dispatch.transportation');

Route::get('/coils/highest-crr-no', [InwardController::class, 'getHighestCrrNo'])->name('coils.highestCrrNo');

Route::get('summary', [SummaryController::class, 'summary'])->name('plans.summary');
Route::post('/plans/scrap', [SummaryController::class, 'scrap'])->name('plans.scrap');
