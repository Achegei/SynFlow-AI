@extends('layouts.public')

@section('title', 'Moose Loon AI Academy | Canadian Practical AI Education')

<style>
    :root {
        --ml-navy: #00104B;
        --ml-navy-dark: #000A32;
        --ml-blue: #002A6B;
        --ml-red: #C90000;
        --ml-red-dark: #A90000;
        --ml-light: #F7F9FC;
        --ml-border: #E5E9F0;
        --ml-text: #101828;
        --ml-muted: #667085;
    }

    /* ---------------------------------------------------------
       BRAND UTILITIES
    --------------------------------------------------------- */

    .ml-navy {
        color: var(--ml-navy);
    }

    .ml-red {
        color: var(--ml-red);
    }

    .ml-bg-navy {
        background-color: var(--ml-navy);
    }

    .ml-bg-light {
        background-color: var(--ml-light);
    }

    .ml-border {
        border-color: var(--ml-border);
    }

    .ml-container {
        width: 100%;
        max-width: 1280px;
        margin-left: auto;
        margin-right: auto;
        padding-left: 1.25rem;
        padding-right: 1.25rem;
    }

    @media (min-width: 640px) {
        .ml-container {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    }

    @media (min-width: 1024px) {
        .ml-container {
            padding-left: 2rem;
            padding-right: 2rem;
        }
    }


    /* ---------------------------------------------------------
       IMAGE SLIDER
    --------------------------------------------------------- */

    .ml-image-slide {
        transition:
            opacity 1s ease-in-out,
            transform 5s ease-out;
        transform: scale(1.015);
    }

    .ml-image-slide.opacity-100 {
        opacity: 1;
        transform: scale(1);
    }

    .ml-image-slide.opacity-0 {
        opacity: 0;
        transform: scale(1.015);
    }


    /* ---------------------------------------------------------
       SCROLL REVEAL
    --------------------------------------------------------- */

    .ml-reveal {
        opacity: 0;
        transform: translateY(18px);
        transition:
            opacity 0.75s ease,
            transform 0.75s cubic-bezier(.22, 1, .36, 1);
    }

    .ml-reveal.ml-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .ml-reveal-left {
        opacity: 0;
        transform: translateX(-22px);
        transition:
            opacity 0.85s ease,
            transform 0.85s cubic-bezier(.22, 1, .36, 1);
    }

    .ml-reveal-left.ml-visible {
        opacity: 1;
        transform: translateX(0);
    }

    .ml-reveal-right {
        opacity: 0;
        transform: translateX(22px);
        transition:
            opacity 0.85s ease,
            transform 0.85s cubic-bezier(.22, 1, .36, 1);
    }

    .ml-reveal-right.ml-visible {
        opacity: 1;
        transform: translateX(0);
    }

    .ml-delay-1 {
        transition-delay: 100ms;
    }

    .ml-delay-2 {
        transition-delay: 180ms;
    }

    .ml-delay-3 {
        transition-delay: 260ms;
    }

    .ml-delay-4 {
        transition-delay: 340ms;
    }

    .ml-delay-5 {
        transition-delay: 420ms;
    }


    /* ---------------------------------------------------------
       SUBTLE HOVER INTERACTIONS
    --------------------------------------------------------- */

    .ml-card {
        transition:
            transform 250ms ease,
            border-color 250ms ease,
            box-shadow 250ms ease;
    }

    .ml-card:hover {
        transform: translateY(-3px);
    }

    .ml-number {
        transition:
            background-color 250ms ease,
            transform 250ms ease;
    }

    .ml-card:hover .ml-number {
        transform: translateY(-2px);
    }


    /* ---------------------------------------------------------
       IMAGE REVEAL
    --------------------------------------------------------- */

    .ml-image-reveal {
        opacity: 0;
        transform: translateX(-20px);
        transition:
            opacity 0.9s ease,
            transform 0.9s cubic-bezier(.22, 1, .36, 1);
    }

    .ml-image-reveal.ml-visible {
        opacity: 1;
        transform: translateX(0);
    }


    /* ---------------------------------------------------------
       MARQUEE
    --------------------------------------------------------- */

    @keyframes ml-marquee {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    .ml-marquee {
        animation: ml-marquee 35s linear infinite;
    }

    .ml-marquee-wrapper {
        position: relative;
    }

    .ml-marquee-wrapper::before,
    .ml-marquee-wrapper::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        width: 100px;
        z-index: 2;
        pointer-events: none;
    }

    .ml-marquee-wrapper::before {
        left: 0;
        background: linear-gradient(
            to right,
            #ffffff,
            rgba(255, 255, 255, 0)
        );
    }

    .ml-marquee-wrapper::after {
        right: 0;
        background: linear-gradient(
            to left,
            #ffffff,
            rgba(255, 255, 255, 0)
        );
    }


    /* ---------------------------------------------------------
       FINAL CTA MOTION
    --------------------------------------------------------- */

    @keyframes ml-orbit-soft {
        0%, 100% {
            transform: translate(0, 0);
        }

        50% {
            transform: translate(-10px, 8px);
        }
    }

    .ml-orbit-soft {
        animation: ml-orbit-soft 12s ease-in-out infinite;
    }


    /* ---------------------------------------------------------
       ACCESSIBILITY / MOTION
    --------------------------------------------------------- */

    @media (prefers-reduced-motion: reduce) {

        .ml-marquee,
        .ml-orbit-soft {
            animation: none;
        }

        .ml-image-slide,
        .ml-reveal,
        .ml-reveal-left,
        .ml-reveal-right,
        .ml-image-reveal,
        .ml-card,
        .ml-number {
            transition: none;
        }

        .ml-reveal,
        .ml-reveal-left,
        .ml-reveal-right,
        .ml-image-reveal {
            opacity: 1;
            transform: none;
        }

        .ml-image-slide {
            transform: none;
        }
    }

    /* CLASSROOM HERO */

    .ml-classroom-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background: #00104B;
        color: #fff;
    }

    .ml-classroom-background {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        z-index: -2;
    }

    .ml-classroom-overlay {
        position: absolute;
        inset: 0;
        z-index: -1;
        background: linear-gradient(
            90deg,
            rgba(0, 10, 50, .98) 0%,
            rgba(0, 16, 75, .90) 27%,
            rgba(0, 16, 75, .65) 48%,
            rgba(0, 16, 75, .12) 78%,
            rgba(0, 16, 75, .06) 100%
        );
    }

    .ml-classroom-inner {
        min-height: 640px;
        display: flex;
        align-items: center;
        padding-top: 72px;
        padding-bottom: 72px;
    }

    .ml-classroom-copy {
        width: 100%;
        max-width: 610px;
    }

    .ml-classroom-eyebrow {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .14em;
        border-left: 3px solid #C90000;
        padding-left: 12px;
        margin-bottom: 24px;
        color: #fff;
    }

    .ml-classroom-copy h1 {
        font-size: clamp(34px, 4.2vw, 58px);
        font-weight: 800;
        letter-spacing: -.035em;
        line-height: 1.12;
        color: #fff;
    }

    .ml-classroom-copy h1 span {
        display: block;
        color: #FF7777;
    }

    .ml-classroom-description {
        margin-top: 24px;
        font-size: 18px;
        line-height: 1.7;
        color: #F1F5F9;
        max-width: 550px;
    }

    .ml-classroom-secondary {
        margin-top: 15px;
        font-size: 15px;
        line-height: 1.7;
        color: #DCE5F4;
        max-width: 520px;
    }

    .ml-classroom-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 30px;
    }

    .ml-classroom-primary,
    .ml-classroom-partner {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 14px 26px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 15px;
        color: #fff;
        transition: background-color .2s ease;
    }

    .ml-classroom-primary {
        background: #C90000;
    }

    .ml-classroom-primary:hover {
        background: #A90000;
        color: #fff;
    }

    .ml-classroom-partner {
        border: 1px solid rgba(255,255,255,.65);
        background: rgba(0,16,75,.25);
    }

    .ml-classroom-partner:hover {
        background: rgba(255,255,255,.15);
        color: #fff;
    }

    .ml-classroom-trust {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 20px;
        margin-top: 28px;
        font-size: 12px;
        font-weight: 600;
        color: #E2E8F0;
    }

    /* ADMISSIONS TICKER */

    .ml-academy-ticker {
        display: flex;
        align-items: stretch;
        min-height: 49px;
        background: #C90000;
        color: #fff;
        overflow: hidden;
    }

    .ml-ticker-label,
    .ml-ticker-control {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        background: #00104B;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        z-index: 1;
    }

    .ml-ticker-control {
        padding: 12px;
        cursor: pointer;
    }

    .ml-ticker-window {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    .ml-ticker-track {
        display: flex;
        flex: 0 0 auto;
        width: max-content;
        animation: ml-academy-scroll 48s linear infinite;
        will-change: transform;
    }

    .ml-ticker-group {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .ml-ticker-group span {
        white-space: nowrap;
        font-size: 14px;
        font-weight: 600;
        padding: 0 25px;
        border-right: 1px solid rgba(255,255,255,.45);
    }

    @keyframes ml-academy-scroll {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    .ml-ticker-window:hover .ml-ticker-track,
    .ml-ticker-window:focus-within .ml-ticker-track,
    .ml-ticker-track.ml-ticker-paused {
        animation-play-state: paused;
    }

    @media (max-width: 767px) {

        .ml-classroom-background {
            position: relative;
            display: block;
            height: auto;
            aspect-ratio: 16 / 9;
            object-fit: cover;
        }

        .ml-classroom-overlay {
            display: none;
        }

        .ml-classroom-inner {
            min-height: 0;
            padding-top: 36px;
            padding-bottom: 40px;
        }

        .ml-classroom-description {
            font-size: 16px;
        }

        .ml-classroom-copy h1 {
            font-size: clamp(30px, 8vw, 42px);
        }

        .ml-ticker-label {
            font-size: 10px;
            padding: 10px 12px;
        }

        .ml-ticker-group span {
            font-size: 12px;
            padding: 0 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .ml-ticker-track {
            animation: none;
            will-change: auto;
        }

        .ml-ticker-window {
            overflow-x: auto;
        }

        .ml-ticker-group[aria-hidden="true"],
        .ml-ticker-control {
            display: none;
        }
    }


</style>

@section('content')

    {{-- =========================================================
         HERO
    ========================================================== --}}
    <section class="ml-classroom-hero"
         aria-labelledby="academy-hero-title">

    <img
        src="{{ asset('images/academy-classroom-hero.png') }}"
        alt="Illustration of an AI training classroom with an instructor, learners and an automation workflow"
        class="ml-classroom-background"
        fetchpriority="high"
        loading="eager"
        decoding="async"
    >

    <div class="ml-classroom-overlay"></div>

    <div class="ml-container ml-classroom-inner">

        <div class="ml-classroom-copy">

            <p class="ml-classroom-eyebrow">
                Practical Artificial Intelligence Education
            </p>

            <h1 id="academy-hero-title">
                Learn AI.
                <span>Build with AI.</span>
                Prepare for what comes next.
            </h1>

            <p class="ml-classroom-description">
                Develop practical artificial intelligence
                and automation skills through our
                eight-week online, self-paced programme.
                Learn from anywhere, at your own pace.
            </p>

            <p class="ml-classroom-secondary">
                Explore modern AI tools, intelligent agents,
                automation workflows and practical projects
                designed for the modern workforce.
            </p>

            <div class="ml-classroom-actions">

                <a href="{{ route('choose.university') }}"
                   class="ml-classroom-primary">
                    Start Learning
                </a>

                <a href="{{ route('contactus') }}"
                   class="ml-classroom-partner">
                    Partner with us
                </a>

            </div>

            <div class="ml-classroom-trust">
                <span>100% Online</span>
                <span>Self-Paced</span>
                <span>Practical Projects</span>
                <span>Professional Certification</span>
            </div>

        </div>

    </div>

</section>

{{-- HOMEPAGE PROMOTIONAL TICKER --}}

@php
    $academyTickerItems = [
        'Learn AI Today. Lead Tomorrow.',
        'Course Fee: KES 5,500 Only',
        '8 Weeks of Practical AI Education',
        '100% Online and Self-Paced',
        'Build AI Agents and Automation Workflows',
        'Call / WhatsApp: +254 119 066 667',
        'Kipro Centre, Westlands, Nairobi',
        'Enroll Today and Prepare for the Future',
    ];
@endphp

<section class="ml-academy-ticker"
         aria-label="Academy admissions information">

    <a href="{{ route('choose.university') }}"
       class="ml-ticker-label">
        ENROLL NOW
    </a>

    <div class="ml-ticker-window" tabindex="0">

        <div class="ml-ticker-track" id="academy-ticker-track">

            @for($copy = 0; $copy < 2; $copy++)

                <div class="ml-ticker-group"
                     @if($copy > 0) aria-hidden="true" @endif>

                    @foreach($academyTickerItems as $item)
                        <span>{{ $item }}</span>
                    @endforeach

                </div>

            @endfor

        </div>

    </div>

    <button type="button"
            class="ml-ticker-control"
            aria-controls="academy-ticker-track"
            aria-pressed="false"
            onclick="
                const paused = this.getAttribute('aria-pressed') !== 'true';
                this.setAttribute('aria-pressed', String(paused));
                this.textContent = paused ? 'Resume' : 'Pause';
                document.getElementById('academy-ticker-track')
                    .classList.toggle('ml-ticker-paused', paused);
            ">
        Pause
    </button>

</section>



    {{-- AFRICA'S AI FUTURE - FEATURED VIDEO --}}
    <section aria-labelledby="africa-ai-future-title"
             style="background:#F7F9FC;padding:clamp(36px,5vw,64px) 0;border-bottom:1px solid #E5E9F0;">

        <div class="ml-container">
            <div style="max-width:960px;margin:0 auto;text-align:center;">

                <p style="color:#C90000;font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;margin-bottom:14px;">
                    Africa's AI Future
                </p>

                <h2 id="africa-ai-future-title"
                    style="color:#00104B;font-weight:800;font-size:clamp(26px,3.2vw,40px);line-height:1.18;letter-spacing:-.025em;max-width:850px;margin:0 auto 18px;">
                    The Next Generation of African Millionaires Will Be Different
                </h2>

                <p style="color:#475569;font-size:16px;line-height:1.75;max-width:780px;margin:0 auto 28px;">
                    Africa's next generation of innovators and entrepreneurs
                    could emerge from young people building intelligent
                    solutions to the continent's biggest challenges.
                    Every problem presents an opportunity for innovation,
                    entrepreneurship and wealth creation.
                </p>

                <div style="overflow:hidden;border-radius:12px;background:#000;box-shadow:0 12px 35px rgba(0,16,75,.12);">

                    <video controls playsinline preload="metadata"
                           aria-label="The next generation of African millionaires will be different"
                           style="display:block;width:100%;height:auto;max-height:600px;object-fit:contain;">
                        <source src="{{ asset('videos/africa-ai-future.mp4') }}" type="video/mp4">
                        Your browser does not support video playback.
                    </video>

                </div>

                <h3 style="color:#00104B;font-weight:800;font-size:clamp(21px,2.5vw,28px);line-height:1.3;margin-top:28px;">
                    Don't Just Consume AI. Build With It.
                </h3>

                <p style="color:#475569;font-size:16px;line-height:1.75;max-width:720px;margin:12px auto 0;">
                    At Moose Loon AI Academy, we believe young Africans
                    should become developers, innovators and entrepreneurs
                    capable of solving real-world problems through
                    artificial intelligence.
                </p>

                <a href="{{ route('choose.university') }}"
                   style="display:inline-block;margin-top:24px;background:#C90000;color:#fff;padding:14px 28px;border-radius:6px;font-size:15px;font-weight:700;">
                    Start Your AI Journey Today
                </a>

                <p style="color:#00104B;font-size:13px;font-weight:600;line-height:1.8;margin-top:16px;">
                    KES 5,500 &nbsp; | &nbsp; 8 Weeks
                    &nbsp; | &nbsp; 100% Online &amp; Self-Paced
                </p>

            </div>
        </div>

    </section>

    {{-- =========================================================
         CREDIBILITY / POSITIONING STRIP
    ========================================================== --}}
    <section class="border-y border-slate-200 bg-[#F7F9FC]">
        <div class="ml-container">
            <div class="py-7 grid grid-cols-2 md:grid-cols-4 gap-6">

                <div class="text-center md:text-left ml-reveal">
                    <p class="text-sm font-semibold text-[#00104B]">
                        PRACTICAL
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        Learn through application
                    </p>
                </div>

                <div class="text-center md:text-left ml-reveal ml-delay-1">
                    <p class="text-sm font-semibold text-[#00104B]">
                        PROJECT-BASED
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        Build real AI solutions
                    </p>
                </div>

                <div class="text-center md:text-left ml-reveal ml-delay-2">
                    <p class="text-sm font-semibold text-[#00104B]">
                        CAREER-FOCUSED
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        Skills for modern work
                    </p>
                </div>

                <div class="text-center md:text-left ml-reveal ml-delay-3">
                    <p class="text-sm font-semibold text-[#00104B]">
                        GLOBAL
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        Canadian academy, global outlook
                    </p>
                </div>

            </div>
        </div>
    </section>


    {{-- =========================================================
         WHO WE SERVE
    ========================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="ml-container">

            <div class="max-w-3xl ml-reveal">

                <span class="text-sm font-bold uppercase tracking-widest text-[#C90000]">
                    Education for the AI era
                </span>

                <h2 class="mt-4 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold text-[#00104B] leading-tight">
                    AI skills are becoming essential across every field.
                </h2>

                <p class="mt-5 text-[17px] text-slate-600 leading-7">
                    Our programs are designed for people who want to understand AI,
                    work effectively with AI tools, and build practical solutions that
                    solve real problems.
                </p>

            </div>


            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                {{-- CARD --}}
                <div class="ml-card ml-reveal border border-slate-200 rounded-xl p-6 hover:border-[#00104B] hover:shadow-lg">

                    <h3 class="font-bold text-lg text-[#00104B]">
                        Students & Graduates
                    </h3>

                    <p class="mt-2 text-[15px] text-slate-500 leading-6">
                        Build practical AI skills that complement your academic background.
                    </p>

                </div>


                {{-- CARD --}}
                <div class="ml-card ml-reveal ml-delay-1 border border-slate-200 rounded-xl p-6 hover:border-[#00104B] hover:shadow-lg">

                    <h3 class="font-bold text-lg text-[#00104B]">
                        Professionals
                    </h3>

                    <p class="mt-2 text-[15px] text-slate-500 leading-6">
                        Learn how AI can improve productivity, workflows, and professional capability.
                    </p>

                </div>


                {{-- CARD --}}
                <div class="ml-card ml-reveal ml-delay-2 border border-slate-200 rounded-xl p-6 hover:border-[#00104B] hover:shadow-lg">

                    <h3 class="font-bold text-lg text-[#00104B]">
                        Entrepreneurs
                    </h3>

                    <p class="mt-2 text-[15px] text-slate-500 leading-6">
                        Understand how AI can be applied to products, processes, and new opportunities.
                    </p>

                </div>


                {{-- CARD --}}
                <div class="ml-card ml-reveal ml-delay-3 border border-slate-200 rounded-xl p-6 hover:border-[#00104B] hover:shadow-lg">

                    <h3 class="font-bold text-lg text-[#00104B]">
                        Organizations
                    </h3>

                    <p class="mt-2 text-[15px] text-slate-500 leading-6">
                        Equip teams and institutions with practical AI knowledge for the modern workplace.
                    </p>

                </div>

            </div>

        </div>
    </section>


    {{-- =========================================================
         WHY MOOSE LOON
    ========================================================== --}}
    <section class="bg-[#00104B] text-white py-20 sm:py-24">
        <div class="ml-container">

            <div class="grid lg:grid-cols-2 gap-14 lg:gap-20 items-center">

                {{-- LEFT IMAGE --}}
                <div class="relative order-2 lg:order-1 ml-image-reveal">

                    <div class="rounded-2xl overflow-hidden border border-white/10 shadow-2xl">
                        <img src="{{ asset('images/AI-Solutions.png') }}"
                             alt="Practical AI education at Moose Loon AI Academy"
                             class="w-full h-[380px] sm:h-[480px] object-cover">
                    </div>

                    <div class="absolute -bottom-6 -right-4 sm:right-6 bg-white text-[#00104B] rounded-xl shadow-xl p-5 max-w-xs ml-reveal ml-delay-2">

                        <p class="text-xs font-bold uppercase tracking-widest text-[#C90000]">
                            Our approach
                        </p>

                        <p class="mt-2 font-bold">
                            Learn the concepts. Build the systems. Apply the skills.
                        </p>

                    </div>

                </div>


                {{-- RIGHT --}}
                <div class="order-1 lg:order-2">

                    <div class="ml-reveal">

                        <span class="text-sm font-bold uppercase tracking-widest text-red-300">
                            Why Moose Loon AI Academy
                        </span>

                        <h2 class="mt-4 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold leading-tight">
                            AI education designed around practical capability.
                        </h2>

                        <p class="mt-6 text-[17px] text-blue-100 leading-7">
                            AI changes quickly. Learning how to use today's tools is useful,
                            but understanding how to apply AI to real problems is what creates
                            lasting capability.
                        </p>

                    </div>

                    <div class="mt-10 space-y-7">

                        <div class="flex gap-4 ml-reveal ml-delay-1">

                            <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-red-300 font-bold">
                                01
                            </div>

                            <div>
                                <h3 class="font-bold text-lg">
                                    Structured learning
                                </h3>

                                <p class="mt-1 text-blue-100/80">
                                    Clear learning pathways that move from fundamentals
                                    to practical implementation.
                                </p>
                            </div>

                        </div>


                        <div class="flex gap-4 ml-reveal ml-delay-2">

                            <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-red-300 font-bold">
                                02
                            </div>

                            <div>
                                <h3 class="font-bold text-lg">
                                    Hands-on projects
                                </h3>

                                <p class="mt-1 text-blue-100/80">
                                    Students apply concepts by building useful AI-powered
                                    applications and workflows.
                                </p>
                            </div>

                        </div>


                        <div class="flex gap-4 ml-reveal ml-delay-3">

                            <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-red-300 font-bold">
                                03
                            </div>

                            <div>
                                <h3 class="font-bold text-lg">
                                    Career relevance
                                </h3>

                                <p class="mt-1 text-blue-100/80">
                                    Training focuses on skills that can be applied across
                                    modern workplaces and emerging AI roles.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>



    {{-- PROGRAMME OBJECTIVES AND PRACTICAL LEARNING OUTCOMES --}}
    <section id="practical-learning-outcomes"
             aria-labelledby="practical-outcomes-title"
             style="background:#fff;padding:clamp(40px,6vw,80px) 0;border-top:1px solid #E2E8F0;">

        <div class="ml-container">

            <div style="max-width:920px;margin:0 auto 36px;text-align:center;">

                <p style="color:#C90000;font-size:12px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;margin-bottom:14px;">
                    Programme Objectives &amp; Practical Learning Outcomes
                </p>

                <h2 id="practical-outcomes-title"
                    style="font-size:clamp(28px,3.5vw,44px);font-weight:800;color:#00104B;line-height:1.2;">
                    We Don't Just Teach AI.
                </h2>

                <p style="font-size:clamp(20px,2.5vw,30px);font-weight:800;color:#C90000;line-height:1.3;margin-top:12px;">
                    We Teach Students to Solve Real-World Problems With AI.
                </p>

            </div>

            <div style="background:#F7F9FC;border:1px solid #E2E8F0;border-left:4px solid #C90000;border-radius:12px;padding:clamp(20px,3vw,32px);margin-bottom:36px;">

                <h3 style="font-size:24px;font-weight:800;color:#00104B;margin-bottom:20px;">
                    Programme Objectives
                </h3>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,280px),1fr));gap:18px;">

                    <div style="display:flex;align-items:flex-start;gap:12px;">
                        <span style="color:#C90000;font-weight:800;">01</span>
                        <p style="color:#334155;line-height:1.7;">Empower students to identify real-world problems and develop AI-powered solutions.</p>
                    </div>

                    <div style="display:flex;align-items:flex-start;gap:12px;">
                        <span style="color:#C90000;font-weight:800;">02</span>
                        <p style="color:#334155;line-height:1.7;">Develop practical solutions that benefit schools, homes and communities.</p>
                    </div>

                    <div style="display:flex;align-items:flex-start;gap:12px;">
                        <span style="color:#C90000;font-weight:800;">03</span>
                        <p style="color:#334155;line-height:1.7;">Improve digital literacy and technological confidence.</p>
                    </div>

                    <div style="display:flex;align-items:flex-start;gap:12px;">
                        <span style="color:#C90000;font-weight:800;">04</span>
                        <p style="color:#334155;line-height:1.7;">Strengthen entrepreneurial and innovation skills.</p>
                    </div>

                </div>
            </div>

            <h3 style="font-size:clamp(24px,3vw,32px);font-weight:800;color:#00104B;text-align:center;margin-bottom:12px;">
                Practical AI Projects and Learning Outcomes
            </h3>

            <p style="color:#475569;text-align:center;line-height:1.7;max-width:760px;margin:0 auto 28px;">
                Explore examples of real-world challenges students can address by applying artificial intelligence, automation and innovative thinking.
            </p>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:18px;">

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 01</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">School Cleanliness</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Develop AI-assisted solutions to identify dirty areas, improve school cleanliness and organise cleaning schedules.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 02</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Waste Management</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Develop smart waste sorting, collection and recycling solutions.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 03</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Water Conservation</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Identify water wastage and leaking taps, and develop water conservation solutions.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 04</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Electricity Conservation</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Develop AI-assisted solutions to reduce unnecessary electricity consumption.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 05</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">School Gardens</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Use AI to identify plant diseases and recommend watering schedules.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 06</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Food Wastage</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Develop solutions to monitor and reduce food wastage in school dining halls.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 07</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Personal Hygiene</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Create AI-powered educational programmes that promote personal hygiene and healthy habits.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 08</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Lost and Found</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Develop intelligent digital systems to help students recover lost belongings.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 09</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Academic Performance</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Create personalised AI study assistants to improve learning outcomes.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 10</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Time Management</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Develop intelligent study, revision and school activity schedules.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 11</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">School Libraries</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Develop AI-powered book recommendation and library management solutions.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 12</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Environmental Protection</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Develop solutions to promote tree planting and environmental conservation.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 13</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">School Maintenance</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Create digital systems for reporting broken desks, leaking taps and damaged school facilities.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 14</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Student Innovation</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Identify everyday school and community challenges and develop practical AI-powered solutions.</p>
                </article>

                <article style="background:#fff;border:1px solid #E2E8F0;border-top:3px solid #00104B;border-radius:10px;padding:22px;">
                    <p style="color:#C90000;font-size:12px;font-weight:800;margin-bottom:10px;">PROJECT 15</p>
                    <h4 style="color:#00104B;font-size:18px;font-weight:800;margin-bottom:10px;">Entrepreneurship</h4>
                    <p style="color:#475569;font-size:15px;line-height:1.7;">Identify local problems and develop innovative AI-assisted business solutions.</p>
                </article>

            </div>

            <div style="margin-top:36px;background:#F0F5FC;border-radius:12px;padding:28px;text-align:center;">
                <p style="color:#00104B;font-size:clamp(17px,2vw,21px);font-weight:700;line-height:1.7;">
                    Moose Loon AI Academy goes beyond teaching Artificial Intelligence by empowering students to become innovators, critical thinkers and practical problem-solvers.
                </p>
            </div>

            <div style="margin-top:28px;background:#00104B;color:#fff;border-radius:12px;padding:clamp(24px,4vw,40px);text-align:center;">

                <h3 style="font-size:24px;font-weight:800;margin-bottom:24px;">
                    Our Approach
                </h3>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,200px),1fr));gap:12px;">

                    <div style="border:1px solid rgba(255,255,255,.3);border-radius:8px;padding:18px;">
                        <p style="font-size:13px;font-weight:700;color:#FCA5A5;margin-bottom:8px;">STEP 01</p>
                        <p style="font-size:18px;font-weight:800;">Identify a Problem</p>
                    </div>

                    <div style="border:1px solid rgba(255,255,255,.3);border-radius:8px;padding:18px;">
                        <p style="font-size:13px;font-weight:700;color:#FCA5A5;margin-bottom:8px;">STEP 02</p>
                        <p style="font-size:18px;font-weight:800;">Apply AI</p>
                    </div>

                    <div style="border:1px solid rgba(255,255,255,.3);border-radius:8px;padding:18px;">
                        <p style="font-size:13px;font-weight:700;color:#FCA5A5;margin-bottom:8px;">STEP 03</p>
                        <p style="font-size:18px;font-weight:800;">Create a Solution</p>
                    </div>

                    <div style="border:1px solid rgba(255,255,255,.3);border-radius:8px;padding:18px;">
                        <p style="font-size:13px;font-weight:700;color:#FCA5A5;margin-bottom:8px;">STEP 04</p>
                        <p style="font-size:18px;font-weight:800;">Make an Impact</p>
                    </div>

                </div>

                <a href="{{ route('choose.university') }}"
                   style="display:inline-block;margin-top:28px;background:#C90000;color:#fff;padding:14px 28px;border-radius:6px;font-weight:700;">
                    Start Your AI Learning Journey
                </a>

            </div>

        </div>

    </section>

    {{-- =========================================================
         ACADEMY CURRICULUM PATHWAYS
    ========================================================== --}}
    <section class="bg-[#F7F9FC] py-20 sm:py-24">
      <div class="ml-container">
        <div class="max-w-4xl mx-auto text-center ml-reveal">
          <p class="text-sm font-bold uppercase tracking-widest text-[#C90000]"> MOOSE LOON AI ACADEMY</p>
          <p class="mt-3 text-slate-600 font-semibold">Canadian Practical AI Skills for the Modern Workforce</p>
          <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-[#00104B]">Certificate in Artificial Intelligence &amp; Automation Systems</h2>
          <p class="mt-4 text-lg font-bold text-[#C90000]">FROM AI BEGINNER TO PRACTICAL AI AUTOMATION SKILLS</p>
          <p class="mt-3 text-slate-700 font-semibold">8 Weeks | 3 Learning Stages | 100% Self-Paced Online</p>
        </div>
        <div class="max-w-4xl mx-auto mt-10 text-slate-700 leading-8 text-base sm:text-lg space-y-4">
          <h3 class="text-2xl font-bold text-[#00104B]"> Transform Your Future with Artificial Intelligence</h3>
          <p>Artificial Intelligence is transforming how we learn, teach, work, and prepare for the future. From personalized learning and smarter academic solutions to intelligent business automation, AI is creating new possibilities across education, industries, and the global workforce.</p>
          <p>Whether you are a student, researcher, educator, entrepreneur, or aspiring professional, this programme equips you with practical AI knowledge and automation skills to enhance learning, improve productivity, support academic and professional development, and prepare for future career opportunities.</p>
          <p class="font-semibold">Don’t just witness the AI revolution. Develop the skills to be part of it.</p>
          <p>Explore new career possibilities with Moose Loon AI Academy and take the next step toward an AI-powered future.</p>
        </div>
        <div class="mt-14 text-center"><h3 class="text-2xl sm:text-3xl font-bold text-[#00104B]"> Your AI Learning Journey</h3><p class="mt-3 text-slate-600">Foundation → Intermediate → Advanced</p></div>
            @php
                $pathways = [
                    [
                        'slug' => 'foundation',
                        'number' => '01',
                        'title' => 'Foundation',
                        'subtitle' => 'Understand & Apply',
                        'modules' => 32,
                        'description' => 'Develop essential AI literacy, effective prompting, responsible AI practices, chatbot fundamentals and introductory automation skills.',
                        'topics' => ['AI Fundamentals', 'Prompt Engineering', 'Chatbots & Workflows'],
                    ],
                    [
                        'slug' => 'intermediate',
                        'number' => '02',
                        'title' => 'Intermediate',
                        'subtitle' => 'Analyze, Build & Troubleshoot',
                        'modules' => 20,
                        'description' => 'Understand data flows, APIs, webhooks, JSON, Python foundations, testing, debugging and reliable AI-powered systems.',
                        'topics' => ['APIs & Webhooks', 'Testing & Debugging', 'Python & Data'],
                    ],
                    [
                        'slug' => 'advanced',
                        'number' => '03',
                        'title' => 'Advanced',
                        'subtitle' => 'Integrate, Deploy & Commercialize',
                        'modules' => 17,
                        'description' => 'Build n8n automations, AI chat and WhatsApp agents, voice solutions and practical client-ready AI systems.',
                        'topics' => ['n8n Automation', 'WhatsApp & Voice Agents', 'Final Project'],
                    ],
                ];
            @endphp

            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($pathways as $pathway)
                    <a href="{{ route('curriculum.stage', ['stage' => $pathway['slug']]) }}"
                       class="group ml-reveal block h-full rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#00104B] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-blue-200">

                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-[#00104B] text-sm font-bold text-white">
                                {{ $pathway['number'] }}
                            </span>

                        </div>

                        <h3 class="mt-7 text-2xl font-bold text-[#00104B]">
                            {{ $pathway['title'] }}
                        </h3>

                        <p class="mt-2 text-sm font-semibold text-slate-500">
                            {{ $pathway['subtitle'] }}
                        </p>

                        <p class="mt-5 text-[15px] leading-7 text-slate-600">
                            {{ $pathway['description'] }}
                        </p>

                        <div class="mt-6 flex flex-wrap gap-2">
                            @foreach($pathway['topics'] as $topic)
                                <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-700">
                                    {{ $topic }}
                                </span>
                            @endforeach
                        </div>

                        <div class="mt-8 border-t border-slate-100 pt-6">
                            <span class="inline-flex w-full items-center justify-center gap-3 rounded-xl bg-[#00104B] px-6 py-4 text-sm font-bold text-white shadow-md transition-all duration-300 ease-out group-hover:-translate-y-1 group-hover:bg-[#C90000] group-hover:shadow-xl group-focus-visible:bg-[#C90000] group-focus-visible:shadow-xl">
                                Explore Curriculum
                                <span aria-hidden="true" class="inline-block text-lg leading-none transition-transform duration-300 group-hover:translate-x-2">
                                    &rarr;
                                </span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <p class="mt-9 text-center text-sm text-slate-500">
                One progressive learning journey: Foundation → Intermediate → Advanced.
            </p>
<div class="mt-14 max-w-4xl mx-auto"><h3 class="text-2xl sm:text-3xl font-bold text-[#00104B] text-center"> Complete AI Certification Pathway</h3><p class="mt-3 text-center font-semibold text-slate-700">FOUNDATION → INTERMEDIATE → ADVANCED</p><div class="mt-8 rounded-2xl bg-white border border-slate-200 p-6 sm:p-8"><h4 class="text-xl sm:text-2xl font-bold text-[#00104B]">Stage 01 — Foundation</h4><p class="mt-2 text-slate-600 font-semibold">Understand &amp; Apply Artificial Intelligence</p><h5 class="mt-5 font-bold text-[#C90000]">Key Learning Areas</h5><ol class="mt-3 list-decimal pl-6 space-y-2 text-slate-700 leading-7"><li>Artificial Intelligence Fundamentals — AI concepts, generative AI, and practical applications.</li><li>Prompt Engineering — Creating and improving effective AI prompts.</li><li>AI Tools &amp; Workplace Productivity — Applying AI to professional tasks, academic activities, and business operations.</li><li>AI Chatbots &amp; Assistants — Understanding chatbots, AI assistants, and intelligent agents.</li><li>Introduction to Workflow Automation — Understanding automation, n8n, APIs, webhooks, and connected systems.</li><li>Responsible AI &amp; Practical Assessment — AI ethics, privacy, security, and practical applications.</li></ol><p class="mt-5 text-slate-700 leading-7"><strong>Learning Outcome:</strong> Confidently use AI tools, create effective prompts, identify automation opportunities, and understand AI-powered workflows.</p></div>
<div class="mt-8 rounded-2xl bg-white border border-slate-200 p-6 sm:p-8"><h4 class="text-xl sm:text-2xl font-bold text-[#00104B]">Stage 02 — Intermediate</h4><p class="mt-2 text-slate-600 font-semibold">Analyze, Build &amp; Troubleshoot AI Systems</p><h5 class="mt-5 font-bold text-[#C90000]">Key Learning Areas</h5><ol class="mt-3 list-decimal pl-6 space-y-2 text-slate-700 leading-7"><li>AI Systems &amp; Workflow Design — Understanding automation architecture and system operations.</li><li>APIs, Webhooks &amp; Integrations — Connecting applications using APIs, HTTP, JSON, and webhooks.</li><li>Automation Testing &amp; Troubleshooting — Debugging errors, analyzing logs, and identifying system failures.</li><li>Python, Machine Learning &amp; Databases — Introduction to programming, machine learning, and data management.</li><li>AI Models &amp; Structured Data — Working with large language models and structured outputs.</li><li>Security, Monitoring &amp; System Reliability — Authentication, error handling, monitoring, and system protection.</li></ol><p class="mt-5 text-slate-700 leading-7"><strong>Learning Outcome:</strong> Analyze AI systems, build connected workflows, troubleshoot automation failures, and improve system reliability.</p></div>
<div class="mt-8 rounded-2xl bg-white border border-slate-200 p-6 sm:p-8"><h4 class="text-xl sm:text-2xl font-bold text-[#00104B]">Stage 03 — Advanced</h4><p class="mt-2 text-slate-600 font-semibold">Integrate, Deploy &amp; Commercialize AI Solutions</p><h5 class="mt-5 font-bold text-[#C90000]">Key Learning Areas</h5><ol class="mt-3 list-decimal pl-6 space-y-2 text-slate-700 leading-7"><li>Advanced AI &amp; Business Applications — Applying AI and automation to business challenges.</li><li>AI Workflow Automation with n8n — Building advanced workflows using n8n, APIs, and webhooks.</li><li>AI Chatbots &amp; Intelligent Agents — Developing conversational AI assistants and intelligent agents.</li><li>WhatsApp &amp; Voice AI Automation — Building WhatsApp AI agents, AI voice receptionists, and automated calling systems.</li><li>AI Systems Integration &amp; Practical Projects — Developing, testing, and demonstrating AI-powered business solutions.</li><li>AI Entrepreneurship &amp; Commercialization — Pricing automation services, presenting solutions, and acquiring clients.</li></ol><p class="mt-5 text-slate-700 leading-7"><strong>Learning Outcome:</strong> Design, integrate, and demonstrate AI automation solutions, develop intelligent agents, and explore AI-powered business opportunities.</p></div>
<div class="mt-12"><h3 class="text-2xl font-bold text-[#00104B]"> Why Choose Moose Loon AI Academy?</h3><ul class="mt-5 space-y-3 text-slate-700 leading-7"><li>✅ Practical AI Certification — Complete an 8-week structured training programme.</li><li>✅ Flexible Learning — Study 100% online at your own pace.</li><li>✅ 24/7 Instructor Support — Access round-the-clock instructor guidance and learning assistance throughout your training journey.</li><li>✅ Beginner-Friendly — No prior programming experience required.</li><li>✅ Industry-Relevant Skills — Develop practical AI systems and workflow automation skills.</li><li>✅ Verifiable Certification — Receive a certificate with online verification upon successful completion.</li><li>✅ Career Opportunity Support — Access guidance and support for local and international career opportunities.</li></ul></div>
<div class="mt-12 rounded-2xl bg-[#00104B] text-white p-8 text-center"><h3 class="text-2xl font-bold"> Affordable AI Education</h3><p class="mt-4 text-4xl font-bold">KES 5,500 ONLY</p><p class="mt-2 text-blue-100">One-Time Payment | Complete 8-Week Programme</p><p class="mt-4 text-blue-100">Invest in practical AI skills that can strengthen your academic development, professional capabilities, entrepreneurship potential, and future career prospects.</p></div>
<div class="mt-12 text-slate-700 leading-8 space-y-4"><h3 class="text-2xl font-bold text-[#00104B]"> Your AI Skills. Your Passport to Global Opportunities.</h3><p>What if your AI skills became your passport to global career opportunities?</p><p>At Moose Loon AI Academy, we don’t just teach you Artificial Intelligence. We equip you with practical, job-ready AI skills and support you in accessing local and international employment opportunities.</p><p>Employers worldwide are increasingly seeking professionals who can apply Artificial Intelligence to solve problems, improve productivity, and develop innovative solutions.</p><p>Whether you aspire to work locally, pursue international opportunities, advance your career, or establish your own AI-powered business, practical AI skills can help you prepare for the next step.</p><p class="font-bold">Don’t just look for opportunities. Prepare yourself to qualify for them!</p></div>
<div class="mt-12 text-center"><h3 class="text-2xl font-bold text-[#00104B]"> Your AI Journey Starts Here</h3><p class="mt-3 text-lg font-semibold text-slate-700">Learn AI Today. Lead Tomorrow.</p><a href="{{ url('/curriculum') }}" class="mt-5 inline-flex items-center justify-center rounded-xl bg-[#C90000] px-9 py-4 font-bold text-white hover:bg-red-700">ENROLL NOW →</a><p class="mt-7 text-slate-600"> Canadian AI Education | Global Workforce Skills</p><p class="mt-2 text-slate-600">📍 Kipro Centre, 2nd Floor, Office B02-B, Sports Road, Westlands, Nairobi, Kenya.</p><p class="mt-2 text-slate-600">📞 Phone / WhatsApp: +254 119 066 667</p></div></div>
      </div>
    </section>

    {{-- =========================================================
         BUILD REAL PROJECTS
    ========================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="ml-container">

            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <div>

                    <div class="ml-reveal">

                        <span class="text-sm font-bold uppercase tracking-widest text-[#C90000]">
                            Learning by doing
                        </span>

                        <h2 class="mt-4 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold text-[#00104B] leading-tight">
                            Don't just study AI. Learn how to build with it.
                        </h2>

                        <p class="mt-6 text-lg text-slate-600 leading-8">
                            Practical projects give learners an opportunity to move from
                            concepts to implementation and demonstrate what they can actually do.
                        </p>

                    </div>

                    <div class="mt-9 space-y-4">

                        @foreach([
                            'AI assistants and chatbots',
                            'AI-powered customer support experiences',
                            'Workflow automation systems',
                            'AI agent workflows',
                            'API and webhook integrations',
                            'Practical business and productivity applications'
                        ] as $index => $project)

                            <div class="flex items-center gap-3 ml-reveal {{ $index % 3 === 1 ? 'ml-delay-1' : ($index % 3 === 2 ? 'ml-delay-2' : '') }}">

                                <span class="w-1.5 h-1.5 rounded-full bg-[#C90000] flex-shrink-0"></span>

                                <span class="text-slate-700">
                                    {{ $project }}
                                </span>

                            </div>

                        @endforeach

                    </div>

                </div>


                <div class="relative ml-reveal-right">

                    <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-xl">
                        <img src="{{ asset('images/agent.jpg') }}"
                             alt="AI project development and practical learning"
                             class="w-full h-[420px] sm:h-[500px] object-cover">
                    </div>

                    <div class="absolute -bottom-6 -left-5 sm:left-6 bg-[#00104B] text-white rounded-xl shadow-xl p-5 max-w-xs ml-reveal ml-delay-2">

                        <p class="text-xs uppercase tracking-widest text-red-300 font-bold">
                            Student experience
                        </p>

                        <p class="mt-2 font-semibold">
                            From learning the concept to applying it in a working project.
                        </p>

                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- =========================================================
         LEARNING MODEL
    ========================================================== --}}
    <section class="bg-[#00104B] py-20 sm:py-24 text-white">
        <div class="ml-container">

            <div class="max-w-3xl ml-reveal">

                <span class="text-sm font-bold uppercase tracking-widest text-red-300">
                    Our learning model
                </span>

                <h2 class="mt-4 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold leading-tight">
                    A clear path from understanding to application.
                </h2>

                <p class="mt-5 text-lg text-blue-100 leading-8">
                    Students progress through a practical learning cycle designed to
                    help them understand AI concepts, apply them, and demonstrate their
                    capabilities through projects.
                </p>

            </div>


            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-5">

                <div class="ml-card ml-reveal rounded-xl border border-white/10 bg-white/5 p-7">

                    <span class="text-4xl font-extrabold text-white/20">
                        01
                    </span>

                    <h3 class="mt-5 text-xl font-bold">
                        Learn
                    </h3>

                    <p class="mt-3 text-blue-100/80 leading-7">
                        Build an understanding of the principles, tools, technologies,
                        and methods behind modern AI.
                    </p>

                </div>


                <div class="ml-card ml-reveal ml-delay-1 rounded-xl border border-white/10 bg-white/5 p-7">

                    <span class="text-4xl font-extrabold text-white/20">
                        02
                    </span>

                    <h3 class="mt-5 text-xl font-bold">
                        Build
                    </h3>

                    <p class="mt-3 text-blue-100/80 leading-7">
                        Turn concepts into practical projects using AI models,
                        automation tools, APIs, and connected systems.
                    </p>

                </div>


                <div class="ml-card ml-reveal ml-delay-2 rounded-xl border border-white/10 bg-white/5 p-7">

                    <span class="text-4xl font-extrabold text-white/20">
                        03
                    </span>

                    <h3 class="mt-5 text-xl font-bold">
                        Apply
                    </h3>

                    <p class="mt-3 text-blue-100/80 leading-7">
                        Develop the confidence to use AI skills in academic,
                        professional, entrepreneurial, and organizational settings.
                    </p>

                </div>

            </div>

        </div>
    </section>


    {{-- =========================================================
         TECHNOLOGY ECOSYSTEM
    ========================================================== --}}
    <section id="industries" class="bg-white py-20 sm:py-24 overflow-hidden">
        <div class="ml-container">

            <div class="text-center max-w-3xl mx-auto ml-reveal">

                <span class="text-sm font-bold uppercase tracking-widest text-[#C90000]">
                    Modern AI ecosystem
                </span>

                <h2 class="mt-4 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold text-[#00104B]">
                    Learn with the tools shaping modern AI work.
                </h2>

                <p class="mt-5 text-[17px] text-slate-600 leading-7">
                    Our practical learning environment introduces students to modern
                    AI and automation technologies used across today's digital ecosystem.
                </p>

            </div>


            <div class="mt-12 relative ml-marquee-wrapper overflow-hidden">

                <div class="flex items-center gap-16 whitespace-nowrap ml-marquee w-max">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/N8n-logo-new.png') }}"
                         alt="n8n">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Make-Logo.png') }}"
                         alt="Make">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Zapier_Logo.png') }}"
                         alt="Zapier">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Canva_Logo.png') }}"
                         alt="Canva">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Amazon_Web_Services_Logo.png') }}"
                         alt="Amazon Web Services">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Relevance_AI_Logo.png') }}"
                         alt="Relevance AI">

                    {{-- DUPLICATE FOR CONTINUOUS MARQUEE --}}

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/N8n-logo-new.png') }}"
                         alt="n8n">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Make-Logo.png') }}"
                         alt="Make">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Zapier_Logo.png') }}"
                         alt="Zapier">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Canva_Logo.png') }}"
                         alt="Canva">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Amazon_Web_Services_Logo.png') }}"
                         alt="Amazon Web Services">

                    <img class="h-10 sm:h-12 w-auto grayscale opacity-60 hover:opacity-100 transition"
                         src="{{ asset('images/Relevance_AI_Logo.png') }}"
                         alt="Relevance AI">

                </div>

            </div>

        </div>
    </section>


    {{-- =========================================================
         CAREER OUTCOMES
    ========================================================== --}}
    <section class="bg-[#F7F9FC] py-20 sm:py-24">
        <div class="ml-container">

            <div class="grid lg:grid-cols-2 gap-14 items-start">

                <div class="ml-reveal">

                    <span class="text-sm font-bold uppercase tracking-widest text-[#C90000]">
                        Career development
                    </span>

                    <h2 class="mt-4 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold text-[#00104B] leading-tight">
                        Build skills that can travel with you.
                    </h2>

                    <p class="mt-6 text-lg text-slate-600 leading-8">
                        AI is becoming part of how organizations operate across industries.
                        Our training helps learners develop practical capabilities that can
                        support multiple career directions.
                    </p>

                    <div class="mt-8">
                        <a href="{{ route('ai.onboarding.step', ['step' => 1]) }}"
                           class="inline-flex items-center px-6 py-3 rounded-lg bg-[#00104B] text-white font-semibold hover:bg-[#002A6B] transition">
                            Start Your Learning Journey
                        </a>
                    </div>

                </div>


                <div class="grid sm:grid-cols-2 gap-4">

                    @foreach([
                        'AI Automation Specialist',
                        'AI Solutions Developer',
                        'Prompt Engineering',
                        'AI Operations',
                        'Workflow Automation',
                        'AI Consulting',
                        'AI Product Development',
                        'AI Freelancing'
                    ] as $index => $career)

                        <div class="ml-card ml-reveal {{ $index % 4 === 1 ? 'ml-delay-1' : ($index % 4 === 2 ? 'ml-delay-2' : ($index % 4 === 3 ? 'ml-delay-3' : '')) }} bg-white border border-slate-200 rounded-xl px-5 py-4">

                            <span class="font-semibold text-[#00104B]">
                                {{ $career }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>
    </section>


    {{-- =========================================================
         CERTIFICATION
    ========================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="ml-container">

            <div class="rounded-2xl bg-[#00104B] overflow-hidden ml-reveal">

                <div class="grid lg:grid-cols-2">

                    <div class="p-8 sm:p-12 lg:p-14">

                        <span class="text-sm font-bold uppercase tracking-widest text-red-300">
                            Professional development
                        </span>

                        <h2 class="mt-4 text-[1.75rem] sm:text-[2rem] font-bold text-white">
                            Demonstrate what you have learned.
                        </h2>

                        <p class="mt-5 text-blue-100 leading-8">
                            Learners who successfully complete the applicable program
                            requirements can receive a professional certificate of completion
                            reflecting their participation and learning journey.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">

                            <div class="px-4 py-2 rounded-lg bg-white/10 text-sm text-white">
                                Practical learning
                            </div>

                            <div class="px-4 py-2 rounded-lg bg-white/10 text-sm text-white">
                                Project experience
                            </div>

                            <div class="px-4 py-2 rounded-lg bg-white/10 text-sm text-white">
                                Certificate of completion
                            </div>

                        </div>

                    </div>


                    <div class="bg-white/5 p-8 sm:p-12 lg:p-14 flex items-center">

                        <div class="w-full border border-white/15 rounded-xl p-7 sm:p-8 ml-reveal ml-delay-2">

                            <div class="text-center">

                                <p class="text-xs uppercase tracking-[0.25em] text-red-300 font-bold">
                                    Moose Loon AI Academy
                                </p>

                                <div class="mt-5 h-px bg-white/10"></div>

                                <p class="mt-7 text-sm text-blue-100">
                                    Professional Certificate
                                </p>

                                <h3 class="mt-2 text-2xl font-bold text-white">
                                    Artificial Intelligence & Automation Systems
                                </h3>

                                <div class="mt-7 h-px bg-white/10"></div>

                                <p class="mt-5 text-xs text-blue-100/70">
                                    Issued upon successful completion of the applicable
                                    program requirements.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>


    @php
        // Look up published student photos from the existing admin Media Gallery.
        $studentPhotos = \App\Models\GalleryImage::query()
            ->where('is_published', true)
            ->where('media_type', 'photo')
            ->whereIn('title', ['Wekesa Mark Tobbie', 'Abdiweli Ali Musse'])
            ->whereNotNull('image_path')
            ->orderByDesc('published_at')
            ->get()
            ->keyBy('title');

        $studentPhoto1 = $studentPhotos->get('Wekesa Mark Tobbie');
        $studentPhoto2 = $studentPhotos->get('Abdiweli Ali Musse');
    @endphp
    {{-- =========================================================
         TESTIMONIALS
    ========================================================== --}}
    <section class="bg-[#F7F9FC] py-20 sm:py-24">
        <div class="ml-container">

            <div class="text-center max-w-3xl mx-auto ml-reveal">

                <span class="text-sm font-bold uppercase tracking-widest text-[#C90000]">
                    Student experience
                </span>

                <h2 class="mt-4 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold text-[#00104B]">
                    Learning should create confidence.
                </h2>

                <p class="mt-5 text-[17px] text-slate-600 leading-7">
                    Hear from learners as they develop practical skills and discover
                    new ways to work with AI.
                </p>

            </div>


            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-5">

                <div class="ml-card ml-reveal bg-white border border-slate-200 rounded-xl p-7">

                    <div class="text-[#C90000] text-3xl font-serif">
                        “
                    </div>

                    <p class="mt-3 text-slate-600 leading-7">
                        The practical approach helped me move beyond simply
                        understanding AI and start thinking about how I could apply
                        it to real work.
                    </p>

                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 shrink-0 rounded-full overflow-hidden bg-[#00104B] flex items-center justify-center">
                                @if($studentPhoto1)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($studentPhoto1->image_path) }}"
                                        alt="Wekesa Mark Tobbie"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="text-white text-sm font-bold">WT</span>
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-[#00104B]">
                                    Wekesa Mark Tobbie
                                </p>
                            </div>
                        </div>

                        <p class="font-bold text-[#00104B]">
                            Student
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            Moose Loon AI Academy
                        </p>

                    </div>

                </div>


                <div class="ml-card ml-reveal ml-delay-1 bg-white border border-slate-200 rounded-xl p-7">

                    <div class="text-[#C90000] text-3xl font-serif">
                        “
                    </div>

                    <p class="mt-3 text-slate-600 leading-7">
                        Building projects made the learning experience much more
                        meaningful. I could see how the concepts connected to
                        practical applications.
                    </p>

                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 shrink-0 rounded-full overflow-hidden bg-[#00104B] flex items-center justify-center">
                                @if($studentPhoto2)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($studentPhoto2->image_path) }}"
                                        alt="Abdiweli Ali Musse"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="text-white text-sm font-bold">AM</span>
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-[#00104B]">
                                    Abdiweli Ali Musse
                                </p>
                            </div>
                        </div>
                        <p class="font-bold text-[#00104B]">
                            Learner
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            Moose Loon AI Academy
                        </p>

                    </div>

                </div>


                <div class="ml-card ml-reveal ml-delay-2 bg-white border border-slate-200 rounded-xl p-7">

                    <div class="text-[#C90000] text-3xl font-serif">
                        “
                    </div>

                    <p class="mt-3 text-slate-600 leading-7">
                        The focus on modern AI tools and workflows gave me a clearer
                        understanding of where these technologies fit into today's
                        professional environment.
                    </p>

                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 shrink-0 rounded-full overflow-hidden bg-[#00104B] flex items-center justify-center">
                                @if(\Illuminate\Support\Facades\Storage::disk('public')->exists('testimonials/joseph-juma.jpg'))
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('testimonials/joseph-juma.jpg') }}"
                                        alt="Joseph Juma"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="text-white text-sm font-bold">JJ</span>
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-[#00104B]">
                                    Joseph Juma
                                </p>
                            </div>
                        </div>
                        <p class="font-bold text-[#00104B]">
                            Learner
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            Moose Loon AI Academy
                        </p>

                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- =========================================================
         OUR INSTITUTIONAL PARTNERS
    ========================================================== --}}
    @if($institutionalPartners->isNotEmpty())
        <section class="bg-[#F7F9FC] py-20 sm:py-24"
                 aria-labelledby="institutional-partners-heading">
            <div class="ml-container">

                <div class="text-center max-w-3xl mx-auto ml-reveal">
                    <span class="text-sm font-bold uppercase tracking-widest text-[#C90000]">
                        Our Institutional Partners
                    </span>

                    <h2 id="institutional-partners-heading"
                        class="mt-4 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold text-[#00104B]">
                        Building AI-ready institutions together.
                    </h2>

                    <p class="mt-5 text-[17px] text-slate-600 leading-7">
                        Collaborating with educational institutions to expand
                        access to practical, ethical and productive AI education.
                    </p>
                </div>

                <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($institutionalPartners as $partner)
                        <article class="ml-card ml-reveal bg-white border border-slate-200 rounded-xl p-7 text-center">

                            <div class="h-24 flex items-center justify-center">
                                @if($partner->logo_path)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo_path) }}"
                                        alt="{{ $partner->name }} logo"
                                        class="max-h-20 max-w-full object-contain"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-20 h-20 rounded-xl bg-slate-100 flex items-center justify-center text-[#00104B]">
                                        <span class="text-2xl font-bold">
                                            {{ mb_strtoupper(mb_substr($partner->name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <h3 class="mt-5 text-lg font-bold text-[#00104B]">
                                {{ $partner->name }}
                            </h3>

                            @if($partner->public_description)
                                <p class="mt-3 text-sm text-slate-600 leading-6">
                                    {{ $partner->public_description }}
                                </p>
                            @endif

                            @if($partner->website_url)
                                <a href="{{ $partner->website_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex mt-5 text-sm font-semibold text-[#C90000] hover:underline">
                                    Visit Institution Website
                                </a>
                            @endif

                        </article>
                    @endforeach
                </div>

            </div>
        </section>
    @endif

    {{-- =========================================================
         MOOSE LOON AI ACADEMY PHOTO GALLERY
    ========================================================== --}}
    <section class="bg-white py-20 sm:py-24"
             aria-labelledby="homepage-gallery-heading">
            <div class="ml-container">

                <div class="text-center max-w-3xl mx-auto ml-reveal">
                    <span class="text-sm font-bold uppercase tracking-widest text-[#C90000]">
                        Our Gallery
                    </span>

                    <h2 id="homepage-gallery-heading"
                        class="mt-4 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold text-[#00104B]">
                        Moments from our AI learning community.
                    </h2>

                    <p class="mt-5 text-[17px] text-slate-600 leading-7">
                        Explore highlights from our training sessions,
                        AI orientations, institutional partnerships,
                        workshops and academy events.
                    </p>
                </div>

                @if($featuredGalleryImages->isNotEmpty())
                <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach($featuredGalleryImages as $photo)
                        <article class="ml-card ml-reveal overflow-hidden rounded-xl bg-white border border-slate-200">

                            <div class="{{ $photo->media_type === 'video_upload'
    ? ''
    : 'aspect-[4/3]' }} overflow-hidden bg-slate-100"
    @if($photo->media_type === 'video_upload')
        style="aspect-ratio: 9 / 16;"
    @endif>

                                @if($photo->media_type === 'photo')
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo->image_path) }}"
                                        alt="{{ $photo->alt_text ?: $photo->title }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                    >

                                @elseif($photo->media_type === 'video_upload')
                                    <video
                                        controls
                                        preload="none"
                                        playsinline
                                        poster="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo->image_path) }}"
                                        aria-label="{{ $photo->title }}"
                                        class="w-full h-full object-contain bg-black"
                                    >
                                        <source
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo->video_path) }}"
                                            type="video/mp4"
                                        >
                                        Your browser does not support HTML5 video.
                                    </video>

                                @elseif($photo->media_type === 'youtube')
                                    @php
                                        $youtubeId = \App\Support\GalleryMediaValidator::youtubeVideoId(
                                            $photo->youtube_url ?? ''
                                        );
                                    @endphp

                                    @if($youtubeId)
                                        <iframe
                                            src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}"
                                            title="{{ $photo->title }}"
                                            loading="lazy"
                                            referrerpolicy="strict-origin-when-cross-origin"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            allowfullscreen
                                            class="w-full h-full border-0"
                                        ></iframe>
                                    @else
                                        <div class="flex h-full items-center justify-center p-6 text-center text-sm text-slate-600">
                                            Video unavailable.
                                        </div>
                                    @endif

                                @endif

                            </div>

                            <div class="p-5">

                                <p class="text-xs font-bold uppercase tracking-wider text-[#C90000]">
                                    {{ $photo->category }}
                                </p>

                                <h3 class="mt-3 text-lg font-bold text-[#00104B]">
                                    {{ $photo->title }}
                                </h3>

                                @if($photo->caption)
                                    <p class="mt-3 text-sm text-slate-600 leading-6">
                                        {{ $photo->caption }}
                                    </p>
                                @endif

                            </div>
                        </article>
                    @endforeach

                </div>
                @else
                    <p class="mt-10 text-center text-slate-600">
                        Explore our Academy gallery for photos and videos
                        from our learning community.
                    </p>
                @endif

                <div class="mt-12 text-center">
                    <a href="{{ route('gallery') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-[#C90000] px-7 py-3.5 text-sm font-bold text-white transition hover:bg-[#A90000]">
                        View Full Gallery
                    </a>
                </div>

            </div>
    </section>

    {{-- =========================================================
         INSTITUTIONAL PARTNERSHIP
    ========================================================== --}}
    <section class="bg-white py-20 sm:py-24">
        <div class="ml-container">

            <div class="rounded-2xl border border-slate-200 overflow-hidden ml-reveal">

                <div class="grid lg:grid-cols-2">

                    <div class="bg-[#00104B] text-white p-8 sm:p-12 lg:p-14">

                        <span class="text-sm font-bold uppercase tracking-widest text-red-300">
                            Institutional learning
                        </span>

                        <h2 class="mt-4 text-[1.75rem] sm:text-[2rem] font-bold leading-tight">
                            Bring practical AI education to your institution.
                        </h2>

                        <p class="mt-5 text-blue-100 leading-8">
                            Schools, colleges, universities, and training organizations
                            can explore academic partnership opportunities with
                            Moose Loon AI Academy.
                        </p>

                        <div class="mt-8">

                            <a href="{{ route('contactus') }}"
                               class="inline-flex items-center px-6 py-3 rounded-lg bg-[#C90000] text-white font-semibold hover:bg-[#A90000] transition">
                                Become an Academic Partner
                            </a>

                        </div>

                    </div>


                    <div class="p-8 sm:p-12 lg:p-14 bg-[#F7F9FC]">

                        <h3 class="text-xl font-bold text-[#00104B] ml-reveal">
                            Designed for educational environments
                        </h3>

                        <div class="mt-7 space-y-5">

                            <div class="flex gap-4 ml-reveal ml-delay-1">

                                <span class="flex-shrink-0 w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-[#C90000] font-bold">
                                    1
                                </span>

                                <div>
                                    <h4 class="font-semibold text-[#00104B]">
                                        Structured curriculum
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-500">
                                        A clear pathway for delivering practical AI education.
                                    </p>
                                </div>

                            </div>


                            <div class="flex gap-4 ml-reveal ml-delay-2">

                                <span class="flex-shrink-0 w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-[#C90000] font-bold">
                                    2
                                </span>

                                <div>
                                    <h4 class="font-semibold text-[#00104B]">
                                        Flexible delivery
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Suitable for online, guided, hybrid, or institutional learning models.
                                    </p>
                                </div>

                            </div>


                            <div class="flex gap-4 ml-reveal ml-delay-3">

                                <span class="flex-shrink-0 w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-[#C90000] font-bold">
                                    3
                                </span>

                                <div>
                                    <h4 class="font-semibold text-[#00104B]">
                                        Practical outcomes
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Students develop applied AI knowledge through projects and practical exercises.
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- =========================================================
         FINAL ADMISSIONS CTA
    ========================================================== --}}
    <section class="bg-[#F7F9FC] py-20 sm:py-24">
        <div class="ml-container">

            <div class="relative overflow-hidden rounded-2xl bg-[#00104B] px-7 py-12 sm:px-12 sm:py-16 text-center ml-reveal">

                <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3 ml-orbit-soft"></div>

                <div class="absolute bottom-0 left-0 w-48 h-48 bg-[#C90000]/20 rounded-full translate-y-1/2 -translate-x-1/3 ml-orbit-soft"
                     style="animation-delay: -6s;"></div>

                <div class="relative">

                    <span class="text-sm font-bold uppercase tracking-[0.2em] text-red-300">
                        Admissions
                    </span>

                    <h2 class="mt-5 text-[1.75rem] sm:text-[2rem] lg:text-[2.125rem] font-bold text-white leading-tight max-w-4xl mx-auto">
                        Your future with AI starts with learning.
                    </h2>

                    <p class="mt-5 text-lg text-blue-100 max-w-2xl mx-auto leading-8">
                        Explore practical AI education designed to help you understand
                        the technology, build with it, and apply it with confidence.
                    </p>

                    <div class="mt-9 flex flex-wrap justify-center gap-4">

                        <a href="{{ route('choose.university') }}"
                           class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg bg-[#C90000] text-white font-semibold hover:bg-[#A90000] transition">
                            Start Learning
                        </a>

                        <a href="{{ route('contactus') }}"
                           class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg border border-white/30 text-white font-semibold hover:bg-white/10 transition">
                            Partner with us
                        </a>

                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- =========================================================
         SCROLL REVEAL + IMAGE ROTATOR
    ========================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
             * ----------------------------------------------------
             * SCROLL REVEAL
             * ----------------------------------------------------
             */

            const revealElements = document.querySelectorAll(
                '.ml-reveal, .ml-reveal-left, .ml-reveal-right, .ml-image-reveal'
            );

            if ('IntersectionObserver' in window) {

                const revealObserver = new IntersectionObserver(
                    function (entries, observer) {

                        entries.forEach(function (entry) {

                            if (entry.isIntersecting) {

                                entry.target.classList.add('ml-visible');

                                observer.unobserve(entry.target);
                            }

                        });

                    },
                    {
                        threshold: 0.12,
                        rootMargin: '0px 0px -40px 0px'
                    }
                );

                revealElements.forEach(function (element) {
                    revealObserver.observe(element);
                });

            } else {

                revealElements.forEach(function (element) {
                    element.classList.add('ml-visible');
                });

            }


            /*
             * ----------------------------------------------------
             * HERO IMAGE ROTATOR
             * ----------------------------------------------------
             */

            const slides = document.querySelectorAll('.ml-image-slide');

            if (!slides.length) {
                return;
            }

            let currentSlide = 0;

            setInterval(function () {

                slides[currentSlide].classList.remove('opacity-100');
                slides[currentSlide].classList.add('opacity-0');

                currentSlide = (currentSlide + 1) % slides.length;

                slides[currentSlide].classList.remove('opacity-0');
                slides[currentSlide].classList.add('opacity-100');

            }, 5000);

        });
    </script>

@endsection