<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#1b3358] hover:bg-[#12223c] focus:bg-[#12223c] active:bg-[#0c182a] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-[#1b3358] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
