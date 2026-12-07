@if ($paginator->hasPages())
    <nav aria-label="{{ __('Pagination Navigation') }}">
        <div class="join flex sm:hidden">
            @if ($paginator->onFirstPage())
                <button type="button" class="join-item btn btn-outline btn-disabled flex-1" disabled>
                    {!! __('pagination.previous') !!}
                </button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="join-item btn btn-outline flex-1">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="join-item btn btn-outline flex-1">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <button type="button" class="join-item btn btn-outline btn-disabled flex-1" disabled>
                    {!! __('pagination.next') !!}
                </button>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:gap-2 sm:items-center sm:justify-between">

            <div>
                <p class="text-sm leading-5 text-base-content">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="font-medium">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="font-medium">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('of') !!}
                    <span class="font-medium">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            <div>
                <div class="join">

                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <button class="join-item btn" disabled>«</button>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            class="join-item btn"
                            aria-label="{{ __('pagination.previous') }}">
«
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <button class="join-item btn btn-disabled">{{ $element }}</button>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <button class="join-item btn btn-primary">{{ $page }}</button>

                                @else
                                    <a href="{{ $url }}"
                                       class="join-item btn"
                                        aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                            class="join-item btn">
                            »
                        </a>
                    @else
                        <button class="join-item btn" disabled>»</button>
                    @endif
                </div>
            </div>
        </div>
    </nav>
@endif
