<section id="contact" class="relative isolate overflow-hidden bg-ink px-5 py-16 lg:py-10">

    {{-- Background waves (traced from the design). They sit behind everything and never catch clicks. --}}
    <div class="pointer-events-none absolute left-0 top-0 -z-10 aspect-[700/480] w-[max(360px,min(56vw,900px))]" style="-webkit-mask-image:linear-gradient(to right,#000 55%,transparent);mask-image:linear-gradient(to right,#000 55%,transparent)"><x-contact.bg-tl/></div>
    <div class="pointer-events-none absolute right-0 top-0 -z-10 aspect-[688/460] w-[max(340px,min(55vw,880px))]" style="-webkit-mask-image:linear-gradient(to left,#000 55%,transparent);mask-image:linear-gradient(to left,#000 55%,transparent)"><x-contact.bg-tr/></div>
    <div class="pointer-events-none absolute bottom-0 left-0 -z-10 aspect-[700/455] w-[max(360px,min(56vw,900px))]" style="-webkit-mask-image:linear-gradient(to right,#000 55%,transparent);mask-image:linear-gradient(to right,#000 55%,transparent)"><x-contact.bg-bl/></div>
    <div class="pointer-events-none absolute bottom-0 right-0 -z-10 aspect-[688/455] w-[max(340px,min(55vw,880px))]" style="-webkit-mask-image:linear-gradient(to left,#000 55%,transparent);mask-image:linear-gradient(to left,#000 55%,transparent)"><x-contact.bg-br/></div>
    <div class="pointer-events-none absolute inset-0 -z-10"><x-contact.bg-haze/></div>

    <div class="mx-auto max-w-[1080px]">
        <div class="grid gap-y-8 lg:grid-cols-[minmax(0,459fr)_minmax(0,452fr)] lg:gap-x-[clamp(48px,9.9vw,124px)]">

            {{-- 1. Heading --}}
            <div class="lg:col-start-2 lg:row-start-1">
                <span class="skill-pill inline-flex h-10 items-center gap-2.5 rounded-full px-5 text-[15px] font-medium">
                    <x-icon name="send" class="size-[18px] text-[#19ccf9]"/> Get in Touch
                </span>

                <h2 class="mt-4 text-[clamp(2.25rem,4.2vw,3.25rem)] font-extrabold leading-none tracking-[-0.03em]">
                    Contact <span class="bg-gradient-to-r from-[#0a8cfd] to-[#0a6cf0] bg-clip-text text-transparent">Me</span>
                </h2>

                <p class="mt-4 max-w-[22rem] text-[1rem] leading-relaxed text-white/90">
                    Have a project in mind, a collaboration or just want to say hello? Feel free to reach out!
                </p>

                <div class="mt-4 h-[3px] w-[5.25rem] rounded-full bg-gradient-to-r from-[#44aed6] to-[#1f6ee0]"></div>
            </div>

            {{-- 2. Form card --}}
            <div class="lg:col-start-1 lg:row-start-1 lg:row-span-2 lg:self-center">
                <div class="ct-card p-5 sm:p-8">

                    <div class="flex items-center gap-4">
                        <span class="ct-bubble grid size-14 shrink-0 place-items-center rounded-full">
                            <x-icon name="message-dots" class="size-8 text-[#1ea9ff]"/>
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-[1.4rem] font-semibold leading-tight">Send a Message</h3>
                            <p class="mt-1 text-[.85rem] text-white/85">I'll get back to you as soon as possible.</p>
                        </div>
                    </div>

                    @if ($sent)
                        {{-- Success state --}}
                        <div class="mt-8 flex flex-col items-center rounded-[22px] border border-[#2f8cff]/40 bg-[#0a3a9a]/20 px-6 py-12 text-center" role="status">
                            <span class="grid size-16 place-items-center rounded-full bg-[#1a7bff]/20 text-[#35c6ff] shadow-[0_0_30px_-4px_rgba(30,150,255,.7)]">
                                <x-icon name="check-circle" class="size-9"/>
                            </span>
                            <h4 class="mt-5 text-[1.3rem] font-semibold">Message sent!</h4>
                            <p class="mt-2 max-w-[18rem] text-[.95rem] leading-relaxed text-white/80">
                                Thank you for reaching out. I have sent a confirmation to your email and I will reply very soon.
                            </p>
                            <button type="button" wire:click="another" class="ct-ghost mt-6 inline-flex h-11 items-center rounded-full px-6 text-[.9rem] font-medium">
                                Send another message
                            </button>
                        </div>
                    @else
                        <form wire:submit="send" class="mt-7 space-y-4" novalidate>

                            {{-- Honeypot (hidden from people) --}}
                            <div class="absolute -left-[9999px] size-0 overflow-hidden opacity-0" aria-hidden="true">
                                <label>Website <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label>
                            </div>

                            {{-- Name --}}
                            <div>
                                <div class="relative">
                                    <x-icon name="user" class="pointer-events-none absolute left-5 top-1/2 size-[22px] -translate-y-1/2 text-white"/>
                                    <input type="text" wire:model.blur="name" id="ct-name" name="name" autocomplete="name" placeholder="Your Name"
                                           aria-label="Your name" @error('name') aria-invalid="true" @enderror
                                           class="ct-field h-14 w-full pl-14 pr-5 @error('name') ct-field-error @enderror">
                                </div>
                                @error('name') <p class="mt-1.5 pl-2 text-[.8rem] text-[#ff8da1]">{{ $message }}</p> @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <div class="relative">
                                    <x-icon name="mail" class="pointer-events-none absolute left-5 top-1/2 size-[22px] -translate-y-1/2 text-white"/>
                                    <input type="email" wire:model.blur="email" id="ct-email" name="email" autocomplete="email" inputmode="email" placeholder="Your Email"
                                           aria-label="Your email" @error('email') aria-invalid="true" @enderror
                                           class="ct-field h-14 w-full pl-14 pr-5 @error('email') ct-field-error @enderror">
                                </div>
                                @error('email') <p class="mt-1.5 pl-2 text-[.8rem] text-[#ff8da1]">{{ $message }}</p> @enderror
                            </div>

                            {{-- Message --}}
                            <div>
                                <div class="relative">
                                    <x-icon name="message-square" class="pointer-events-none absolute left-5 top-[1.15rem] size-[22px] text-white"/>
                                    <textarea wire:model.blur="message" id="ct-message" name="message" rows="5" placeholder="Your Message"
                                              aria-label="Your message" @error('message') aria-invalid="true" @enderror
                                              class="ct-field min-h-[10rem] w-full resize-y py-4 pl-14 pr-5 leading-relaxed @error('message') ct-field-error @enderror"></textarea>
                                </div>
                                @error('message') <p class="mt-1.5 pl-2 text-[.8rem] text-[#ff8da1]">{{ $message }}</p> @enderror
                            </div>

                            @if ($failure)
                                <p class="rounded-2xl border border-[#ff8da1]/40 bg-[#ff3b5c]/10 px-4 py-3 text-[.875rem] text-[#ffb3c0]" role="alert">{{ $failure }}</p>
                            @endif

                            <button type="submit" wire:loading.attr="disabled" wire:target="send" class="ct-send mt-2 flex h-14 w-full items-center justify-center gap-3 rounded-full text-[1rem] font-semibold">
                                <span wire:loading.remove wire:target="send" class="flex items-center gap-3">
                                    <x-icon name="send" class="size-5"/> Send Message
                                </span>
                                <span wire:loading wire:target="send" class="flex items-center gap-3">
                                    <span class="size-5 animate-spin rounded-full border-2 border-white/40 border-t-white"></span> Sending...
                                </span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- 3. Contact details --}}
            <ul class="grid gap-4 sm:grid-cols-2 lg:col-start-2 lg:row-start-2 lg:gap-x-[1.125rem] lg:gap-y-3">
                <li>
                    <a href="mailto:{{ $contact['email'] }}" class="ct-tile">
                        <x-icon name="mail" class="ct-ico size-8 text-[#2aa8ff]"/>
                        <span class="min-w-0"><b>Email</b><small>{{ $contact['email'] }}</small></span>
                    </a>
                </li>
                <li>
                    <a href="tel:{{ $contact['phone_link'] }}" class="ct-tile">
                        <x-icon name="phone-call" class="ct-ico size-8 text-[#2aa8ff]"/>
                        <span class="min-w-0"><b>Phone</b><small>{{ $contact['phone'] }}</small></span>
                    </a>
                </li>
                <li>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($contact['location']) }}" target="_blank" rel="noopener" class="ct-tile">
                        <x-icon name="map-pin" class="ct-ico size-8 text-[#19ccf9]"/>
                        <span class="min-w-0"><b>Location</b><small>{{ $contact['location'] }}</small></span>
                    </a>
                </li>
                <li>
                    <a href="https://wa.me/{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="ct-tile">
                        <x-icon name="whatsapp" class="ct-ico size-8 text-[#25d366]"/>
                        <span class="min-w-0"><b>WhatsApp</b><small>Chat on WhatsApp</small></span>
                    </a>
                </li>
                <li>
                    <a href="{{ $contact['github'] }}" target="_blank" rel="noopener" class="ct-tile">
                        <x-icon name="github" class="size-8 text-white"/>
                        <span class="min-w-0"><b>GitHub</b><small>{{ $contact['github_label'] }}</small></span>
                    </a>
                </li>
                <li class="flex">
                    <a href="{{ asset($cv) }}" download class="ct-send flex h-12 w-full self-center items-center justify-center gap-3 rounded-full px-6 text-[1rem] font-semibold">
                        <x-icon name="download" class="size-5"/> Download CV
                    </a>
                </li>
            </ul>
        </div>
    </div>
</section>
