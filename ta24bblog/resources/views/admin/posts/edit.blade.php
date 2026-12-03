@extends('partials.layout')

@section('content')
    <section class="mx-auto max-w-3xl space-y-6">
        <h1 class="text-3xl font-bold">Muuda postitust</h1>
        <form class="space-y-6" method="POST" action="{{ route('admin.posts.update', $post) }}">
            @method('PUT')
            @include('admin.posts._form', ['post' => $post])
        </form>
    </section>
@endsection
