<?php

use App\Models\Post;
use App\Models\User;
use Database\Seeders\PostSeeder;

test('guests can read paginated post cards linked to public details', function () {
    $posts = Post::factory()->count(13)->create();

    $response = $this->get(route('home'));

    $response->assertOk()->assertSeeText($posts[12]->title)
        ->assertSee(route('posts.show', $posts[12]))
        ->assertDontSeeText($posts[0]->title)->assertSee('page=2', false);
    expect($response->viewData('posts'))->toHaveCount(12);
    $this->get(route('home', ['page' => 2]))->assertOk()->assertSeeText($posts[0]->title);
});

test('the public detail page includes full text and a link home', function () {
    $post = Post::factory()->create(['body' => str_repeat('Full content. ', 100).'The ending.']);

    $this->get(route('posts.show', $post))->assertOk()
        ->assertSeeText($post->title)->assertSeeText($post->body)->assertSee(route('home'));
});

test('a missing public post returns 404', function () {
    $this->get(route('posts.show', 999))->assertNotFound();
});

test('the home page explains when there are no posts', function () {
    $this->get(route('home'))->assertOk()->assertSeeText('Postitusi veel ei ole.');
});

test('post content is escaped on public and admin pages', function (string $routeName) {
    $user = User::factory()->create();
    $post = Post::factory()->create([
        'title' => '<script>alert("title")</script>',
        'body' => '<img src=x onerror=alert("body")>',
    ]);

    $response = $this->actingAs($user)->get(route($routeName, ['post' => $post]));

    $response->assertOk()->assertSee($post->title)
        ->assertDontSee($post->title, false)->assertDontSee($post->body, false);
})->with(['home', 'posts.show', 'admin.posts.index', 'admin.posts.show', 'admin.posts.edit']);

test('the post seeder provides enough sample posts to demonstrate pagination', function () {
    $this->seed(PostSeeder::class);

    $this->assertDatabaseCount('posts', 30);
    expect(Post::first()->title)->not->toBeEmpty();
    expect(Post::first()->body)->not->toBeEmpty();
});
