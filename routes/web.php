<?php

use App\Http\Controllers\HomepageMaintenanceController;
use Botble\Base\Facades\AdminHelper;
use Illuminate\Support\Facades\Route;

AdminHelper::registerRoutes(function (): void {
    Route::get('system/homepage-maintenance', [HomepageMaintenanceController::class, 'index'])
        ->name('admin.homepage-maintenance.index');

    Route::post('system/homepage-maintenance', [HomepageMaintenanceController::class, 'update'])
        ->middleware('preventDemo')
        ->name('admin.homepage-maintenance.update');
});
