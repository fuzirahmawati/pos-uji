<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-[#B77B4B] border border-transparent rounded-lg font-semibold text-sm text-white tracking-wide hover:bg-[#684332] focus:outline-none focus:ring-2 focus:ring-[#B77B4B] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>