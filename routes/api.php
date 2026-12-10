<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,ProjectController};
Route::post('login',[AuthController::class,'login'])->middleware('throttle:10,1');
Route::post('register',[AuthController::class,'register'])->middleware('throttle:10,1');
Route::middleware('auth:sanctum')->group(function(){
 Route::post('logout',[AuthController::class,'logout']);
 Route::get('me',fn(Illuminate\Http\Request $r)=>response()->json(['data'=>$r->user()]));
 Route::apiResource('projects',ProjectController::class);
 Route::get('users',[ProjectController::class,'users']);
 Route::get('tasks',[ProjectController::class,'tasks']);
 Route::post('projects/{project}/tasks',[ProjectController::class,'createTask']);
 Route::patch('tasks/{task}/status',[ProjectController::class,'status']);
});