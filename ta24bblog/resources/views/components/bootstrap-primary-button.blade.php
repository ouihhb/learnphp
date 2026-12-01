<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'inline-block cursor-pointer select-none rounded-[0.375rem] border border-[#0d6efd] bg-[#0d6efd] px-3 py-1.5 text-center align-middle text-base leading-6 font-normal text-white shadow-none transition-[color,background-color,border-color,box-shadow] duration-150 ease-in-out enabled:hover:border-[#0a58ca] enabled:hover:bg-[#0b5ed7] enabled:focus-visible:border-[#0a58ca] enabled:focus-visible:bg-[#0b5ed7] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#3184fd]/50 enabled:active:border-[#0a53be] enabled:active:bg-[#0a58ca] disabled:pointer-events-none disabled:opacity-[0.65] motion-reduce:transition-none',
]) }}>{{ $slot }}</button>
