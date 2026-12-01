<?php $title = 'User: ' . $user->name; include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <?php include __DIR__ . '/../partials/admin-nav.php'; ?>
    <h1><?= e($user->name) ?></h1>
    <table class="table">
        <tbody>
            <tr><th scope="row">ID</th><td><?= e($user->id) ?></td></tr>
            <tr><th scope="row">Name</th><td><?= e($user->name) ?></td></tr>
            <tr><th scope="row">Email</th><td><?= e($user->email) ?></td></tr>
            <tr><th scope="row">Created</th><td><?= e($user->created_at) ?></td></tr>
            <tr><th scope="row">Updated</th><td><?= e($user->updated_at) ?></td></tr>
        </tbody>
    </table>
    <div class="d-flex gap-2">
        <a class="btn btn-primary" href="/admin/users/edit?id=<?= e($user->id) ?>">Edit user</a>
        <a class="btn btn-outline-secondary" href="/admin/users">Back to users</a>
        <?php include __DIR__ . '/delete.php'; ?>
    </div>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
