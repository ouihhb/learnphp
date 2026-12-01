<?php

// HTTP regression test: uses a temporary SQLite database, never the project database.
$root = dirname(__DIR__);
$databaseFile = tempnam(sys_get_temp_dir(), 'learnphp-test-');
$logFile = tempnam(sys_get_temp_dir(), 'learnphp-log-');
$db = new PDO('sqlite:' . $databaseFile);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec(file_get_contents($root . '/database/schema.sql'));
$socket = stream_socket_server('tcp://127.0.0.1:0');
$address = stream_socket_get_name($socket, false);
fclose($socket);
$process = proc_open([PHP_BINARY, '-S', $address, '-t', $root . '/public', $root . '/public/index.php'],
    [0 => ['pipe', 'r'], 1 => ['file', $logFile, 'a'], 2 => ['file', $logFile, 'a']], $pipes, $root,
    array_merge(getenv(), ['LEARNPHP_DSN' => 'sqlite:' . $databaseFile]));
if (!is_resource($process)) {
    throw new RuntimeException('Could not start PHP test server.');
}
fclose($pipes[0]);
$cookie = '';
$checks = 0;

function check(bool $condition, string $message): void
{
    global $checks;
    if (!$condition) { throw new RuntimeException($message); }
    $checks++;
}

function request(string $path, string $method = 'GET', array $data = []): array
{
    global $address, $cookie;
    $curl = curl_init('http://' . $address . $path);
    curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true,
        CURLOPT_TIMEOUT => 5, CURLOPT_FOLLOWLOCATION => false, CURLOPT_COOKIE => $cookie]);
    if ($method === 'POST') {
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    }
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
    $response = curl_exec($curl);
    if ($response === false) { throw new RuntimeException(curl_error($curl)); }
    $headers = substr($response, 0, curl_getinfo($curl, CURLINFO_HEADER_SIZE));
    if (preg_match('/^Set-Cookie:\s*([^;\r\n]+)/mi', $headers, $match)) { $cookie = $match[1]; }
    return ['status' => curl_getinfo($curl, CURLINFO_RESPONSE_CODE),
        'body' => substr($response, curl_getinfo($curl, CURLINFO_HEADER_SIZE))];
}

try {
    for ($attempt = 0; $attempt < 50; $attempt++) {
        $connection = @stream_socket_client('tcp://' . $address, $errno, $error, 0.1);
        if ($connection) { fclose($connection); break; }
        usleep(100000);
    }
    foreach (['/', '/tech', '/forms', '/admin/articles', '/admin/users'] as $path) {
        check(request($path)['status'] === 200, 'Page unavailable: ' . $path);
    }
    $form = request('/admin/users/create');
    preg_match('/name="csrf_token" value="([a-f0-9]+)"/', $form['body'], $match);
    check(isset($match[1]), 'CSRF field missing.');
    $token = $match[1];
    $data = ['csrf_token' => $token, 'name' => "O'Reilly <script>alert(1)</script>",
        'email' => 'student@example.test', 'password' => 'Test-password-123', 'password_confirm' => 'Test-password-123'];
    check(request('/admin/users', 'POST', array_diff_key($data, ['csrf_token' => true]))['status'] === 419, 'Missing CSRF accepted.');
    check(request('/admin/users', 'POST', [...$data, 'email' => 'not-an-email'])['status'] === 422, 'Invalid email accepted.');
    check(request('/admin/users', 'POST', [...$data, 'password_confirm' => 'wrong'])['status'] === 422, 'Password mismatch accepted.');
    check(request('/admin/users', 'POST', $data)['status'] === 303, 'User creation failed.');
    $user = $db->query('SELECT * FROM users')->fetch(PDO::FETCH_ASSOC);
    check(password_verify($data['password'], $user['password']), 'Password was not hashed correctly.');
    $id = $user['id'];
    $hash = $user['password'];
    foreach (['/admin/users', '/admin/users/view?id=' . $id, '/admin/users/edit?id=' . $id] as $path) {
        $page = request($path);
        check($page['status'] === 200, 'User page unavailable.');
        check(!str_contains($page['body'], $hash) && !str_contains($page['body'], $data['password']), 'Password leaked into HTML.');
        check(!str_contains($page['body'], '<script>alert(1)</script>'), 'User name was not escaped.');
    }
    check(request('/admin/users', 'POST', [...$data, 'email' => 'STUDENT@example.test'])['status'] === 422, 'Duplicate email accepted.');
    check(request('/admin/users/edit?id=' . $id, 'POST', [...$data, 'name' => 'Updated student', 'password' => '', 'password_confirm' => ''])['status'] === 303, 'Edit failed.');
    $updated = $db->query('SELECT * FROM users')->fetch(PDO::FETCH_ASSOC);
    check($updated['name'] === 'Updated student' && $updated['password'] === $hash, 'Blank password changed the stored hash.');
    check(request('/admin/users/edit?id=' . $id, 'POST', [...$data, 'password' => 'Changed-password', 'password_confirm' => 'Changed-password'])['status'] === 303, 'Password update failed.');
    check(password_verify('Changed-password', $db->query('SELECT password FROM users')->fetchColumn()), 'New password was not saved.');
    foreach (['999999', '0', '-1', '1%20OR%201=1', ''] as $invalidId) {
        check(request('/admin/users/view?id=' . $invalidId)['status'] === 404, 'Invalid/missing user should return 404.');
    }
    check(request('/admin/users/delete?id=' . $id)['status'] === 405, 'GET must not delete users.');
    check(request('/admin/users/delete?id=' . $id, 'POST', ['csrf_token' => 'bad'])['status'] === 419, 'Invalid CSRF accepted for deletion.');
    check((int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn() === 1, 'Rejected deletion changed data.');
    check(request('/admin/users/delete?id=' . $id, 'POST', ['csrf_token' => $token])['status'] === 303, 'Deletion failed.');
    check((int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0, 'User still present after deletion.');
    check(request('/admin/users/view?id=' . $id)['status'] === 404, 'Deleted user still visible.');
    check(str_contains(request('/admin/users')['body'], 'No users yet.'), 'Empty state missing.');

    check(request('/admin/articles', 'POST', ['csrf_token' => $token, 'title' => "Student's article", 'body' => 'Test body'])['status'] === 303, 'Article creation failed.');
    $articleId = $db->query('SELECT id FROM articles')->fetchColumn();
    check(request('/admin/articles/view?id=' . $articleId)['status'] === 200, 'Article view failed.');
    check(request('/admin/articles/edit?id=' . $articleId, 'POST', ['csrf_token' => $token, 'title' => 'Updated title', 'body' => 'Updated body'])['status'] === 303, 'Article update failed.');
    check($db->query('SELECT title FROM articles')->fetchColumn() === 'Updated title', 'Article update not persisted.');
    check(request('/admin/articles/delete?id=' . $articleId, 'POST', ['csrf_token' => $token])['status'] === 303, 'Article deletion failed.');
    check((int) $db->query('SELECT COUNT(*) FROM articles')->fetchColumn() === 0, 'Article still present.');
    echo "PASS: $checks HTTP/database checks.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, $exception->getMessage() . "\n" . file_get_contents($logFile));
    $failed = true;
} finally {
    proc_terminate($process);
    proc_close($process);
    $db = null;
    unlink($databaseFile);
    unlink($logFile);
}
exit(isset($failed) ? 1 : 0);
