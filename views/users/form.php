<?php foreach ($errors as $error): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endforeach; ?>
<form method="post" action="<?= $user->id ? '/admin/users/edit?id=' . e($user->id) : '/admin/users' ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="name">Name</label>
        <input class="form-control" id="name" name="name" autocomplete="name" required maxlength="255" value="<?= e($user->name) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control" type="email" id="email" name="email" autocomplete="email" required maxlength="255" value="<?= e($user->email) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="password"><?= $user->id ? 'New password (optional)' : 'Password' ?></label>
        <input class="form-control" type="password" id="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="password-help" <?= $user->id ? '' : 'required' ?>>
        <div class="form-text" id="password-help">Use 8–72 bytes.<?= $user->id ? ' Leave both password fields blank to keep the current password.' : '' ?></div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="password_confirm">Confirm password</label>
        <input class="form-control" type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" minlength="8" maxlength="72" <?= $user->id ? '' : 'required' ?>>
    </div>
    <button class="btn btn-primary"><?= $user->id ? 'Save changes' : 'Create user' ?></button>
    <a class="btn btn-outline-secondary" href="/admin/users">Cancel</a>
</form>
