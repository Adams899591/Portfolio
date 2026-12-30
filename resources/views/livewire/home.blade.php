


<section id="home" class="relative isolate flex flex-col lg:block overflow-hidden bg-ink pb-0 pt-16 lg:h-[calc(var(--u)*703+var(--u)*139)] lg:pt-0">

    {{-- Top-left corner shape + its soft halo (desktop only) --}}
    <svg class="pointer-events-none absolute left-0 top-0 z-[1] hidden h-[calc(var(--u)*460)] w-[calc(var(--u)*380)] lg:block" viewBox="0 0 380 460" fill="none" aria-hidden="true">
        <defs>
            <radialGradient id="hc-halo" gradientUnits="userSpaceOnUse" cx="-40" cy="40" r="420">
                <stop offset="0" stop-color="#0064e6" stop-opacity=".3"/>
                <stop offset=".17" stop-color="#0064e6" stop-opacity=".26"/>
                <stop offset=".26" stop-color="#0064e6" stop-opacity=".22"/>
                <stop offset=".34" stop-color="#0064e6" stop-opacity=".164"/>
                <stop offset=".43" stop-color="#0064e6" stop-opacity=".116"/>
                <stop offset=".51" stop-color="#0064e6" stop-opacity=".077"/>
                <stop offset=".6" stop-color="#0064e6" stop-opacity=".054"/>
                <stop offset=".69" stop-color="#0064e6" stop-opacity=".036"/>
                <stop offset=".77" stop-color="#0064e6" stop-opacity=".019"/>
                <stop offset=".86" stop-color="#0064e6" stop-opacity=".008"/>
                <stop offset="1" stop-color="#0064e6" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="hc-corner" gradientUnits="userSpaceOnUse" x1="95" y1="0" x2="0" y2="104">
                <stop offset="0" stop-color="#00378e"/><stop offset="1" stop-color="#0044b0"/>
            </linearGradient>
        </defs>
        <rect width="380" height="460" fill="url(#hc-halo)"/>
        <path d="M0 0H95C81 44.1 40.5 81.4 0 104Z" fill="url(#hc-corner)"/>
    </svg>

    {{-- Artwork + photo. Mobile: cropped around the man. Desktop: full artwork top-right. --}}
    <div class="hero-photo order-2 -z-10 lg:z-0">
        <div class="hero-stage">
            <svg viewBox="0 0 1215 703" class="block h-auto w-full" fill="none" aria-hidden="true">
                <defs>
                    <linearGradient id="hs-gMain" gradientUnits="userSpaceOnUse" x1="1000" y1="150" x2="1234.7" y2="591.4">
                        <stop offset="0" stop-color="#007bfc"/><stop offset=".222" stop-color="#007bfc"/>
                        <stop offset=".262" stop-color="#0076f7"/><stop offset=".302" stop-color="#006ff0"/>
                        <stop offset=".342" stop-color="#0067e5"/><stop offset=".382" stop-color="#005cd6"/>
                        <stop offset=".422" stop-color="#0052c6"/><stop offset=".462" stop-color="#004aba"/>
                        <stop offset=".502" stop-color="#0046b3"/><stop offset="1" stop-color="#0046b3"/>
                    </linearGradient>
                    <linearGradient id="hs-gRib" gradientUnits="userSpaceOnUse" x1="1000" y1="150" x2="1234.7" y2="591.4">
                        <stop offset="0" stop-color="#00399a"/><stop offset=".67" stop-color="#00399a"/>
                        <stop offset=".695" stop-color="#003da0"/><stop offset=".719" stop-color="#003d9f"/>
                        <stop offset=".743" stop-color="#003c9b"/><stop offset=".767" stop-color="#003a94"/>
                        <stop offset=".791" stop-color="#00368c"/><stop offset=".815" stop-color="#003283"/>
                        <stop offset=".839" stop-color="#002f7b"/><stop offset=".863" stop-color="#002d76"/><stop offset="1" stop-color="#002d76"/>
                    </linearGradient>
                    <linearGradient id="hs-gBelow" gradientUnits="userSpaceOnUse" x1="1000" y1="150" x2="1234.7" y2="591.4">
                        <stop offset="0" stop-color="#001948"/><stop offset=".913" stop-color="#001a48"/>
                        <stop offset=".937" stop-color="#00173f"/><stop offset=".961" stop-color="#00143b"/>
                        <stop offset=".985" stop-color="#001236"/><stop offset="1.009" stop-color="#001031"/>
                        <stop offset="1.033" stop-color="#000f2d"/><stop offset="1.081" stop-color="#000d27"/>
                        <stop offset="1.129" stop-color="#000b22"/><stop offset="1.2" stop-color="#030a1c"/>
                    </linearGradient>
                    <radialGradient id="hs-gGlow" gradientUnits="userSpaceOnUse" cx="1150" cy="375" r="520">
                        <stop offset="0" stop-color="#0073ff" stop-opacity="1"/>
                        <stop offset=".19" stop-color="#0073ff" stop-opacity=".9"/>
                        <stop offset=".35" stop-color="#0073ff" stop-opacity=".69"/>
                        <stop offset=".43" stop-color="#0073ff" stop-opacity=".535"/>
                        <stop offset=".52" stop-color="#0073ff" stop-opacity=".395"/>
                        <stop offset=".61" stop-color="#0073ff" stop-opacity=".30"/>
                        <stop offset=".69" stop-color="#0073ff" stop-opacity=".184"/>
                        <stop offset=".78" stop-color="#0073ff" stop-opacity=".10"/>
                        <stop offset=".87" stop-color="#0073ff" stop-opacity=".04"/>
                        <stop offset="1" stop-color="#0073ff" stop-opacity="0"/>
                    </radialGradient>
                    <radialGradient id="hs-gArm" gradientUnits="userSpaceOnUse" cx="760" cy="575" r="360" gradientTransform="translate(760 575) scale(1 .8) translate(-760 -575)">
                        <stop offset="0" stop-color="#0073ff" stop-opacity=".62"/>
                        <stop offset=".25" stop-color="#0073ff" stop-opacity=".40"/>
                        <stop offset=".375" stop-color="#0073ff" stop-opacity=".27"/>
                        <stop offset=".5" stop-color="#0073ff" stop-opacity=".15"/>
                        <stop offset=".625" stop-color="#0073ff" stop-opacity=".084"/>
                        <stop offset=".75" stop-color="#0073ff" stop-opacity=".065"/>
                        <stop offset=".875" stop-color="#0073ff" stop-opacity=".035"/>
                        <stop offset="1" stop-color="#0073ff" stop-opacity="0"/>
                    </radialGradient>
                    <linearGradient id="hs-gDisc" gradientUnits="userSpaceOnUse" x1="0" y1="180" x2="0" y2="664">
                        <stop offset="0" stop-color="#0073ff" stop-opacity=".33"/><stop offset=".25" stop-color="#0073ff" stop-opacity=".26"/>
                        <stop offset=".45" stop-color="#0073ff" stop-opacity=".15"/><stop offset="1" stop-color="#0073ff" stop-opacity=".06"/>
                    </linearGradient>
                    <filter id="hs-fSoft" x="-5%" y="-5%" width="110%" height="110%"><feGaussianBlur stdDeviation=".9"/></filter>
                    <linearGradient id="hs-gRim" gradientUnits="userSpaceOnUse" x1="1215" y1="0" x2="1000" y2="0">
                        <stop offset="0" stop-color="#14a0fc"/><stop offset=".55" stop-color="#10a6fd"/><stop offset=".85" stop-color="#0eb3fe" stop-opacity=".9"/><stop offset="1" stop-color="#0eb3fe" stop-opacity="0"/>
                    </linearGradient>
                    <linearGradient id="hs-gE" gradientUnits="userSpaceOnUse" x1="707" y1="539" x2="551" y2="703">
                        <stop offset="0" stop-color="#1068d8" stop-opacity=".95"/><stop offset=".45" stop-color="#0e62cf" stop-opacity=".75"/><stop offset=".75" stop-color="#0c58bf" stop-opacity=".28"/><stop offset="1" stop-color="#0c58bf" stop-opacity=".08"/>
                    </linearGradient>
                    <radialGradient id="hs-gDisc2" gradientUnits="userSpaceOnUse" cx="1090" cy="215" r="210">
                        <stop offset="0" stop-color="#19a0ff" stop-opacity=".3"/><stop offset="1" stop-color="#19a0ff" stop-opacity="0"/>
                    </radialGradient>
                </defs>

                <rect width="1215" height="703" fill="#030a1c"/>
                <rect width="1215" height="703" fill="url(#hs-gGlow)"/>
                <rect width="1215" height="703" fill="url(#hs-gArm)"/>

                {{-- disc --}}
                <circle cx="942.5" cy="421.4" r="242.5" fill="url(#hs-gDisc)" filter="url(#hs-fSoft)"/>
                <circle cx="942.5" cy="421.4" r="242.5" fill="url(#hs-gDisc2)" filter="url(#hs-fSoft)"/>

                {{-- swoosh, ribbon, dark area below --}}
                <path d="M1215 133C1178.5 168.9 1136.3 199 1090 221C1062 234.5 1025 250 985 268L985 625.8L1215 410.5Z" fill="url(#hs-gMain)"/>
                <path d="M1215 410.5L985 625.8L985 703L1023 703L1215 533.7Z" fill="url(#hs-gRib)"/>
                <path d="M1215 533.7L1023 703L1215 703Z" fill="url(#hs-gBelow)"/>

                {{-- thin highlight lines + elbow curve by his hand --}}
                <path d="M1215 410.5L985 625.8" stroke="#1560d8" stroke-opacity=".5" stroke-width="1.1"/>
                <path d="M1215 533.7L1023 703" stroke="#1a70e0" stroke-opacity=".75" stroke-width="1.3"/>
                <path d="M1215 133C1178.5 168.9 1136.3 199 1090 221C1062 234.5 1025 250 985 268" stroke="url(#hs-gRim)" stroke-width="1.8"/>
                <path d="M707 539C645 581.5 552.3 612.4 551 703" stroke="url(#hs-gE)" stroke-width="1.4"/>
            </svg>
            <img src="{{ asset('images/usman-hero.png') }}" alt="Usman Adams"
                             {{-- class="absolute left-[57.37%] top-[14.51%] w-[37.28%] select-none" draggable="false" fetchpriority="high"> --}}

                 class="absolute left-[52%] top-[13%] w-[48%] select-none"  draggable="false" fetchpriority="high">
        </div>
    </div>

    {{-- Text --}}
    <div class="relative z-10 flex flex-col px-5 pt-8 lg:absolute lg:left-[var(--padl)] lg:top-[calc(var(--u)*177)] lg:block lg:px-0 lg:pt-0">
        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-white/10 bg-[#0a1736]/80 px-4 py-2 text-[15px] font-medium shadow-[inset_0_1px_0_rgba(255,255,255,.06)] lg:h-[calc(var(--u)*45)] lg:gap-[calc(var(--u)*10)] lg:px-[calc(var(--u)*26)] lg:py-0 lg:text-[calc(var(--u)*18)]">
            <span aria-hidden="true">👋</span> Hello, I’m
        </span>

        <h1 class="mt-4 text-[clamp(2.4rem,11.6vw,4.4rem)] font-extrabold leading-[1.02] tracking-[-0.035em] lg:mt-[calc(var(--u)*8)] lg:text-[calc(var(--u)*86)]">
            Usman <span class="bg-gradient-to-r from-[#1a7bff] to-[#2d8cff] bg-clip-text text-transparent">Adams</span>
        </h1>

        <h2 class="mt-1 text-[clamp(1.5rem,7.4vw,2.2rem)] font-normal leading-tight tracking-[-0.01em] lg:mt-[calc(var(--u)*10)] lg:text-[calc(var(--u)*46)]">
            Full-Stack <span class="text-brand">Developer</span>
        </h2>

        <p class="mt-4 max-w-[30ch] text-[1.0625rem] leading-7 text-white/90 lg:mt-[calc(var(--u)*34)] lg:max-w-[calc(var(--u)*470)] lg:text-[calc(var(--u)*22)] lg:leading-[calc(var(--u)*32)]">
            I build modern web and mobile applications with Laravel, React, React Native and Next.js.
        </p>

        <div class="mt-6 flex flex-wrap gap-3 lg:mt-[calc(var(--u)*42)] lg:gap-[calc(var(--u)*23)]">
            <a href="#projects" class="inline-flex h-12 items-center gap-2 rounded-full bg-gradient-to-r from-[#0a6cff] to-[#2b9bff] px-6 text-[15px] font-medium shadow-[0_8px_30px_-8px_rgba(26,123,255,.8)] transition hover:brightness-110 lg:h-[calc(var(--u)*56)] lg:gap-[calc(var(--u)*10)] lg:px-[calc(var(--u)*29)] lg:text-[calc(var(--u)*18)]">
                View My Projects <x-icon name="arrow-right" class="size-4 lg:size-[calc(var(--u)*20)]"/>
            </a>
            <a href="{{ asset('cv/Usman-Adams-CV.pdf') }}" download class="inline-flex h-12 items-center gap-2 rounded-full border border-[#1a5fd0] bg-[#050f2a]/60 px-6 text-[15px] font-medium transition hover:bg-[#0a1c48] lg:h-[calc(var(--u)*56)] lg:gap-[calc(var(--u)*10)] lg:px-[calc(var(--u)*27)] lg:text-[calc(var(--u)*18)]">
                Download CV <x-icon name="download" class="size-4 lg:size-[calc(var(--u)*20)]"/>
            </a>
        </div>

        <div class="mt-6 flex gap-3 lg:mt-[calc(var(--u)*35)] lg:gap-[calc(var(--u)*20)]">
            @foreach ($socials as $s)
                <a href="{{ $s['url'] }}" target="_blank" rel="noopener" aria-label="{{ $s['name'] }}"
                   class="grid size-11 place-items-center rounded-full border border-white/10 bg-[#0a1736]/80 transition hover:border-brand hover:text-brand-light lg:size-[calc(var(--u)*46)]">
                    <x-icon :name="$s['icon']" class="size-[18px] lg:size-[calc(var(--u)*21)]"/>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Tech stack --}}
    <div class="relative z-10 order-3 -mt-[2px] px-3 lg:absolute lg:left-[calc(var(--u)*200)] lg:right-[calc(var(--u)*100)] lg:bottom-0 lg:mt-0 lg:px-0 lg:w-auto">

                    <div class="rounded-[22px] border border-white/[.07] bg-panel/90 px-3 py-4 shadow-[0_20px_60px_-20px_rgba(0,0,0,.8)] backdrop-blur-sm lg:flex lg:h-[calc(var(--u)*139)] lg:items-center lg:rounded-[calc(var(--u)*28)] lg:px-[calc(var(--u)*24)] lg:py-0">

                <div class="mb-4 flex items-center gap-3 lg:mb-0 lg:block lg:w-[calc(var(--u)*160)] lg:shrink-0">
                <h3 class="whitespace-nowrap text-lg font-semibold leading-tight lg:text-[calc(var(--u)*25)]">
                    <span class="lg:block">My</span> <span class="lg:block">Tech Stack</span>
                </h3>
                <span class="h-[3px] w-10 rounded-full bg-brand lg:mt-[calc(var(--u)*10)] lg:w-[calc(var(--u)*48)]"></span>
            </div>
            <span class="hidden h-[calc(var(--u)*86)] w-px bg-white/10 lg:mr-[calc(var(--u)*20)] lg:block"></span>
                <ul class="grid grid-cols-4 gap-y-4 lg:flex lg:min-w-0 lg:flex-1 lg:gap-0">
                @foreach ($stack as $t)
                        <li class="flex flex-col items-center gap-1.5 text-center lg:min-w-0 lg:flex-1 lg:gap-[calc(var(--u)*8)]">
                        <span class="grid size-12 place-items-center rounded-xl lg:size-[calc(var(--u)*60)]"
                              @if ($t['glow']) style="background: radial-gradient(circle, {{ $t['glow'] }}, transparent 70%)" @endif>
                            <img src="{{ asset('images/tech/' . $t['icon']) }}" alt="" class="size-8 object-contain lg:size-[calc(var(--u)*56)]" loading="lazy">
                        </span>
                        <span class="text-[11px] leading-tight text-white/90 lg:text-[calc(var(--u)*15.5)]">{{ $t['name'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>