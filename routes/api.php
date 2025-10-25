<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HealthController;

Route::get('/health', [HealthController::class, 'index'])->name('health');

Route::prefix('v1')->group(function () {
    
    // Auth endpoints - Módulo 1 (stub)
    Route::prefix('auth')->group(function () {
        Route::post('/register', fn() => response()->json(['message' => 'Register endpoint - To be implemented in Module 1']))->name('auth.register');
        Route::post('/login', fn() => response()->json(['message' => 'Login endpoint - To be implemented in Module 1']))->name('auth.login');
        Route::post('/refresh', fn() => response()->json(['message' => 'Refresh endpoint - To be implemented in Module 1']))->name('auth.refresh');
        Route::post('/logout', fn() => response()->json(['message' => 'Logout endpoint - To be implemented in Module 1']))->name('auth.logout');
        Route::post('/forgot-password', fn() => response()->json(['message' => 'Forgot password endpoint - To be implemented in Module 1']))->name('auth.forgot-password');
        
        Route::middleware('jwt.auth')->group(function () {
            Route::get('/profile', fn() => response()->json(['message' => 'Profile endpoint - To be implemented in Module 1']))->name('auth.profile');
            Route::put('/profile', fn() => response()->json(['message' => 'Update profile endpoint - To be implemented in Module 1']))->name('auth.profile.update');
        });
    });

    // Resources endpoints - Módulo 2 (stub)
    Route::prefix('resources')->group(function () {
        Route::get('/', fn() => response()->json(['message' => 'List resources - To be implemented in Module 2']))->name('resources.index');
        Route::get('/{id}', fn($id) => response()->json(['message' => "Get resource {$id} - To be implemented in Module 2"]))->name('resources.show');
        Route::get('/search', fn() => response()->json(['message' => 'Search resources - To be implemented in Module 2']))->name('resources.search');
        
        Route::middleware('jwt.auth')->group(function () {
            Route::post('/', fn() => response()->json(['message' => 'Create resource - To be implemented in Module 2']))->name('resources.store');
            Route::put('/{id}', fn($id) => response()->json(['message' => "Update resource {$id} - To be implemented in Module 2"]))->name('resources.update');
            Route::delete('/{id}', fn($id) => response()->json(['message' => "Delete resource {$id} - To be implemented in Module 2"]))->name('resources.destroy');
            Route::post('/{id}/like', fn($id) => response()->json(['message' => "Like resource {$id} - To be implemented in Module 2"]))->name('resources.like');
        });
    });

    // Events endpoints - Módulo 3 (stub)
    Route::prefix('events')->group(function () {
        Route::get('/', fn() => response()->json(['message' => 'List events - To be implemented in Module 3']))->name('events.index');
        Route::get('/{id}', fn($id) => response()->json(['message' => "Get event {$id} - To be implemented in Module 3"]))->name('events.show');
        Route::get('/calendar/{year}/{month}', fn($year, $month) => response()->json(['message' => "Calendar {$year}/{$month} - To be implemented in Module 3"]))->name('events.calendar');
        
        Route::middleware('jwt.auth')->group(function () {
            Route::post('/', fn() => response()->json(['message' => 'Create event - To be implemented in Module 3']))->name('events.store');
            Route::put('/{id}', fn($id) => response()->json(['message' => "Update event {$id} - To be implemented in Module 3"]))->name('events.update');
            Route::delete('/{id}', fn($id) => response()->json(['message' => "Delete event {$id} - To be implemented in Module 3"]))->name('events.destroy');
            Route::post('/{id}/register', fn($id) => response()->json(['message' => "Register to event {$id} - To be implemented in Module 3"]))->name('events.register');
        });
    });

    // Members endpoints - Módulo 4 (stub)
    Route::prefix('members')->group(function () {
        Route::get('/', fn() => response()->json(['message' => 'List members - To be implemented in Module 4']))->name('members.index');
        Route::get('/{id}', fn($id) => response()->json(['message' => "Get member {$id} - To be implemented in Module 4"]))->name('members.show');
        Route::get('/search', fn() => response()->json(['message' => 'Search members - To be implemented in Module 4']))->name('members.search');
        
        Route::middleware('jwt.auth')->group(function () {
            Route::put('/{id}', fn($id) => response()->json(['message' => "Update member {$id} - To be implemented in Module 4"]))->name('members.update');
            Route::post('/{id}/follow', fn($id) => response()->json(['message' => "Follow member {$id} - To be implemented in Module 4"]))->name('members.follow');
            Route::get('/{id}/followers', fn($id) => response()->json(['message' => "Get followers of member {$id} - To be implemented in Module 4"]))->name('members.followers');
        });
    });

    // Repositories endpoints - Módulo 5 (stub)
    Route::prefix('repositories')->group(function () {
        Route::get('/', fn() => response()->json(['message' => 'List repositories - To be implemented in Module 5']))->name('repositories.index');
        Route::get('/{id}', fn($id) => response()->json(['message' => "Get repository {$id} - To be implemented in Module 5"]))->name('repositories.show');
        Route::get('/{id}/stats', fn($id) => response()->json(['message' => "Get stats of repository {$id} - To be implemented in Module 5"]))->name('repositories.stats');
        
        Route::middleware('jwt.auth')->group(function () {
            Route::post('/', fn() => response()->json(['message' => 'Create repository - To be implemented in Module 5']))->name('repositories.store');
            Route::get('/{id}/sync', fn($id) => response()->json(['message' => "Sync repository {$id} - To be implemented in Module 5"]))->name('repositories.sync');
        });
    });

    // AI endpoints - Módulo 6 (stub)
    Route::prefix('ai')->middleware('jwt.auth')->group(function () {
        Route::post('/search', fn() => response()->json(['message' => 'AI search - To be implemented in Module 6']))->name('ai.search');
        Route::post('/summarize', fn() => response()->json(['message' => 'AI summarize - To be implemented in Module 6']))->name('ai.summarize');
        Route::get('/suggestions', fn() => response()->json(['message' => 'AI suggestions - To be implemented in Module 6']))->name('ai.suggestions');
        Route::post('/chat', fn() => response()->json(['message' => 'AI chat - To be implemented in Module 6']))->name('ai.chat');
    });
    
});
