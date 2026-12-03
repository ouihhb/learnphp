@csrf

@php
    $title = old('title', $post->title ?? '');
    $body = old('body', $post->body ?? '');
@endphp

<div class="space-y-2">
    <label class="block font-medium" for="title">Pealkiri</label>
    <input id="title" name="title" type="text" required maxlength="255"
        value="{{ is_string($title) ? $title : '' }}"
        class="input w-full @error('title') input-error @enderror"
        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
    @error('title')
        <p id="title-error" class="text-sm text-error">{{ $message }}</p>
    @enderror
</div>

<div class="space-y-2">
    <label class="block font-medium" for="body">Sisu</label>
    <textarea id="body" name="body" rows="12" required
        class="textarea min-h-64 w-full @error('body') textarea-error @enderror"
        @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ is_string($body) ? $body : '' }}</textarea>
    @error('body')
        <p id="body-error" class="text-sm text-error">{{ $message }}</p>
    @enderror
</div>

<div class="flex flex-wrap gap-3">
    <button class="btn btn-primary" type="submit">Salvesta</button>
    <a class="btn btn-ghost" href="{{ route('admin.posts.index') }}">Tagasi</a>
</div>
