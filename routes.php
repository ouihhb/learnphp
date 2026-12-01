<?php

use App\Router;
use App\Controllers\PublicController;
use App\Controllers\ArticlesController;
use App\Controllers\UsersController;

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

Router::get('/admin/users', [UsersController::class, 'index']);
Router::get('/admin/users/create', [UsersController::class, 'create']);
Router::post('/admin/users', [UsersController::class, 'store']);
Router::get('/admin/users/view', [UsersController::class, 'view']);
Router::get('/admin/users/edit', [UsersController::class, 'edit']);
Router::post('/admin/users/edit', [UsersController::class, 'update']);
Router::post('/admin/users/delete', [UsersController::class, 'delete']);
