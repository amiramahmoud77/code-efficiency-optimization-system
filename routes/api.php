<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\CodeSubmissionController;       
use App\Http\Controllers\AnalysisResultController;
//use App\Http\Controllers\ConversationController;
//use App\Http\Controllers\MessageController;

// ─────────────────────────────────────────
// Public routes (no token needed)
// ─────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
// ====================== Social Login Routes ======================
Route::get('/auth/{provider}', [SocialAuthController::class, 'redirectToProvider']);
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback']);

// ─────────────────────────────────────────
// Protected routes (Sanctum token required)
// ─────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/user',   fn(Request $r) => $r->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    // ── Projects ──────────────────────────
    Route::post('/create-project',      [ProjectController::class, 'store']);
    Route::get('/my-projects',          [ProjectController::class, 'index']);
    Route::get('/project/{project}',    [ProjectController::class, 'show']);
    Route::put('/project/{project}',    [ProjectController::class, 'update']);
    Route::delete('/project/{project}', [ProjectController::class, 'destroy']);

    // ── Files ─────────────────────────────
    Route::post('/upload-file',                        [FileController::class, 'upload']);
    Route::get('/project/{project}/files',             [FileController::class, 'index']);
    Route::delete('/file/{file}',                      [FileController::class, 'destroy']);

    // ── Code Submission ───────────────────
    Route::post('/submit-code',                        [CodeSubmissionController::class, 'store']);
    Route::get('/my-submissions',                      [CodeSubmissionController::class, 'index']);
    Route::get('/submission/{submission}',             [CodeSubmissionController::class, 'show']);

    // ── Analysis Results ──────────────────
    Route::get('/submission/{submission}/result',      [AnalysisResultController::class, 'show']);

    // ── Conversations (Chat History) ──────
    //Route::get('/conversations',                       [ConversationController::class, 'index']);
    //Route::post('/conversations',                      [ConversationController::class, 'store']);
    //Route::get('/conversation/{conversation}',         [ConversationController::class, 'show']);
    //
    // 
    // Route::delete('/conversation/{conversation}',      [ConversationController::class, 'destroy']);

    // ── Messages ──────────────────────────
   // Route::get('/conversation/{conversation}/messages',  [MessageController::class, 'index']);
   // Route::post('/conversation/{conversation}/messages', [MessageController::class, 'store']);
    //anal
    Route::post('/submission/{submission}/analyze', [AnalysisResultController::class, 'analyze']);
    Route::get('/submission/{submission}/result',   [AnalysisResultController::class, 'show']);
    
});