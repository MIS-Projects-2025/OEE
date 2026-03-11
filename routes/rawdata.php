<?php


use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RawData\RawDataListController;
use App\Http\Controllers\RawData\RawDataController;

$app_name = env('APP_NAME', '');

Route::redirect('/', "/$app_name");

Route::prefix($app_name)->middleware(AuthMiddleware::class)->group(function () {

  Route::middleware(AdminMiddleware::class)->group(function () {

    /*** Raw Data ***/
    Route::get("/raw-data", [RawDataListController::class, 'index'])->name('raw_data.index');

    Route::post('/raw-data/import', [RawDataController::class, 'import'])
      ->name('raw_data.import');

    Route::put('/raw_data/{id}', [RawDataController::class, 'update'])->name('raw_data.update');

    Route::get('/raw_data/template', [RawDataController::class, 'downloadTemplate'])->name('raw_data.template');
  });
});
