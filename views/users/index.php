<?php $title = 'Users'; include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <?php include __DIR__ . '/../partials/admin-nav.php'; ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Users</h1><a class="btn btn-primary" href="/admin/users/create">New user</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= e($user->id) ?></td><td><?= e($user->name) ?></td><td><?= e($user->email) ?></td><td><?= e($user->created_at) ?></td>
                    <td><div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-outline-primary btn-sm" href="/admin/users/view?id=<?= e($user->id) ?>">View</a>
                        <a class="btn btn-outline-secondary btn-sm" href="/admin/users/edit?id=<?= e($user->id) ?>">Edit</a>
                        <?php include __DIR__ . '/delete.php'; ?>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?><tr><td colspan="5">No users yet. Create your first user above.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
