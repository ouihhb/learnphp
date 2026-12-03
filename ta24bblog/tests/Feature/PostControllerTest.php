<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;

describe('access', function () {
    test('guests are redirected to login without changing posts', function (string $method, string $action) {
        $post = Post::factory()->create(['title' => 'Original title', 'body' => 'Original body']);
        $parameters = in_array($action, ['show', 'edit', 'update', 'destroy']) ? ['post' => $post] : [];

        $response = $this->{$method}(route('admin.posts.'.$action, $parameters), [
            'title' => 'Unauthorized title',
            'body' => 'Unauthorized body',
        ]);

        $response->assertRedirectToRoute('login');
        $this->assertDatabaseCount('posts', 1);
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Original title', 'body' => 'Original body']);
    })->with([
        'list' => ['get', 'index'],
        'create form' => ['get', 'create'],
        'store' => ['post', 'store'],
        'show' => ['get', 'show'],
        'edit form' => ['get', 'edit'],
        'update' => ['put', 'update'],
        'delete' => ['delete', 'destroy'],
    ]);

    test('missing posts return 404', function (string $method, string $action) {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->{$method}(route('admin.posts.'.$action, 999), [
            'title' => 'Title',
            'body' => 'Body',
        ]);

        $response->assertNotFound();
        $this->assertDatabaseCount('posts', 0);
    })->with([
        'show' => ['get', 'show'],
        'edit' => ['get', 'edit'],
        'update' => ['put', 'update'],
        'delete' => ['delete', 'destroy'],
    ]);
});

describe('reading posts', function () {
    test('the list displays twenty newest posts with pagination and actions', function () {
        $user = User::factory()->create();
        $posts = Post::factory()->count(21)->sequence(
            fn (Sequence $sequence) => ['created_at' => now()->subMinutes($sequence->index)],
        )->create();

        $response = $this->actingAs($user)->get(route('admin.posts.index'));

        $response->assertOk()
            ->assertSeeTextInOrder([$posts[0]->title, $posts[19]->title])
            ->assertDontSeeText($posts[20]->title)
            ->assertSee('page=2', false)
            ->assertSee(route('admin.posts.create'))
            ->assertSee(route('admin.posts.show', $posts[0]))
            ->assertSee(route('admin.posts.edit', $posts[0]))
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee('name="_token"', false);
        expect($response->viewData('posts'))->toHaveCount(20);

        $this->get(route('admin.posts.index', ['page' => 2]))
            ->assertOk()->assertSeeText($posts[20]->title)->assertDontSeeText($posts[0]->title);
    });

    test('an empty list offers post creation', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.posts.index'))
            ->assertOk()->assertSeeText('Postitusi veel ei ole.')
            ->assertSee(route('admin.posts.create'));
    });

    test('the detail view displays the full post and navigation', function () {
        $user = User::factory()->create();
        $post = Post::factory()->create(['body' => str_repeat('Full content. ', 100).'Final sentence.']);

        $this->actingAs($user)->get(route('admin.posts.show', $post))
            ->assertOk()->assertSeeText($post->title)->assertSeeText($post->body)
            ->assertSee(route('admin.posts.edit', $post))->assertSee(route('admin.posts.index'));
    });
});

describe('writing posts', function () {
    test('the create form has named action and labelled fields', function () {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.posts.create'))
            ->assertOk()->assertSee('action="'.route('admin.posts.store').'"', false)
            ->assertSee('name="title"', false)->assertSee('name="body"', false)
            ->assertSee('name="_token"', false);
    });

    test('valid posts are created using only validated attributes', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.posts.store'), [
            'title' => str_repeat('A', 255),
            'body' => 'My first post.',
            'id' => 999,
            'created_at' => '2000-01-01 00:00:00',
        ]);

        $response->assertSessionHasNoErrors()->assertRedirectToRoute('admin.posts.index')
            ->assertSessionHas('status', 'Postitus lisatud');
        $this->assertDatabaseHas('posts', ['title' => str_repeat('A', 255), 'body' => 'My first post.']);
        $this->assertDatabaseMissing('posts', ['id' => 999]);
        $this->assertDatabaseMissing('posts', ['created_at' => '2000-01-01 00:00:00']);
        $this->get(route('admin.posts.index'))->assertOk()
            ->assertSeeText('Postitus lisatud')->assertSee('role="status"', false);
    });

    test('the edit form is prefilled and submits a PUT request', function () {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $this->actingAs($user)->get(route('admin.posts.edit', $post))
            ->assertOk()->assertSee('action="'.route('admin.posts.update', $post).'"', false)
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('value="'.e($post->title).'"', false)->assertSeeText($post->body);
    });

    test('valid updates change only the requested post and permitted fields', function () {
        $user = User::factory()->create();
        $post = Post::factory()->create(['created_at' => '2026-01-01 12:00:00']);
        $other = Post::factory()->create(['title' => 'Another post']);

        $response = $this->actingAs($user)->put(route('admin.posts.update', $post), [
            'title' => 'Updated title',
            'body' => 'Updated body',
            'id' => $other->id,
            'created_at' => '2000-01-01 00:00:00',
        ]);

        $response->assertSessionHasNoErrors()->assertRedirectToRoute('admin.posts.index')
            ->assertSessionHas('status', 'Postitus muudetud');
        $this->assertDatabaseHas('posts', [
            'id' => $post->id, 'title' => 'Updated title', 'body' => 'Updated body',
            'created_at' => '2026-01-01 12:00:00',
        ]);
        $this->assertDatabaseHas('posts', ['id' => $other->id, 'title' => 'Another post']);
    });

    test('invalid input shows validation errors without changing posts', function (string $action, array $input, array $errors) {
        $user = User::factory()->create();
        $post = Post::factory()->create(['title' => 'Original title', 'body' => 'Original body']);
        $method = $action === 'store' ? 'post' : 'put';
        $target = $action === 'store' ? route('admin.posts.store') : route('admin.posts.update', $post);
        $form = $action === 'store' ? route('admin.posts.create') : route('admin.posts.edit', $post);

        $response = $this->actingAs($user)->from($form)->{$method}($target, $input);

        $response->assertRedirect($form)->assertSessionHasErrors($errors);
        $this->assertDatabaseCount('posts', 1);
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Original title', 'body' => 'Original body']);
        $this->withCookie(config('session.cookie'), session()->getId())->get($form)
            ->assertOk()->assertSeeText(array_values($errors));
    })->with(['store', 'update'])->with([
        'missing fields' => [[], [
            'title' => 'The title field is required.',
            'body' => 'The body field is required.',
        ]],
        'title too long' => [['title' => str_repeat('A', 256), 'body' => 'Body'], [
            'title' => 'The title field must not be greater than 255 characters.',
        ]],
        'non-string title' => [['title' => ['invalid'], 'body' => 'Body'], [
            'title' => 'The title field must be a string.',
        ]],
        'non-string body' => [['title' => 'Title', 'body' => ['invalid']], [
            'body' => 'The body field must be a string.',
        ]],
    ]);

    test('invalid submissions keep typed text and display errors below fields', function (string $action) {
        $user = User::factory()->create();
        $post = Post::factory()->create(['title' => 'Stored title']);
        $method = $action === 'store' ? 'post' : 'put';
        $target = $action === 'store' ? route('admin.posts.store') : route('admin.posts.update', $post);
        $form = $action === 'store' ? route('admin.posts.create') : route('admin.posts.edit', $post);

        $response = $this->actingAs($user)->from($form)->{$method}($target, [
            'title' => 'Unsaved title',
            'body' => '',
        ]);

        $response->assertRedirect($form)->assertSessionHasInput('title', 'Unsaved title')->assertSessionHasErrors(['body']);
        $this->withCookie(config('session.cookie'), session()->getId())->get($form)->assertOk()
            ->assertSee('value="Unsaved title"', false)
            ->assertSeeText('The body field is required.')
            ->assertSee('id="body-error"', false);
    })->with(['store', 'update']);
});

describe('deleting posts', function () {
    test('deletion removes only the chosen post and redirects with a message', function () {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        $other = Post::factory()->create();

        $response = $this->actingAs($user)->delete(route('admin.posts.destroy', $post));

        $response->assertRedirectToRoute('admin.posts.index')
            ->assertSessionHas('status', 'Postitus kustutatud');
        $this->assertModelMissing($post);
        $this->assertModelExists($other);
    });
});
