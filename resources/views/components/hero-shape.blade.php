@props(['box' => '0 0 1215 703', 'uid' => 'd', 'align' => 'xMaxYMax slice'])

<svg {{ $attributes }} viewBox="{{ $box }}" preserveAspectRatio="{{ $align }}" fill="none" aria-hidden="true">
    <defs>
        <radialGradient id="{{ $uid }}-ambient" cx="980" cy="400" r="560" gradientUnits="userSpaceOnUse">
            <stop stop-color="#1458e0" stop-opacity=".34" />
            <stop offset="1" stop-color="#1458e0" stop-opacity="0" />
        </radialGradient>

        <linearGradient id="{{ $uid }}-body" x1="1215" y1="128" x2="585" y2="703" gradientUnits="userSpaceOnUse">
            <stop stop-color="#1a6cf5" stop-opacity=".62" />
            <stop offset=".55" stop-color="#0c3bb0" stop-opacity=".38" />
            <stop offset="1" stop-color="#071a57" stop-opacity=".1" />
        </linearGradient>

        <linearGradient id="{{ $uid }}-band" x1="1215" y1="128" x2="585" y2="640" gradientUnits="userSpaceOnUse">
            <stop stop-color="#5aaeff" stop-opacity=".7" />
            <stop offset=".6" stop-color="#2f84ff" stop-opacity=".3" />
            <stop offset="1" stop-color="#2f84ff" stop-opacity="0" />
        </linearGradient>

        <linearGradient id="{{ $uid }}-edge" x1="1215" y1="128" x2="585" y2="640" gradientUnits="userSpaceOnUse">
            <stop stop-color="#7cc4ff" />
            <stop offset=".6" stop-color="#2f84ff" stop-opacity=".85" />
            <stop offset="1" stop-color="#2f84ff" stop-opacity="0" />
        </linearGradient>

        <radialGradient id="{{ $uid }}-disc" cx="950" cy="440" r="250" gradientUnits="userSpaceOnUse">
            <stop stop-color="#2e88ff" stop-opacity=".14" />
            <stop offset="1" stop-color="#2e88ff" stop-opacity=".02" />
        </radialGradient>

        <linearGradient id="{{ $uid }}-ring" x1="700" y1="440" x2="1180" y2="300" gradientUnits="userSpaceOnUse">
            <stop stop-color="#4aa3ff" stop-opacity=".45" />
            <stop offset=".65" stop-color="#4aa3ff" stop-opacity=".12" />
            <stop offset="1" stop-color="#4aa3ff" stop-opacity="0" />
        </linearGradient>

        <filter id="{{ $uid }}-blur" x="-20%" y="-20%" width="140%" height="140%">
            <feGaussianBlur stdDeviation="9" />
        </filter>
    </defs>

    {{-- soft ambient light --}}
    <circle cx="980" cy="400" r="560" fill="url(#{{ $uid }}-ambient)" />

    {{-- wave body --}}
    <path d="M1215 128C1118 170 1018 238 944 330C880 410 780 590 585 640C690 688 850 703 1000 703H1215Z"
          fill="url(#{{ $uid }}-body)" />

    {{-- thick glowing band along the wave edge --}}
    <path d="M1215 128C1118 170 1018 238 944 330C880 410 780 590 585 640"
          stroke="url(#{{ $uid }}-band)" stroke-width="34" filter="url(#{{ $uid }}-blur)" />

    {{-- disc behind the head: almost transparent, faint ring --}}
    <circle cx="950" cy="440" r="250" fill="url(#{{ $uid }}-disc)" />
    <circle cx="950" cy="440" r="250" stroke="url(#{{ $uid }}-ring)" stroke-width="1.5" />

    {{-- crisp wave edge + a thin parallel edge --}}
    <path d="M1215 128C1118 170 1018 238 944 330C880 410 780 590 585 640"
          stroke="url(#{{ $uid }}-edge)" stroke-width="2.5" />
    <path d="M1215 128C1118 170 1018 238 944 330C880 410 780 590 585 640"
          transform="translate(14 20)" stroke="url(#{{ $uid }}-edge)" stroke-width="1.5" stroke-opacity=".45" />

    {{-- second thin curve near the man's hand --}}
    <path d="M604 672C720 652 812 596 872 520"
          stroke="url(#{{ $uid }}-edge)" stroke-width="1.5" stroke-opacity=".6" />

    {{-- thin line at the lower right --}}
    <path d="M1128 618C1156 592 1186 568 1215 548" stroke="#3d9bff" stroke-opacity=".55" stroke-width="2" />
</svg>