@props(['active' => false])

<a {{ $attributes->class([
    'block w-full border-l-4 px-4 py-3 text-base font-semibold',
    'border-gold bg-white/10 text-white' => $active,
    'border-transparent text-white/80 hover:bg-white/5 hover:text-white' => ! $active,
])->merge($active ? ['aria-current' => 'page'] : []) }}>
    {{ $slot }}
</a>
