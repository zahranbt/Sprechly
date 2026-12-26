@props(['status'])

@if ($status)
    <p {{ $attributes->merge(['class' => 'rounded-xl bg-navy-tint px-4 py-3 text-sm font-medium text-navy']) }} role="status">
        {{ $status }}
    </p>
@endif
