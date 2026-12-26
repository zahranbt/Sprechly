@props(['value', 'max', 'label'])

@php $percent = $max > 0 ? min(100, round($value / $max * 100)) : 0; @endphp

<div {{ $attributes->class('h-3 overflow-hidden rounded-full bg-slate-100') }} role="progressbar" aria-label="{{ $label }}" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="{{ $max }}">
    <div class="h-full rounded-full bg-gold" style="width: {{ $percent }}%"></div>
</div>
