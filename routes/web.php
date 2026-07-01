<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ConexaoControllerSaldos;
use App\Http\Controllers\ConexaoControllerCorporate;
use App\Http\Controllers\CoverterExtratoController;
use App\Http\Controllers\HomeController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
*/

Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
Route::any('/visualizar/transacao/{transaction_id}/{client_id}', [ConexaoControllerSaldos::class, 'SeeTransaction']);
Route::get('/extrair-extratos', [ConexaoControllerSaldos::class, 'extrair_extratos']);
Route::any('/Requisitar/transacoes', [ConexaoControllerSaldos::class, 'manangmentRdsEWPtranSingleCliente']);
Route::any('/Requisitar/transacoes-saldos', [ConexaoControllerSaldos::class, 'manangmentRdsEWPtranSingleCliente']);
Route::any('/download/bordereaux/{transaction_id}/{client_id}', [ConexaoControllerSaldos::class, 'BordereauxdownloadPDF']);

Route::post('/download/bordereauxsaldo', [ConexaoControllerSaldos::class, 'BordereauxAlldownloadPDF']);
Route::post('/download/extractoexcel', [ConexaoControllerSaldos::class, 'downloadExtractoExcel']);

// Route::middleware(['auth', 'can:baixar extratos'])->group(function () {
//     Route::any('/lercsv', [CoverterExtratoController::class, 'lercsv']);
//     Route::any('/download', [CoverterExtratoController::class, 'downloadextrato']);
// });

Route::get('/home', [HomeController::class, 'index'])->name('home');
Auth::routes();

Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
Route::put('/users/{user}/profile', [UserController::class, 'update_profile'])->name('users.update.profile');

//extracto corporate

Route::middleware(['auth', 'cliente'])->group(function () {

    Route::middleware(['can:extrair extratos'])->group(function () {
        Route::get('/homecorporate', [ConexaoControllerCorporate::class, 'indexcorporate']);
        Route::any('/requesitarcorporate/transacoes-saldos', [ConexaoControllerCorporate::class, 'manangmentRdsEWPTransactios']);
    });

    Route::middleware(['can:baixar extratos'])->group(function () {
        Route::post('/download/pdfcorporatedownload', [ConexaoControllerCorporate::class, 'downloadPDFbid']);
        Route::post('/download/extractoexcelcorporate', [ConexaoControllerCorporate::class, 'downloadExtractoExcelcorporate']);
    });
});

