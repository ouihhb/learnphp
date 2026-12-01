<?php

use App\Router;
use App\Controllers\PublicController;
use App\Controllers\ArticlesController;

Router::addRoute('/', [PublicController::class, 'index']);

Router::addRoute('/us', [PublicController::class, 'us']);

Router::addRoute('/tech', [PublicController::class, 'tech']);

Router::addRoute('/forms', [PublicController::class, 'forms']);

Router::addRoute('/answer', [PublicController::class, 'answer']);
Router::post('/answer', [PublicController::class, 'answer']);

Router::get('/admin/articles', [ArticlesController::class, 'index']);
Router::get('/admin/articles/create', [ArticlesController::class, 'create']);
Router::post('/admin/articles', [ArticlesController::class, 'store']);
Router::get('/admin/articles/view', [ArticlesController::class, 'view']);
Router::get('/admin/articles/edit', [ArticlesController::class, 'edit']);
Router::post('/admin/articles/edit', [ArticlesController::class, 'update']);
Router::post('/admin/articles/delete', [ArticlesController::class, 'delete']);
