<?php

use Illuminate\Support\Facades\Route;

// Redirigir la raíz al panel de Filament
Route::redirect('/', '/admin');

// Si quieres exponer otras rutas públicas puedes añadirlas aquí.
