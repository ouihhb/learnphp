<?php

function dump(...$vars)
{
    echo '<pre>';
    var_dump(...$vars);
    echo '</pre>';
}

function view($viewName, $variables = []) {
    if (!empty($variables)) {
        extract($variables);
    }
    $viewPath = __DIR__ . "/views/{$viewName}.php";
    include $viewPath;
}

function e(mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never {
    header('Location: ' . $path, true, 303);
    exit;
}

function abort_request(int $status, string $message): never {
    http_response_code($status);
    view('errors', compact('status', 'message'));
    exit;
}

function request_id(): int {
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false || $id === null) {
        abort_request(404, 'Record not found.');
    }
    return $id;
}

function post_value(string $key): string {
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}

function csrf_token(): string {
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function require_csrf(): void {
    if (!hash_equals(csrf_token(), post_value('csrf_token'))) {
        abort_request(419, 'The form expired. Reload the page and try again.');
    }
}
