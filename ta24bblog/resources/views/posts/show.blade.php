@extends('partials.layout')

@section('content')
    <article class="mx-auto max-w-3xl space-y-6">
        <a class="btn btn-ghost" href="{{ route('home') }}">Tagasi avalehele</a>
        <h1 class="text-3xl font-bold [overflow-wrap:anywhere]">{{ $post->title }}</h1>
        <time class="text-sm opacity-70" datetime="{{ $post->created_at->toIso8601String() }}">{{ $post->created_at->format('d.m.Y H:i') }}</time>
        <div class="whitespace-pre-wrap [overflow-wrap:anywhere] leading-relaxed">{{ $post->body }}</div>
    </article>
@endsection
