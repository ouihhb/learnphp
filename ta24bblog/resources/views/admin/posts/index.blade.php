@extends('partials.layout')

@section('content')
    <section class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-3xl font-bold">Postituste haldus</h1>
            <a class="btn btn-primary" href="{{ route('admin.posts.create') }}">Uus postitus</a>
        </div>

        <div class="overflow-x-auto rounded-box border border-base-300">
            <table class="table table-zebra">
                <caption class="sr-only">Postituste nimekiri</caption>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Pealkiri</th>
                        <th scope="col">Loodud</th>
                        <th scope="col">Tegevused</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td class="min-w-48 max-w-lg [overflow-wrap:anywhere]">{{ $post->title }}</td>
                            <td class="whitespace-nowrap">{{ $post->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="flex gap-2">
                                    <a class="btn btn-ghost btn-sm" href="{{ route('admin.posts.show', $post) }}">Vaata</a>
                                    <a class="btn btn-outline btn-sm" href="{{ route('admin.posts.edit', $post) }}">Muuda</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Kustutan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-error btn-sm" type="submit">Kustuta</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Postitusi veel ei ole. Lisa esimene postitus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $posts->links() }}
    </section>
@endsection
