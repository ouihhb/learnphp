<?php

namespace App\Controllers;

use App\Models\User;
use PDOException;

class UsersController
{
    public function index(): void
    {
        view('users/index', ['users' => User::all()]);
    }

    public function view(): void
    {
        view('users/view', ['user' => $this->findUser()]);
    }

    public function create(): void
    {
        view('users/create', ['user' => new User(), 'errors' => []]);
    }

    public function store(): void { $this->save(new User()); }

    public function edit(): void
    {
        view('users/edit', ['user' => $this->findUser(), 'errors' => []]);
    }

    public function update(): void { $this->save($this->findUser()); }

    public function delete(): void
    {
        require_csrf();
        $this->findUser()->delete();
        redirect('/admin/users');
    }

    private function findUser(): User
    {
        return User::find(request_id()) ?: abort_request(404, 'User not found.');
    }

    private function save(User $user): void
    {
        require_csrf();
        $user->name = trim(post_value('name'));
        $user->email = strtolower(trim(post_value('email')));
        $password = post_value('password');
        $errors = [];

        if ($user->name === '' || strlen($user->name) > 255) {
            $errors[] = 'Enter a name between 1 and 255 bytes.';
        }
        if (!filter_var($user->email, FILTER_VALIDATE_EMAIL) || strlen($user->email) > 255) {
            $errors[] = 'Enter a valid email address (maximum 255 bytes).';
        } else {
            foreach (User::where('email', $user->email) as $existingUser) {
                if ($existingUser->id !== $user->id) {
                    $errors[] = 'This email address is already in use.';
                }
            }
        }
        if (($user->id === null || $password !== '') && (strlen($password) < 8 || strlen($password) > 72)) {
            $errors[] = 'Use a password between 8 and 72 bytes.';
        }
        if ($password !== post_value('password_confirm')) {
            $errors[] = 'The passwords do not match.';
        }
        if ($errors) {
            $this->showErrors($user, $errors);
            return;
        }

        if ($password !== '') {
            $user->password = password_hash($password, PASSWORD_DEFAULT);
        }
        try {
            $user->save();
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }
            $this->showErrors($user, ['This email address is already in use.']);
            return;
        }
        redirect('/admin/users');
    }

    private function showErrors(User $user, array $errors): void
    {
        http_response_code(422);
        view($user->id === null ? 'users/create' : 'users/edit', compact('user', 'errors'));
    }
}
