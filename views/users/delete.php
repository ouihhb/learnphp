<form method="post" action="/admin/users/delete?id=<?= e($user->id) ?>" onsubmit="return confirm('Delete this user? This cannot be undone.');">
    <?= csrf_field() ?>
    <button class="btn btn-outline-danger btn-sm" type="submit" aria-label="Delete <?= e($user->name) ?>">Delete</button>
</form>
