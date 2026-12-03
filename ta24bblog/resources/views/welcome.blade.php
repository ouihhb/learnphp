@extends('partials.layout')
@section('content')
    <section class="space-y-6">
        <h1 class="text-3xl font-bold">Postitused</h1>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($posts as $post)
                <article class="card bg-base-200 shadow-sm">
                    <div class="card-body">
                        <time class="text-sm opacity-70" datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->format('d.m.Y') }}</time>
                        <h2 class="card-title [overflow-wrap:anywhere]">{{ $post->title }}</h2>
                        <p class="[overflow-wrap:anywhere]">{{ Str::limit($post->body, 180) }}</p>
                        <div class="card-actions justify-end pt-4">
                            <a class="btn btn-primary" href="{{ route('posts.show', $post) }}">Loe edasi</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full">Postitusi veel ei ole.</p>
            @endforelse
        </div>

        {{ $posts->links() }}
    </section>
@endsection
