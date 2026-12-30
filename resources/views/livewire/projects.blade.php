<section id="projects"
         x-data="{
             open: false, src: '', title: '',
             show(d) {
                 this.src = d.src; this.title = d.title; this.open = true;
                 document.documentElement.classList.add('overflow-hidden');
                 this.$nextTick(() => { const v = document.getElementById('demo-video'); if (v) { v.currentTime = 0; v.play().catch(() => {}); } });
             },
             close() {
                 this.open = false;
                 document.documentElement.classList.remove('overflow-hidden');
                 const v = document.getElementById('demo-video'); if (v) v.pause();
                 setTimeout(() => { if (!this.open) this.src = ''; }, 350);
             }
         }"
         @open-demo.window="show($event.detail)"
         class="relative isolate overflow-hidden bg-ink px-5 pb-16 pt-14 lg:pb-24 lg:pt-20">

    {{-- Background waves (traced from the design). They sit behind everything and never catch clicks. --}}
    <div class="pointer-events-none absolute right-0 top-0 -z-10 aspect-[1056/640] w-[max(340px,min(68.75vw,1100px))]"><x-projects.bg-tr/></div>
    <div class="pointer-events-none absolute bottom-0 left-0 -z-10 aspect-[600/769] w-[max(230px,min(39vw,620px))]"><x-projects.bg-bl/></div>
    <div class="pointer-events-none absolute bottom-0 right-0 -z-10 aspect-[876/549] w-[max(320px,min(57vw,900px))]"><x-projects.bg-br/></div>
    <div class="pointer-events-none absolute inset-0 -z-10"><x-projects.bg-haze/></div>

    <div class="mx-auto max-w-[1240px] lg:px-4">

        {{-- Badge --}}
        <span class="skill-pill inline-flex h-10 items-center gap-2.5 rounded-full px-5 text-[15px] font-medium">
            <x-icon name="globe" class="size-5 text-[#19ccf9]"/> My Projects
        </span>

        {{-- The big "Featured Projects" heading was removed on request. To bring it back, delete the Blade comment tags around it:
        <h2 class="mt-4 text-[clamp(2.25rem,5vw,3.5rem)] font-extrabold leading-none tracking-[-0.03em]">
            Featured <span class="bg-gradient-to-r from-[#00a7fd] to-[#0070fd] bg-clip-text text-transparent">Projects</span>
        </h2>
        --}}

        {{-- Cards: 1 column on mobile and tablet, 2 on large desktop. A project with 3+ cards just wraps. --}}
        <ul class="mt-7 grid gap-5 xl:grid-cols-2 xl:gap-6">
            @foreach ($projects as $project)
                <li class="skill-reveal">
                    <article class="proj-card flex h-full flex-col p-5 sm:p-6">

                        <span class="proj-badge inline-flex h-10 w-fit items-center gap-2.5 rounded-full px-4 text-[15px] font-medium">
                            @if ($project['type'] === 'mobile')
                                <x-icon name="phone" class="size-5 text-[#2da2ff]"/>
                            @else
                                <x-icon name="globe" class="size-5 text-[#2da2ff]"/>
                            @endif
                            {{ $project['badge'] }}
                        </span>

                        <div class="mt-4 grid gap-5 sm:grid-cols-[min(42%,20rem)_minmax(0,1fr)] sm:gap-6">

                            {{-- Image slider: slow cross-fade, pauses on hover, one image = no slider --}}
                            <div class="relative aspect-[5/4] w-full self-start"
                                 x-data="{
                                     i: 0, n: {{ count($project['images']) }}, timer: null, paused: false,
                                     start() { if (this.n < 2) return; this.stop(); this.timer = setInterval(() => { if (!this.paused && !document.hidden) this.i = (this.i + 1) % this.n; }, 4500); },
                                     stop() { clearInterval(this.timer); },
                                     destroy() { this.stop(); }
                                 }"
                                 x-init="start()" @mouseenter="paused = true" @mouseleave="paused = false">
                                @foreach ($project['images'] as $img)
                                    <img src="{{ asset('images/projects/' . $img) }}" alt="{{ $project['title'] }} screenshot" loading="lazy"
                                         class="proj-slide absolute inset-0 h-full w-full object-contain"
                                         :class="i === {{ $loop->index }} ? 'opacity-100' : 'opacity-0'">
                                @endforeach
                                @if (count($project['images']) > 1)
                                    <div class="absolute inset-x-0 -bottom-1 flex justify-center gap-1.5">
                                        <template x-for="d in n" :key="d">
                                            <button type="button" @click="i = d - 1; start()" :aria-label="'Image ' + d"
                                                    class="h-1.5 rounded-full transition-all duration-500"
                                                    :class="i === d - 1 ? 'w-5 bg-[#2da2ff]' : 'w-1.5 bg-white/30 hover:bg-white/60'"></button>
                                        </template>
                                    </div>
                                @endif
                            </div>

                            {{-- Text --}}
                            <div class="min-w-0">
                                <h3 class="text-[1.5rem] font-semibold leading-tight sm:text-[1.65rem]">{{ $project['title'] }}</h3>
                                <p class="mt-3 text-[.95rem] leading-relaxed text-white/80">{{ $project['description'] }}</p>

                                <div class="mt-5 h-px w-full max-w-[14rem] bg-gradient-to-r from-white/30 to-transparent"></div>

                                {{-- First 3 technologies sit beside the image; the rest go on a full-width row below --}}
                                <p class="mt-4 text-[.9rem] font-medium text-[#19a8ff]">Technologies Used:</p>
                                <ul class="mt-2.5 flex flex-wrap gap-x-4 gap-y-2.5">
                                    @foreach (array_slice($project['tech'], 0, 3) as $t)
                                        <li class="flex items-center gap-2 text-[.8rem] text-white/90">
                                            <img src="{{ asset('images/tech/' . $t['icon']) }}" alt="" class="size-5 object-contain" loading="lazy">
                                            {{ $t['name'] }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        {{-- Extra technologies (4th and above): start from the card's left edge, about 6 per line --}}
                        @if (count($project['tech']) > 3)
                            <ul class="mt-4 flex flex-wrap gap-x-4 gap-y-2.5">
                                @foreach (array_slice($project['tech'], 3) as $t)
                                    <li class="flex items-center gap-2 text-[.8rem] text-white/90">
                                        <img src="{{ asset('images/tech/' . $t['icon']) }}" alt="" class="size-5 object-contain" loading="lazy">
                                        {{ $t['name'] }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        {{-- Buttons: a missing link / video makes its button disabled --}}
                        <div class="mt-auto grid gap-3 pt-6 sm:flex sm:flex-wrap sm:gap-2.5">
                            @if ($project['url'])
                                <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="proj-btn proj-btn-primary">
                                    View Project <x-icon name="arrow-right" class="size-[18px]"/>
                                </a>
                            @else
                                <span aria-disabled="true" title="Coming soon" class="proj-btn proj-btn-primary">
                                    View Project <x-icon name="arrow-right" class="size-[18px]"/>
                                </span>
                            @endif

                            @if ($project['github'])
                                <a href="{{ $project['github'] }}" target="_blank" rel="noopener" class="proj-btn proj-btn-ghost">
                                    <x-icon name="github" class="size-5"/> View on GitHub
                                </a>
                            @else
                                <span aria-disabled="true" title="Not available" class="proj-btn proj-btn-ghost">
                                    <x-icon name="github" class="size-5"/> View on GitHub
                                </span>
                            @endif

                            @if ($project['video'])
                                <button type="button" class="proj-btn proj-btn-ghost"
                                        @click="$dispatch('open-demo', { src: '{{ asset('videos/' . $project['video']) }}', title: '{{ $project['title'] }}' })">
                                    <x-icon name="play-circle" class="size-5 text-[#19ccf9]"/> Watch Live Video
                                </button>
                            @else
                                <button type="button" disabled title="Video coming soon" class="proj-btn proj-btn-ghost">
                                    <x-icon name="play-circle" class="size-5 text-[#19ccf9]"/> Watch Live Video
                                </button>
                            @endif
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>

        {{-- Call to action --}}
        <div class="mt-12 flex flex-col items-center gap-4 text-center">
            <div class="flex w-full items-center gap-5">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#1f64d6]/70"></span>
                <p class="text-[1rem] text-white/90">Have a project in mind?</p>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#1f64d6]/70"></span>
            </div>
            <a href="#contact" class="proj-btn proj-btn-primary h-12 px-8 text-[1rem]">
                Let's Build Together <x-icon name="arrow-right" class="size-[18px]"/>
            </a>
        </div>
    </div>

    {{-- Video modal (muted by default; closes on outside click, X or Esc) --}}
    <template x-teleport="body">
        <div x-show="open" x-cloak x-transition.opacity.duration.300ms
             @keydown.escape.window="open && close()" @click.self="close()"
             class="fixed inset-0 z-[100] grid place-items-center bg-[#010617]/80 p-4 backdrop-blur-md"
             role="dialog" aria-modal="true" aria-label="Project demo video">
            <div x-show="open"
                 x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-4 scale-95 opacity-0" x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                 x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0"
                 class="proj-modal w-full max-w-[860px] p-4 sm:p-5">
                <div class="mb-4 flex items-center justify-between gap-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <x-icon name="play-circle" class="size-8 shrink-0 text-white"/>
                        <p class="truncate text-[1.05rem] font-semibold sm:text-[1.2rem]" x-text="title + ' · Demo Video'"></p>
                    </div>
                    <button type="button" @click="close()" aria-label="Close video"
                            class="grid size-10 shrink-0 place-items-center rounded-full border border-white/15 bg-white/10 transition hover:bg-white/20">
                        <x-icon name="close" class="size-5"/>
                    </button>
                </div>
                <div class="overflow-hidden rounded-2xl border border-[#2a5fd6]/40 bg-black">
                    <video id="demo-video" :src="src || null" muted playsinline controls controlslist="nodownload" preload="metadata" class="aspect-video w-full bg-black"></video>
                </div>
            </div>
        </div>
    </template>
</section>