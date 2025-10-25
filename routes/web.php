<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Coders & IA Community API',
        'version' => '1.0.0',
        'status' => 'operational',
        'documentation' => '/docs/openapi.yaml',
    ]);
});
