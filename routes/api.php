<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Plataforma de Cursos (Mini-Udemy)
|--------------------------------------------------------------------------
|
| Rutas públicas (sin autenticación):
| - POST /register  - Registro de usuarios
| - POST /login     - Login
|
| Rutas protegidas (requieren token Sanctum):
| - Cursos: GET (todos), GET /{id} (ver detalle)
| - Inscripciones: GET (mis cursos), POST /{course} (inscribirse)
|
| Rutas solo Admin:
| - CRUD completo de cursos (POST, PUT, DELETE)
| - GET /users - Ver todos los usuarios
|
*/

Route::prefix('v1')->group(function (): void {
    // ========== RUTAS PÚBLICAS ==========
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // ========== RUTAS PROTEGIDAS (autenticadas) ==========
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout']);

        // Cursos: todos pueden ver listado y detalle
        Route::get('/courses', [CourseController::class, 'index']);
        Route::get('/courses/{course}', [CourseController::class, 'show']);

        // Inscripciones: estudiantes ven sus cursos e inscribirse
        Route::get('/my-courses', [EnrollmentController::class, 'index']);
        Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store']);

        // ========== RUTAS SOLO ADMIN ==========
        Route::middleware('admin')->group(function (): void {
            Route::post('/courses', [CourseController::class, 'store']);
            Route::put('/courses/{course}', [CourseController::class, 'update']);
            Route::delete('/courses/{course}', [CourseController::class, 'destroy']);
            Route::get('/users', [UserController::class, 'index']);
        });
    });
});
