@props(['active' => false])

<a {{ $attributes->class([
    'inline-flex h-full items-center border-b-[3px] pt-[3px] text-sm font-semibold transition-colors',
    'border-gold text-white' => $active,
    'border-transparent text-white/75 hover:text-white' => ! $active,
])->merge($active ? ['aria-current' => 'page'] : []) }}>
    {{ $slot }}
</a>
