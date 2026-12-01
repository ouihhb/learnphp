@extends('partials.layout')
@section('content')
    <section class="mx-auto max-w-3xl px-6 py-12" x-data="{ clicks: 0 }">
        <h1 class="text-3xl font-semibold">Bootstrap primary button</h1>
        <p class="mt-3 text-base-content/70">Recreated with Tailwind utilities. Hover, hold the button down, or use Tab to see the focus ring.</p>

        <div class="mt-8 flex flex-wrap items-start gap-10">
            <div class="flex flex-col items-start gap-3">
                <span class="text-sm font-medium">Interactive</span>
                <x-bootstrap-primary-button id="primary-demo" x-on:click="clicks++">Primary</x-bootstrap-primary-button>
            </div>
            <div class="flex flex-col items-start gap-3">
                <span class="text-sm font-medium">Disabled</span>
                <x-bootstrap-primary-button id="disabled-demo" disabled x-on:click="clicks++">Primary</x-bootstrap-primary-button>
            </div>
        </div>

        <p class="mt-8" role="status" aria-live="polite">Button clicks: <span x-text="clicks">0</span></p>
        <a class="mt-6 inline-block text-blue-600 underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4"
            href="https://getbootstrap.com/docs/5.3/components/buttons/" target="_blank" rel="noopener noreferrer">Compare with the Bootstrap documentation</a>
    </section>
@endsection
