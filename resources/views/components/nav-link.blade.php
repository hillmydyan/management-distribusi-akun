@props(['active'])

@php
$classes = ($active ?? false)
            ? 'text-sm text-white bg-white/[0.08] px-3 py-1.5 rounded-lg ring-1 ring-white/10 shadow-[0_0_16px_rgba(99,102,241,0.15)] flex items-center'
            : 'text-sm text-slate-400 hover:text-white px-3 py-1.5 rounded-lg hover:bg-white/[0.06] transition-colors duration-200 flex items-center';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
