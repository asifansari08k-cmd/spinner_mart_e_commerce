@props(['category' => '', 'label' => 'Toy'])

@php
    $kind = match (true) {
        str_contains($category, 'rc-car') => 'car',
        str_contains($category, 'plush') => 'plush',
        str_contains($category, 'action') => 'robot',
        str_contains($category, 'building') => 'blocks',
        str_contains($category, 'stem') => 'rocket',
        str_contains($category, 'board') => 'puzzle',
        str_contains($category, 'baby') => 'rattle',
        str_contains($category, 'pretend') => 'blocks',
        default => 'toy',
    };
@endphp

<div {{ $attributes->merge(['class' => 'toy-placeholder toy-placeholder-' . $kind]) }} role="img" aria-label="{{ $label }}">
    <svg viewBox="0 0 180 140" aria-hidden="true" focusable="false">
        @if($kind === 'car')
        <path d="M35 80h110l-12-31a14 14 0 0 0-13-9H67a15 15 0 0 0-12 6L35 80Z" fill="#f7ad38"/>
        <path d="m66 48-15 29h35V43H68zM91 43v34h39l-11-28a10 10 0 0 0-9-6z" fill="#a8e8ee"/>
        <rect x="28" y="76" width="124" height="26" rx="12" fill="#e75c55"/><circle cx="59" cy="104" r="15" fill="#33465a"/><circle cx="123" cy="104" r="15" fill="#33465a"/>
        @elseif($kind === 'plush')
        <circle cx="58" cy="52" r="20" fill="#bc8566"/><circle cx="122" cy="52" r="20" fill="#bc8566"/><circle cx="90" cy="75" r="43" fill="#d9a17e"/>
        <ellipse cx="90" cy="121" rx="43" ry="24" fill="#bc8566"/><circle cx="75" cy="72" r="4" fill="#33465a"/><circle cx="105" cy="72" r="4" fill="#33465a"/><ellipse cx="90" cy="87" rx="10" ry="7" fill="#f1c8a4"/>
        @elseif($kind === 'robot')
        <rect x="51" y="34" width="78" height="74" rx="20" fill="#6c82e8"/><rect x="61" y="48" width="58" height="30" rx="12" fill="#c4f3ed"/>
        <circle cx="77" cy="63" r="5" fill="#33465a"/><circle cx="103" cy="63" r="5" fill="#33465a"/><path d="M78 91h24m-48-30H35m94 0h16M75 109v15m30-15v15" stroke="#33465a" stroke-width="8" stroke-linecap="round"/>
        @elseif($kind === 'blocks')
        <rect x="34" y="76" width="50" height="43" rx="8" fill="#f26f5c"/><rect x="84" y="76" width="62" height="43" rx="8" fill="#6c82e8"/>
        <rect x="59" y="31" width="61" height="45" rx="8" fill="#65c6a9"/><circle cx="70" cy="45" r="7" fill="#c7f1df"/><circle cx="106" cy="45" r="7" fill="#c7f1df"/>
        @elseif($kind === 'rocket')
        <path d="M90 24c24 18 35 42 29 72l-29 22-29-22c-6-30 5-54 29-72Z" fill="#f26f5c"/>
        <circle cx="90" cy="64" r="13" fill="#a8e8ee"/><path d="m61 84-20 24 26-3m52-21 20 24-26-3M81 119l9 17 9-17" fill="#f7ad38"/>
        @elseif($kind === 'puzzle')
        <path d="M44 42h37c-7 18 21 18 14 0h41v38c-18-7-18 21 0 14v27H98c7-18-21-18-14 0H44V91c18 7 18-21 0-14V42Z" fill="#6c82e8"/>
        <circle cx="63" cy="61" r="5" fill="#fff"/><circle cx="117" cy="111" r="5" fill="#fff"/>
        @elseif($kind === 'rattle')
        <circle cx="90" cy="55" r="34" fill="#f7ad38"/><circle cx="90" cy="55" r="17" fill="#fff1bd"/><path d="M77 83h26l12 36H65z" fill="#65c6a9"/><path d="M71 103h38" stroke="#fff" stroke-width="6" stroke-linecap="round"/>
        @else
        <rect x="44" y="71" width="92" height="49" rx="12" fill="#65c6a9"/><circle cx="68" cy="70" r="22" fill="#f26f5c"/><circle cx="112" cy="70" r="22" fill="#f7ad38"/><circle cx="68" cy="70" r="7" fill="#fff1bd"/><circle cx="112" cy="70" r="7" fill="#fff1bd"/>
        @endif
    </svg>
    @if($label)
    <span>{{ $label }}</span>
    @endif
</div>
