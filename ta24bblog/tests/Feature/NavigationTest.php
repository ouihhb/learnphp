<?php

use App\Models\User;

test('both guest menus use named routes and hide administration', function () {
    $response = $this->get(route('home'));

    $response->assertOk()->assertSeeText('Avaleht')->assertSeeText('Buttons')
        ->assertSeeText('Logi sisse')->assertSeeText('Registreeru')
        ->assertDontSeeText('Haldus')->assertDontSeeText('Logi välja')
        ->assertDontSeeText('Parent')->assertDontSeeText('Submenu')->assertDontSeeText('Item 3');
    foreach (['buttons', 'login', 'register'] as $name) {
        expect(substr_count($response->getContent(), 'href="'.route($name).'"'))->toBe(2);
    }
});

test('both authenticated menus show administration and a POST logout form', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('buttons'));

    $response->assertOk()->assertSeeText('Haldus')->assertSeeText('Profiil')
        ->assertSeeText('Dashboard')->assertSeeText('Logi välja')
        ->assertDontSeeText('Logi sisse')->assertDontSeeText('Registreeru');
    foreach (['admin.posts.index', 'admin.posts.create', 'dashboard', 'profile.edit'] as $name) {
        expect(substr_count($response->getContent(), 'href="'.route($name).'"'))->toBe(2);
    }
    expect(substr_count($response->getContent(), 'method="POST" action="'.route('logout').'"'))->toBe(2);
    expect(substr_count($response->getContent(), 'name="_token"'))->toBe(2);
});

test('active items are highlighted in both menus', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('admin.posts.index'));

    $response->assertOk();
    expect(substr_count($response->getContent(), '<summary class="menu-active">Haldus</summary>'))->toBe(2);
    expect(substr_count($response->getContent(), 'href="'.route('admin.posts.index').'" class="menu-active"'))->toBe(2);
});

test('menus resolve route names when their URLs change', function () {
    app('router')->getRoutes()->getByName('buttons')->setUri('button-examples');

    $response = $this->get(route('home'));

    $response->assertOk()->assertSee('href="'.url('button-examples').'"', false)
        ->assertDontSee('href="'.url('buttons').'"', false);
});

test('the dashboard provides a way back to the blog and post administration', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('dashboard'))->assertOk()
        ->assertSee(route('home'))->assertSee(route('admin.posts.index'));
});
