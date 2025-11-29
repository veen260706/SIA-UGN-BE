<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('public/provinces', [RegistrationController::class, 'getProvinces']);
Route::get('public/cities/{id_province}', [RegistrationController::class, 'getCitiesByProvince']);

// ============================================
// 1. PUBLIC ROUTES (Tanpa Middleware Auth)
// ============================================

// Auth: Login & Register
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Password Recovery 
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Program List
Route::get('/programs', [RegistrationController::class, 'getActivePrograms']);


// ============================================
// 2. PROTECTED ROUTES (Middleware: auth:sanctum)
// ============================================
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth Routes
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Change Password & Email Routes
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/change-email', [AuthController::class, 'changeEmail']);

    // Registration (ROUTE UTAMA PENDAFTAR)
    Route::prefix('registration')->group(function () {
        Route::get('/document-types', [RegistrationController::class, 'getDocumentTypes']);
        Route::post('/profile', [RegistrationController::class, 'storeProfile']);
        Route::get('/profile', [RegistrationController::class, 'getProfile']);
        Route::post('/documents', [RegistrationController::class, 'uploadDocument']);
        Route::get('/documents', [RegistrationController::class, 'getDocuments']);
        Route::delete('/documents/{id}', [RegistrationController::class, 'deleteDocument']);
        
        // RUTE UNTUK DATA PRESTASI (ACHIEVEMENTS)
        Route::get('/achievements', [RegistrationController::class, 'getAchievements']);
        Route::post('/achievements', [RegistrationController::class, 'addAchievement']);
        Route::delete('/achievements/{id}', [RegistrationController::class, 'deleteAchievement']);

        Route::post('/guardians', [RegistrationController::class, 'addGuardian']);
        Route::get('/guardians', [RegistrationController::class, 'getGuardians']);
        Route::put('/guardians/{id}', [RegistrationController::class, 'updateGuardian']);
        Route::delete('/guardians/{id}', [RegistrationController::class, 'deleteGuardian']);
        Route::post('/submit', [RegistrationController::class, 'submitRegistration']);
        Route::get('/status', [RegistrationController::class, 'getRegistrationStatus']);
    });
    
    // ============================================
    // NOTIFICATION ROUTES
    // ============================================
    Route::prefix('notifications')->group(function () {
        // Get notifications (ALL authenticated users)
        // FIXED: Disamakan dengan Controller menjadi 'getNotifications'
        Route::get('/', [NotificationController::class, 'getNotifications']); 
        Route::get('/unread-count', [NotificationController::class, 'getUnreadCount']);
        
        // Mark as read
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead']);
        
        // Send notification (Admin/Manager only - checked in controller)
        Route::post('/send', [NotificationController::class, 'sendNotification']);
        
        // Delete notification (Admin/Manager only - checked in controller)
        Route::delete('/{id}', [NotificationController::class, 'destroy']);
    });
    
    // ============================================
    // 3. ROLE-SPECIFIC ROUTES (Admin & Manager)
    // ============================================

    // Admin & Manager routes 
    Route::prefix('admin')->group(function () {
        // Applicants (Manager & Admin)
        Route::get('/applicants', [AdminController::class, 'getApplicants']);
        Route::get('/applicants/{id}', [AdminController::class, 'getApplicantDetail']);
        Route::get('/statistics', [AdminController::class, 'getStatistics']);
        
        // Update Status (Manager & Admin)
        Route::put('/applicants/{id}/status', [AdminController::class, 'updateApplicantStatus']);
        
        // Document verification
        Route::get('/applicants/{id}/documents', [AdminController::class, 'getApplicantDocuments']);
        Route::put('/documents/{id}/verify', [AdminController::class, 'updateDocumentStatus']);
    });

    // Admin only routes
    Route::prefix('admin/users')->group(function () {
        // User Management (Admin only)
        Route::post('/', [AdminController::class, 'createUser']);
        Route::get('/', [AdminController::class, 'listUsers']);
        Route::put('/{id}', [AdminController::class, 'updateUser']);
        Route::delete('/{id}', [AdminController::class, 'deleteUser']);
    });
    
});