<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function(){
    return view('hello');
});

Route::get('/inventory', [InventoryController::class, 'index']);
Route::post('/inventory', [InventoryController::class, 'store']);
Route::delete('/inventory/{id}',[InventoryController::class, 'destroy']);
Route::get('/inventory/{id}/edit',[InventoryController::class, 'edit']);
Route::put('/inventory/{id}',[InventoryController::class,'update']);

Route::get('/', function (){
    return view('tasks');
});

Route::post('/task', function (Request $request){

});

Route::delete('/task/{id}', function($id){

});