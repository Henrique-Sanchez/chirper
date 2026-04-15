<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-xl border border-transparent bg-indigo-600 px-4 py-2 font-semibold text-xs uppercase tracking-widest text-white shadow-sm shadow-indigo-200 transition ease-in-out duration-150 hover:bg-indigo-500 focus:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-indigo-700']) }}>
    {{ $slot }}
</button>
