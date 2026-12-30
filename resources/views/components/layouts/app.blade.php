@php
    $links = [
        ['Home', 'home'], ['About', 'about'], ['Skills', 'skills'],
        ['Projects', 'projects'], ['Contact', 'contact'],
    ];
    $socials = config('portfolio.socials');
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#050d24">
    <title>{{ $title ?? 'Usman Adams | Full-Stack Developer' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-ink font-sans text-white antialiased"
      x-data="siteNav(@js(array_column($links, 1)))"
      x-on:keydown.escape.window="open = false"
      x-bind:class="open && 'overflow-hidden'">

    {{-- ============ HEADER ============ --}}
    <header class="fixed inset-x-0 top-0 z-40 transition-colors duration-300 max-lg:bg-bar lg:h-[calc(var(--u)*88)]"
            x-bind:class="scrolled && 'lg:bg-ink/75 lg:backdrop-blur-xl lg:shadow-[0_1px_0_rgba(255,255,255,.06)]'">
        <div class="flex h-16 items-center justify-between px-5 lg:h-full lg:pl-[var(--padl)] lg:pr-[var(--padr)]">
            <a href="#home" class="text-[1.15rem] font-bold tracking-tight lg:text-[calc(var(--u)*23)]">Dev Usman Adams</a>

            <nav class="hidden items-center gap-[calc(var(--u)*44)] lg:flex" aria-label="Main">
                @foreach ($links as [$label, $id])
                    <a href="#{{ $id }}" class="relative py-2 text-[calc(var(--u)*17)] transition-colors"
                       x-bind:class="active === '{{ $id }}' ? 'text-white' : 'text-white/80 hover:text-white'">
                        {{ $label }}
                        <span class="absolute inset-x-0 -bottom-[calc(var(--u)*4)] mx-auto h-[2px] rounded-full bg-brand transition-all"
                              x-bind:class="active === '{{ $id }}' ? 'w-full opacity-100' : 'w-0 opacity-0'"></span>
                    </a>
                @endforeach
            </nav>

            <a href="#contact" class="hidden h-[calc(var(--u)*50)] items-center gap-2 rounded-full border border-brand/70 bg-[#06122e]/60 px-[calc(var(--u)*22)] text-[calc(var(--u)*17)] font-medium shadow-[0_0_24px_-6px_rgba(26,123,255,.7)] transition hover:bg-brand/20 lg:inline-flex">
                Let’s Talk <x-icon name="send" class="size-[calc(var(--u)*17)]"/>
            </a>
        </div>

        {{-- Mobile only: page content gets rounded top corners under the flat bar (Hostinger style) --}}
        <span class="pointer-events-none absolute left-0 top-full size-7 lg:hidden" style="background: radial-gradient(circle at 100% 100%, transparent 27.5px, #050d24 28px)"></span>
        <span class="pointer-events-none absolute right-0 top-full size-7 lg:hidden" style="background: radial-gradient(circle at 0 100%, transparent 27.5px, #050d24 28px)"></span>
    </header>

    {{-- ============ MOBILE DRAWER (starts below the header) ============ --}}
    <div class="fixed inset-x-0 bottom-0 top-16 z-30 lg:hidden" x-show="open" x-cloak
         x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0"
         x-transition:leave="transition-opacity duration-200" x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-[2px]" x-on:click="open = false"></div>

        <aside class="absolute bottom-0 left-0 top-0 flex w-[78%] max-w-[330px] flex-col rounded-tr-[32px] border-r border-white/10 bg-bar px-6 pb-28 pt-8 shadow-2xl"
               x-show="open"
               x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="-translate-x-full"
               x-transition:leave="transition duration-200 ease-in" x-transition:leave-end="-translate-x-full">
            <nav class="flex flex-col" aria-label="Mobile">
                @foreach ($links as [$label, $id])
                    <a href="#{{ $id }}" x-on:click="open = false"
                       class="border-b border-white/[.06] py-4 text-lg transition-colors"
                       x-bind:class="active === '{{ $id }}' ? 'font-semibold text-brand-light' : 'text-white/85'">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="mt-8 flex flex-col gap-3">
                <a href="#contact" x-on:click="open = false" class="inline-flex h-12 items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#0a6cff] to-[#2b9bff] font-medium">
                    Let’s Talk <x-icon name="send" class="size-4"/>
                </a>
                <a href="{{ asset('cv/Usman-Adams-CV.pdf') }}" download class="inline-flex h-12 items-center justify-center gap-2 rounded-full border border-[#1a5fd0] font-medium">
                    Download CV <x-icon name="download" class="size-4"/>
                </a>
            </div>

            <div class="mt-auto flex gap-3">
                @foreach ($socials as $s)
                    <a href="{{ $s['url'] }}" target="_blank" rel="noopener" aria-label="{{ $s['name'] }}"
                       class="grid size-11 place-items-center rounded-full border border-white/10 bg-white/5">
                        <x-icon :name="$s['icon']" class="size-[18px]"/>
                    </a>
                @endforeach
            </div>
        </aside>
    </div>

    {{-- ============ MOBILE BOTTOM MENU BUTTON + GLOW HINT ============ --}}
    <div class="fixed left-4 z-50 flex items-center gap-3 lg:hidden" style="bottom: max(1rem, env(safe-area-inset-bottom))">
        <button type="button" x-on:click="toggle()" aria-label="Toggle menu" x-bind:aria-expanded="open"
                class="grid size-14 place-items-center rounded-full border border-white/15 bg-[#0b1a40] shadow-[0_10px_30px_-6px_rgba(26,123,255,.6)] transition active:scale-95">
            <x-icon name="menu" class="size-6" x-show="!open"/>
            <x-icon name="close" class="size-6" x-show="open" x-cloak/>
        </button>
        <div class="glow-pill" x-show="hint && !open" x-cloak x-transition.opacity>
            <span>Tap the menu to navigate</span>
        </div>
    </div>

    <main class="pb-[calc(5.5rem+env(safe-area-inset-bottom))] lg:pb-0">
        {{ $slot }}
    </main>

    <script>
        function siteNav(ids) {
            return {
                open: false,
                hint: true,
                scrolled: false,
                active: 'home',
                init() {
                    const onScroll = () => { this.scrolled = window.scrollY > 24; };
                    onScroll();
                    window.addEventListener('scroll', onScroll, { passive: true });
                    // setTimeout(() => { this.hint = false; }, 9000);

                    const io = new IntersectionObserver((entries) => {
                        entries.forEach((e) => { if (e.isIntersecting) this.active = e.target.id; });
                    }, { rootMargin: '-45% 0px -50% 0px' });
                    ids.forEach((id) => { const el = document.getElementById(id); if (el) io.observe(el); });
                },
                // toggle() { this.open = !this.open; this.hint = false; },
                toggle() { this.open = !this.open; },
            };
        }
    </script>
    @livewireScripts
</body>
</html>