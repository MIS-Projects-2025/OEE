<?php


use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Maintenance\HelperController;
use App\Http\Controllers\Maintenance\MachineStatusController;

$app_name = env('APP_NAME', '');

Route::redirect('/', "/$app_name");

Route::prefix($app_name)->middleware(AuthMiddleware::class)->group(function () {

  Route::middleware(AdminMiddleware::class)->group(function () {

    /*** Machine Status ***/
    Route::get("/machine-status", [MachineStatusController::class, 'index'])->name('machine.status.index');
    Route::post("/machine-status/store", [MachineStatusController::class, 'store'])->name('machine.status.store');
    Route::put("/machine-status/update/{id}", [MachineStatusController::class, 'update'])->name('machine.status.update');

    /*** Helper ***/
    Route::get("/helper", [HelperController::class, 'index'])->name('helper.index');
    Route::post("/helper/store", [HelperController::class, 'store'])->name('helper.store');
    Route::put("/helper/update/{id}", [HelperController::class, 'update'])->name('helper.update');
  });
});
