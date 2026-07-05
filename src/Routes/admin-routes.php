<?php

use Illuminate\Support\Facades\Route;
use Webkul\Textify\Http\Controllers\Admin\TextifyController;

Route::group([
    'middleware' => ['web', 'admin'],
    'prefix' => config('app.admin_url'),
], function () {
    Route::controller(TextifyController::class)
        ->prefix('textify')
        ->group(function () {
            Route::post('test', 'test')->name('admin.textify.test');
        });
});
