        {{-- <header
            class="fixed inset-x-0 top-0 z-50 transition-all duration-300 max-lg:rounded-b-[28px] max-lg:border-b max-lg:border-white/10 max-lg:bg-[#050d24]/85 max-lg:shadow-[0_12px_40px_-12px_rgba(0,0,0,.7)] max-lg:backdrop-blur-xl"
            :class="scrolled
                ? 'lg:border-b lg:border-white/[0.06] lg:bg-ink/70 lg:backdrop-blur-xl'
                : 'lg:border-b lg:border-transparent lg:bg-transparent'"
            @scroll.window.passive="onScroll()">

            <div class="mx-auto flex h-16 max-w-[1216px] items-center justify-between px-6 lg:h-[88px] lg:px-[59px]">

                {{-- Name --}}
                <a href="#home" @click="active = 'home'"
                   class="text-lg font-semibold tracking-tight text-white lg:text-[22px]">
                    Usman Adams
                </a>

                {{-- Desktop navigation --}}
                <nav class="hidden items-center gap-12 lg:flex" aria-label="Primary">
                    @foreach ($links as $id => $label)
                        <a href="#{{ $id }}" @click="active = '{{ $id }}'"
                           class="relative py-1 text-[17px] leading-6 transition-colors duration-300"
                           :class="active === '{{ $id }}' ? 'text-white' : 'text-white/80 hover:text-white'">
                            {{ $label }}
                            <span class="absolute -inset-x-0.5 -bottom-2 h-0.5 rounded-full bg-brand shadow-[0_0_12px_rgba(26,123,255,.9)] transition-all duration-300"
                                  :class="active === '{{ $id }}' ? 'scale-x-100 opacity-100' : 'scale-x-0 opacity-0'"></span>
                        </a>
                    @endforeach
                </nav>

                {{-- Let's Talk (desktop only) --}}
                <a href="#contact"
                   class="group hidden h-12 items-center gap-2.5 rounded-full border-[1.5px] border-[#1a6cf5] bg-[#050d22]/60 px-[22px] text-[17px] font-medium text-white shadow-[0_0_24px_-6px_rgba(26,123,255,.6)] transition duration-300 hover:bg-brand/20 lg:inline-flex">
                    Let's Talk
                    <x-icon name="send" class="size-[17px] transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                </a>
            </div>
        </header> --}}





{{-- <section id="home" class="relative overflow-hidden">

    {{-- Top-left corner glow (desktop only, sits behind the header) --}}
    <svg class="pointer-events-none absolute left-0 top-0 hidden h-[108px] w-[126px] lg:block"
         viewBox="0 0 126 108" fill="none" aria-hidden="true">
        <defs>
            <linearGradient id="heroCorner" x1="0" y1="0" x2="126" y2="108" gradientUnits="userSpaceOnUse">
                <stop stop-color="#0f4fd6" stop-opacity=".85" />
                <stop offset="1" stop-color="#0a2f8f" stop-opacity=".55" />
            </linearGradient>
        </defs>
        <path d="M0 0H126C112 44 62 92 0 108Z" fill="url(#heroCorner)" />
        <path d="M126 0C112 44 62 92 0 108" stroke="#4aa3ff" stroke-opacity=".6" stroke-width="2" />
    </svg>

    {{-- ================= HERO ================= --}}
    <div class="relative lg:min-h-[703px]">

        {{-- Text content --}}
        <div class="relative z-10 mx-auto max-w-[1216px] px-[30px] pt-28 lg:pt-[177px] lg:pb-[51px]">
            <div class="lg:pl-[29px]">

                {{-- Badge --}}
                <span class="inline-flex h-[45px] items-center gap-2.5 rounded-full border border-white/10 bg-[#0b1838]/80 px-4 text-lg text-white">
                    <span class="text-[22px] leading-none">👋</span>
                    Hello, I'm
                </span>

                {{-- Name --}}
                <h1 class="mt-2.5 text-[44px] font-extrabold leading-none tracking-tight text-white sm:text-6xl lg:text-[64px] min-[1100px]:text-[76px] min-[1200px]:text-[88px]">
                    Usman
                    <span class="bg-[linear-gradient(90deg,#2f8fff,#1566f5)] bg-clip-text text-transparent">Adams</span>
                </h1>

                {{-- Title --}}
                <h2 class="mt-3 text-2xl font-normal leading-none text-white sm:text-3xl lg:text-[36px] min-[1200px]:text-[46px]">
                    Full-Stack <span class="text-brand">Developer</span>
                </h2>

                {{-- Intro --}}
                <p class="mt-7 text-lg leading-8 text-white/90 lg:text-xl min-[1200px]:text-2xl">
                    I build modern web and mobile applications<br class="hidden sm:block">
                    with Laravel, React, React Native and Next.js.
                </p>

                {{-- Buttons --}}
                <div class="mt-11 flex flex-wrap items-center gap-4 lg:gap-[23px]">
                    <a href="#projects"
                       class="group inline-flex h-14 items-center gap-2.5 rounded-full bg-[linear-gradient(90deg,#1a93ff,#1a68f5)] px-[29px] text-[17px] font-medium text-white shadow-[0_10px_30px_-6px_rgba(26,123,255,.55)] transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_14px_36px_-6px_rgba(26,123,255,.75)]">
                        View My Projects
                        <x-icon name="arrow-right" class="size-5 transition-transform duration-300 group-hover:translate-x-1" />
                    </a>

                    <a href="{{ asset('cv/Usman-Adams-CV.pdf') }}" download
                       class="group inline-flex h-14 items-center gap-2.5 rounded-full border-[1.5px] border-[#1c5fe0]/80 bg-[#050d22]/60 px-[27px] text-[17px] font-medium text-white transition duration-300 hover:-translate-y-0.5 hover:border-brand hover:bg-[#0a1a40]">
                        Download CV
                        <x-icon name="download" class="size-[18px] transition-transform duration-300 group-hover:translate-y-0.5" />
                    </a>
                </div>

                {{-- Social icons --}}
                <div class="mt-[34px] flex items-center gap-5">
                    @foreach ($socials as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                           aria-label="{{ $social['name'] }}"
                           class="flex size-[46px] items-center justify-center rounded-full border border-white/[0.08] bg-[#0a1631] text-white transition duration-300 hover:-translate-y-0.5 hover:border-brand/60 hover:bg-[#0d1f45]">
                            <x-icon :name="$social['icon']" class="size-6" />
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Stage: blue SVG shape + photo (fixed 1215 x 703 design stage, anchored right) --}}
        <div class="relative z-0 mt-12 h-[400px] sm:h-[460px] lg:pointer-events-none lg:absolute lg:right-0 lg:top-0 lg:mt-0 lg:h-[703px] lg:w-[1215px]">

            {{-- Desktop: the blue shape --}}
            <svg class="absolute inset-0 hidden h-full w-full lg:block" viewBox="0 0 1215 703" fill="none" aria-hidden="true">
                <defs>
                    <radialGradient id="heroAmbient" cx="980" cy="380" r="520" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#1458e0" stop-opacity=".42" />
                        <stop offset="1" stop-color="#1458e0" stop-opacity="0" />
                    </radialGradient>

                    <linearGradient id="heroWave" x1="1215" y1="128" x2="585" y2="690" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#1a6cf5" stop-opacity=".6" />
                        <stop offset=".55" stop-color="#0c3bb0" stop-opacity=".38" />
                        <stop offset="1" stop-color="#071a57" stop-opacity=".12" />
                    </linearGradient>

                    <linearGradient id="heroEdge" x1="1215" y1="128" x2="585" y2="640" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#6bb8ff" />
                        <stop offset=".55" stop-color="#2f84ff" stop-opacity=".8" />
                        <stop offset="1" stop-color="#2f84ff" stop-opacity="0" />
                    </linearGradient>

                    <linearGradient id="heroDisc" x1="950" y1="190" x2="950" y2="690" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#2e88ff" stop-opacity=".5" />
                        <stop offset="1" stop-color="#0a3cb8" stop-opacity=".18" />
                    </linearGradient>

                    <filter id="heroBlur" x="-20%" y="-20%" width="140%" height="140%">
                        <feGaussianBlur stdDeviation="7" />
                    </filter>
                </defs>

                {{-- soft ambient light --}}
                <circle cx="980" cy="380" r="520" fill="url(#heroAmbient)" />

                {{-- big wave body --}}
                <path d="M1215 128C1118 170 1018 238 944 330C880 410 780 590 585 640C690 688 850 703 1000 703H1215Z"
                      fill="url(#heroWave)" />

                {{-- wave edge: glow + crisp line --}}
                <path d="M1215 128C1118 170 1018 238 944 330C880 410 780 590 585 640"
                      stroke="url(#heroEdge)" stroke-width="5" filter="url(#heroBlur)" />
                <path d="M1215 128C1118 170 1018 238 944 330C880 410 780 590 585 640"
                      stroke="url(#heroEdge)" stroke-width="2" />

                {{-- light disc behind the head and shoulders --}}
                <circle cx="950" cy="440" r="250" fill="url(#heroDisc)" />
                <circle cx="950" cy="440" r="250" stroke="#4aa3ff" stroke-opacity=".35" stroke-width="1.5" />

                {{-- thin line at the lower right --}}
                <path d="M1128 618C1156 592 1186 568 1215 548" stroke="#3d9bff" stroke-opacity=".55" stroke-width="2" />
            </svg>

            {{-- Mobile fallback glow (refined in the mobile step) --}}
            <div class="absolute inset-x-0 bottom-0 top-6 bg-[radial-gradient(ellipse_at_50%_62%,rgba(26,123,255,.55),transparent_68%)] lg:hidden"></div>

            {{-- Your photo: transparent PNG/WebP cut-out, 3:4 ratio --}}
            <img src="{{ asset('images/usman-hero.png') }}"
                 alt="Usman Adams"
                 class="absolute bottom-0 left-1/2 h-[380px] w-auto -translate-x-1/2 select-none object-contain object-bottom sm:h-[440px] lg:left-auto lg:right-[65px] lg:h-[600px] lg:translate-x-0">
        </div>
    </div>

    {{-- ================= TECH STACK ================= --}}
    <div class="relative z-10 mx-auto mt-10 max-w-[1216px] px-[30px] lg:mt-0">
        <div class="flex flex-col gap-8 rounded-[36px] border border-white/[0.07] bg-[#071027]/80 px-6 py-8 shadow-[0_0_60px_rgba(8,30,90,.25)] backdrop-blur lg:h-[139px] lg:flex-row lg:items-center lg:gap-0 lg:py-0 lg:pl-[41px] lg:pr-[20px]">

            {{-- Title --}}
            <div class="lg:w-[183px] lg:shrink-0">
                <h3 class="text-[26px] font-semibold leading-[31px] text-white">
                    My<br>Tech Stack
                </h3>
                <span class="mt-2.5 block h-[3px] w-12 rounded-full bg-brand"></span>
            </div>

            {{-- Divider --}}
            <span class="hidden h-[85px] w-px bg-white/10 lg:block"></span>

            {{-- Logos --}}
            <div class="grid flex-1 grid-cols-4 gap-y-6 lg:ml-[39px] lg:grid-cols-8">
                @foreach ($stack as $tech)
                    <div class="flex flex-col items-center text-center">
                        <div class="relative flex size-[54px] items-center justify-center">
                            @if (! empty($tech['glow']))
                                <span class="absolute inset-0 rounded-full blur-xl" style="background: {{ $tech['glow'] }}"></span>
                            @endif
                            <img src="{{ asset('images/tech/' . $tech['icon']) }}"
                                 alt="{{ $tech['name'] }}"
                                 loading="lazy"
                                 class="relative size-full object-contain">
                        </div>
                        <span class="mt-1.5 whitespace-nowrap text-[15px] leading-[18px] text-white/90">
                            {{ $tech['name'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</section> --}}

