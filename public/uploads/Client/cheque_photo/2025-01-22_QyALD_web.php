<?php

use App\Http\Controllers\AuthController;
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
    return view('layouts.app');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//User Route
Route::resource('users','App\Http\Controllers\Admin\UserController');



//login
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login'); //view login page
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

//logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Route::group(['middleware' => ['auth', 'role:SuperAdmin']], function() {

//Plant
Route::resource('plant', 'App\Http\Controllers\Admin\PlantController');
//Line
Route::resource('line', 'App\Http\Controllers\Admin\LineController');
//Grade
Route::resource('grade', 'App\Http\Controllers\Admin\GradeController');

Route::resource('client', 'App\Http\Controllers\Admin\ClientController');

//Client Type
Route::resource('clientType', 'App\Http\Controllers\Admin\ClientTypeController');

Route::resource('manufacturerType', 'App\Http\Controllers\Admin\ManufacturerTypeController');

Route::resource('manufacturerBank', 'App\Http\Controllers\Admin\ManufacturerBankController');

Route::resource('manufacturer', 'App\Http\Controllers\Admin\ManufacturerController');

Route::resource('logistic', 'App\Http\Controllers\Admin\LogisticController');

// });

//Inward
Route::resource('inward', 'App\Http\Controllers\Admin\InwardController');
Route::get('/inward/{id}/{inward_id}/destroyCoilDetails', 'App\Http\Controllers\Admin\InwardController@destroyCoilDetails')->name('inward.destroyCoilDetails');
//search Grade
Route::get('getgradessearch', 'App\Http\Controllers\Admin\InwardController@getGradesSearch')->name('getgradessearch');
Route::post('/check-crr-no', 'App\Http\Controllers\Admin\InwardController@checkCrrNo')->name('checkCrrNo');
Route::post('/check-coil-no', 'App\Http\Controllers\Admin\InwardController@checkCoilNo')->name('checkCoilNo');
//CRR Code Auto Generate
Route::get('getplantclients/{PlantId}','App\Http\Controllers\Admin\InwardController@getplantclients')->name('getplantclients');
Route::get('/generate-crr', [App\Http\Controllers\Admin\InwardController::class, 'generateCrrNumber'])->name('generate-crr');




//plan
Route::resource('plan', 'App\Http\Controllers\Admin\PlanController');
Route::get('getCrrinfoInward/{crr_no}','App\Http\Controllers\Admin\PlanController@getCrrinfoInward')->name('getCrrinfoInward');
Route::get('getClientinfoInward/{clientId}.{InwardId}','App\Http\Controllers\Admin\PlanController@getClientinfoInward')->name('getClientinfoInward');
//Status Check
Route::get('updatePlanStatus/{plan_id}/{status}', 'App\Http\Controllers\Admin\PlanController@updatePlanStatus')->name('plan.updatePlanStatus');
Route::post('rejectPlan', 'App\Http\Controllers\Admin\PlanController@rejectPlan')->name('plan.rejectPlan');
Route::post('scrapsave','App\Http\Controllers\Admin\PlanController@scrapsave')->name('scrapsave');
Route::get('/plan/{id}/{plan_id}/destroyPlanDetails', 'App\Http\Controllers\Admin\PlanController@destroyPlanDetails')->name('plan.destroyPlanDetails');
Route::get('/plan/{id}/{plan_id}/destroyProcessDetails', 'App\Http\Controllers\Admin\PlanController@destroyProcessDetails')->name('plan.destroyProcessDetails');
Route::get('planByStatus/{status}', 'App\Http\Controllers\Admin\PlanController@planByStatus')->name('plan.planByStatus');
Route::post('scrapsave','App\Http\Controllers\Admin\PlanController@scrapsave')->name('scrapsave');
Route::post('rejectPlan', 'App\Http\Controllers\Admin\PlanController@rejectPlan')->name('plan.rejectPlan');


//dispatch Route
Route::resource('dispatch', 'App\Http\Controllers\Admin\DispatchController');
Route::get('dispatchByStatus/{status}', 'App\Http\Controllers\Admin\DispatchController@dispatchByStatus')->name('dispatch.dispatchByStatus');
Route::get('planByStatusdispatch/{status}', 'App\Http\Controllers\Admin\DispatchController@planByStatusdispatch')->name('dispatch.planByStatusdispatch');


//dispatch Detail Route
Route::resource('dispatchDetails', 'App\Http\Controllers\Admin\DispatchDetailsController');


//scrap Route
Route::resource('scrap','App\Http\Controllers\Admin\ScrapController');

//Scrap Detail
Route::resource('scrapDetails', 'App\Http\Controllers\Admin\ScrapDetailsController');
Route::get('scrapdispatchByStatus/{status}', 'App\Http\Controllers\Admin\ScrapDetailsController@scrapdispatchByStatus')->name('scrap.scrapdispatchByStatus');


Route::get('/plan/{id}/{plan_id}/destroyProcessDetails', 'App\Http\Controllers\Admin\PlanController@destroyProcessDetails')->name('plan.destroyProcessDetails');
Route::post("/plan/save",'App\Http\Controllers\Admin\PlanController@savePlan')->name('savePlan');



Route::post("/get-plan-data",'App\Http\Controllers\Admin\PlanController@getPlanData')->name('getPlanData');


// Route::get('/get-plan-data', [::class, 'getPlanData']);
