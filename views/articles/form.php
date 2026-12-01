<?php $title = $article->id ? 'Edit article' : 'New article'; include __DIR__ . '/../partials/header.php'; ?>
<main class="container py-4">
    <?php include __DIR__ . '/../partials/admin-nav.php'; ?>
    <h1><?= e($title) ?></h1>
    <?php foreach ($errors as $error): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endforeach; ?>
    <form method="post" action="<?= $article->id ? '/admin/articles/edit?id=' . e($article->id) : '/admin/articles' ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="title">Title</label><input class="form-control" id="title" name="title" required maxlength="255" value="<?= e($article->title) ?>"></div>
        <div class="mb-3"><label class="form-label" for="body">Content</label><textarea class="form-control" id="body" name="body" rows="8"><?= e($article->body) ?></textarea></div>
        <button class="btn btn-primary">Save article</button>
        <a class="btn btn-outline-secondary" href="/admin/articles">Cancel</a>
    </form>
</main>
<?php include __DIR__ . '/../partials/footer.php'; ?>
