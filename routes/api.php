<?php
use App\Http\Controllers\Api\ActivationController;
use Illuminate\Support\Facades\Route;
Route::prefix('v1')->middleware('throttle:5,1')->group(function () {
    Route::post('/activation/request-otp',[ActivationController::class,'requestOtp']);
    Route::post('/activation/verify',[ActivationController::class,'verify']);
});
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::get('/me',fn (\Illuminate\Http\Request $request) => $request->user());
    Route::post('/logout',function (\Illuminate\Http\Request $request) { $request->user()->currentAccessToken()?->delete(); return response()->noContent(); });
});
