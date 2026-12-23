<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\CourseOutlineController;
use App\Http\Controllers\Api\V1\LessonController;
use App\Http\Controllers\Api\V1\EnrollmentController;
use App\Http\Controllers\Api\V1\LearningController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/logout', [AuthController::class, 'logout'])->middleware(['auth:sanctum', 'active.user']);
    });

    Route::get('/me', [AuthController::class, 'me'])->middleware(['auth:sanctum', 'active.user']);

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{course}', [CourseController::class, 'show']);

    Route::middleware(['auth:sanctum', 'active.user'])->group(function () {
        Route::post('/enrollments', [EnrollmentController::class, 'store']);
        Route::get('/me/enrollments', [LearningController::class, 'myLearning']);
        Route::get('/learning/courses/{course}', [LearningController::class, 'course']);
        Route::get('/learning/lessons/{lesson}', [LearningController::class, 'lesson']);
        Route::post('/learning/lessons/{lesson}/complete', [LearningController::class, 'complete']);

        Route::post('/courses', [CourseController::class, 'store']);
        Route::patch('/courses/{course}', [CourseController::class, 'update']);
        Route::put('/courses/{course}', [CourseController::class, 'update']);
        Route::delete('/courses/{course}', [CourseController::class, 'destroy']);

        Route::post('/courses/{course}/outlines', [CourseOutlineController::class, 'store']);
        Route::put('/courses/{course}/outlines/order', [CourseOutlineController::class, 'reorder']);
        Route::patch('/outlines/{outline}', [CourseOutlineController::class, 'update']);
        Route::delete('/outlines/{outline}', [CourseOutlineController::class, 'destroy']);

        Route::post('/courses/{course}/lessons', [LessonController::class, 'store']);
        Route::put('/courses/{course}/lessons/order', [LessonController::class, 'reorder']);
        Route::patch('/lessons/{lesson}', [LessonController::class, 'update']);
        Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy']);
        Route::delete('/lessons/{lesson}/attachments/{attachment}', [LessonController::class, 'destroyAttachment']);
    });

    Route::middleware(['auth:sanctum', 'active.user', 'admin'])->prefix('admin')->group(function () {
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::patch('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
    });

    Route::middleware(['auth:sanctum', 'active.user', 'admin'])->prefix('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::match(['put', 'patch'], '/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
    });
});
