<?php

use Illuminate\Support\Facades\Route;
use Modules\EmployeeManagement\app\Http\Controllers\EmployeeManagementController;

Route::prefix('employee')->group(function () {
   // ----get all data------
    Route::get('viewEmployee', [
        EmployeeManagementController::class,
        'viewData',
    ]);
       // ----Delete Data------

     Route::Delete('deleteemp/{id}', [
        EmployeeManagementController::class,
        'deleteData',
    ]);
    // ----Add Data------
    Route::post('addData', [
        EmployeeManagementController::class,
        'addData',
    ]);

     // ----Update Data------
    Route::post('updateData', [
        EmployeeManagementController::class,
        'edit',
    ]);

    //find data using phone no
     Route::post('find', [
        EmployeeManagementController::class,
        'findData',
    ]);
    // ----get count of des------
    Route::get('countDes', [
        EmployeeManagementController::class,
        'countOfDEsignation',
    ]);

});

