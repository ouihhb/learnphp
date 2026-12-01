<?php $title = $article->title; include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <?php include __DIR__ . '/../partials/admin-nav.php'; ?>
    <h1><?= e($article->title) ?></h1>
    <p><?= nl2br(e($article->body)) ?></p>
    <p class="text-body-secondary">Created: <?= e($article->created_at) ?> · Updated: <?= e($article->updated_at) ?></p>
    <a class="btn btn-primary" href="/admin/articles/edit?id=<?= e($article->id) ?>">Edit article</a>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
