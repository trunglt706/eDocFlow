<?php

use App\Http\Controllers\Admin\DocumentCategoryController;
use App\Http\Controllers\Admin\DocumentTemplateController;
use App\Http\Controllers\DocumentController;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('/', '/jp');

Route::group([
    'prefix' => '{locale}',
    'where' => ['locale' => 'en|vi|jp'],
    'middleware' => [SetLocale::class],
], function () {
    Route::middleware([
        'auth:sanctum',
        config('jetstream.auth_session'),
        'verified',
    ])->group(function () {
        Route::get('/dashboard', function () {
            return Inertia::render('Dashboard');
        })->name('dashboard');

        Route::prefix('admin')->middleware(['permission:system_management'])->group(function () {
            Route::apiResource('document-categories', DocumentCategoryController::class)->except(['create', 'edit']);
            Route::apiResource('document-templates', DocumentTemplateController::class)->except(['create', 'edit']);
        });

        Route::prefix('user')->group(function () {
            Route::get('documents', [DocumentController::class, 'index'])->name('user.documents.index');
            Route::get('documents/create/{templateId}', [DocumentController::class, 'create'])
                ->middleware('permission:document_create')
                ->name('user.documents.create');
            Route::post('documents', [DocumentController::class, 'store'])
                ->middleware('permission:document_create')
                ->name('user.documents.store');
        });
    });
});
