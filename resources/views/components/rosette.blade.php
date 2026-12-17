{{-- The gold rosette an adopted entry wears. Drawn here: pleated ring, two ribbon tails. Decorative; the ribbon text carries the status. --}}
@props(['label' => null])
@php
    $pts = [];
    for ($i = 0; $i < 40; $i++) {
        $r = $i % 2 ? 26.5 : 31;
        $a = M_PI * 2 * $i / 40;
        $pts[] = round(34 + $r * sin($a), 2).','.round(33 - $r * cos($a), 2);
    }
@endphp
<svg {{ $attributes->class(['rosette']) }} viewBox="0 0 68 92" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    <path d="M22 50 L12 90 L22 83 L30 91 L36 55 Z" fill="#d9961a"/>
    <path d="M46 50 L56 90 L46 83 L38 91 L32 55 Z" fill="#f2b632"/>
    <polygon points="{{ implode(' ', $pts) }}" fill="#f2b632"/>
    <circle cx="34" cy="33" r="23" fill="#ffd36b"/>
    <circle cx="34" cy="33" r="23" fill="none" stroke="#d9961a" stroke-width="1.2" stroke-dasharray="2 2.4"/>
    <circle cx="34" cy="33" r="16.5" fill="#5a1e9e"/>
    <text x="34" y="37" text-anchor="middle" font-family="Bricolage Grotesque, sans-serif" font-weight="800" font-size="11" fill="#fff">{{ $label ?? __('Home') }}</text>
</svg>
