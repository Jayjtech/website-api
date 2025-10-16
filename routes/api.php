<?php

use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\BecomeAgentController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\CoverageRequestController;
use App\Http\Controllers\Api\GetStartedController;
use App\Http\Controllers\Api\JobApplicationController;
use App\Http\Controllers\Api\LiveChatController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// Route::post('/get-started', [GetStartedController::class, 'getStarted']);
// Route::post('/live-chat', [LiveChatController::class, 'chat']);
// Route::post('/apply-for-job', [JobApplicationController::class, 'applyForJob']);
Route::post('/subscribe-to-newsletters', [GetStartedController::class, 'subscribeToNewsletter']);
Route::post('/coverage-request', [CoverageRequestController::class, 'store']);
Route::get('/coverage-requests', [CoverageRequestController::class, 'index']);
Route::patch('/coverage-requests/{coverageRequest}/status', [CoverageRequestController::class, 'updateStatus']);
Route::post('/contact', [ContactMessageController::class, 'store']);
Route::get('/contact-messages', [ContactMessageController::class, 'index']);
Route::post('/become-an-agent', [BecomeAgentController::class, 'store']);
Route::get('/become-an-agent', [BecomeAgentController::class, 'index']);
Route::patch('/become-an-agent/{becomeAgent}/status', [BecomeAgentController::class, 'updateStatus']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/reset-password', [AdminAuthController::class, 'resetPassword']);
