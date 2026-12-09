<?php

use App\Http\Controllers\Api\NmessContactsController;
use App\Http\Controllers\Api\NmessTokenController;
use App\Http\Controllers\Api\TrueConfTokenController;
use Illuminate\Support\Facades\Route;

/*
| JSON/API эндпоинты для виджетов ЛК (мессенджер, iframe). Те же URI и middleware, что ранее в lk.php.
| Подключается из routes/lk.php внутри группы middleware('auth').
*/
Route::middleware(['lk.access', 'messenger.enabled', 'messenger.access'])->group(function () {
    Route::get('/api/nmess/token', NmessTokenController::class)->name('api.nmess.token');
    Route::get('/api/nmess/contacts', NmessContactsController::class)->name('api.nmess.contacts');
    Route::get('/api/messenger/trueconf-token', TrueConfTokenController::class)->name('api.messenger.trueconf-token');
});
