<?php $title = 'Articles'; include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <?php include __DIR__ . '/../partials/admin-nav.php'; ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Articles</h1><a href="/admin/articles/create" class="btn btn-primary">New article</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th>ID</th><th>Title</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($articles as $article): ?>
                <tr>
                    <td><?= e($article->id) ?></td><td><?= e($article->title) ?></td><td><?= e($article->created_at) ?></td>
                    <td class="d-flex gap-2">
                        <a class="btn btn-outline-primary btn-sm" href="/admin/articles/view?id=<?= e($article->id) ?>">View</a>
                        <a class="btn btn-outline-secondary btn-sm" href="/admin/articles/edit?id=<?= e($article->id) ?>">Edit</a>
                        <form method="post" action="/admin/articles/delete?id=<?= e($article->id) ?>" onsubmit="return confirm('Delete this article?');">
                            <?= csrf_field() ?><button class="btn btn-outline-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$articles): ?><tr><td colspan="4">No articles yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
