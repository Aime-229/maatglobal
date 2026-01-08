<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maat Global Solutions | Innovation & Structuration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { orange: '#FF8C00', black: '#0A0A0A', dark: '#111111' }
                    },
                    fontFamily: { 'roboto': ['Roboto', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #0A0A0A; color: white; }
        .nav-scrolled { background: rgba(10, 10, 10, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,140,0,0.2); }
        [x-cloak] { display: none !important; }
        .wave-container { position: absolute; bottom: 0; left: 0; width: 100%; line-height: 0; transform: rotate(180deg); }
        .wave-container svg { position: relative; display: block; width: calc(100% + 1.3px); height: 80px; }
        .wave-container .shape-fill { fill: #FFFFFF; }

        /* Wave Separator for Footer */
        .wave-separator { position: absolute; top: -1px; left: 0; width: 100%; overflow: hidden; line-height: 0; }
        .wave-separator svg { position: relative; display: block; width: calc(100% + 1.3px); height: 80px; }
        .wave-fill { fill: #0A0A0A; }

        /* Typing Animation */
        .typing-text {
            border-right: 3px solid #FF8C00;
            padding-right: 8px;
            animation: blink 0.7s step-end infinite;
            display: inline-block;
            min-width: 20px;
        }

        @keyframes blink {
            from, to { border-color: transparent; }
            50% { border-color: #FF8C00; }
        }

        /* Timeline Horizontal - Design Moderne */
        .timeline-container {
            position: relative;
        }

        /* Ligne de connexion principale */
        .timeline-line {
            position: absolute;
            top: 60px;
            left: 10%;
            right: 10%;
            height: 4px;
            background: linear-gradient(90deg, #FF8C00 0%, #FF8C00 25%, rgba(255,140,0,0.3) 25%, rgba(255,140,0,0.3) 50%, rgba(255,140,0,0.3) 50%, rgba(255,140,0,0.3) 75%, rgba(255,140,0,0.2) 75%, rgba(255,140,0,0.2) 100%);
            z-index: 0;
        }

        @media (max-width: 1024px) {
            .timeline-line {
                display: none;
            }
        }

        /* Carte timeline moderne */
        .timeline-card {
            position: relative;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .timeline-card:hover {
            transform: translateY(-10px);
        }

        .timeline-card::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #FF8C00, #ff9500);
            transform: scaleX(0);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .timeline-card:hover::after {
            transform: scaleX(1);
        }

        /* Numéro de l'étape - Design circulaire avec pulse */
        .step-number {
            position: relative;
            animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse-ring {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(255, 140, 0, 0.4);
            }
            50% {
                box-shadow: 0 0 0 20px rgba(255, 140, 0, 0);
            }
        }

        .timeline-card:hover .step-number {
            animation: none;
            box-shadow: 0 0 30px rgba(255, 140, 0, 0.5);
        }

        /* Icône avec rotation au hover */
        .step-icon {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .timeline-card:hover .step-icon {
            transform: rotateY(360deg);
        }

        /* Badge numéro alternatif */
        .step-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #FF8C00, #ff6b00);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.2rem;
            color: white;
            box-shadow: 0 4px 15px rgba(255, 140, 0, 0.4);
            z-index: 10;
        }

        /* Design Projets - Cartes Immersives */
        .project-card {
            position: relative;
            overflow: hidden;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(10,10,10,0.3) 0%, rgba(10,10,10,0.9) 100%);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1;
        }

        .project-card:hover::before {
            background: linear-gradient(180deg, rgba(255,140,0,0.4) 0%, rgba(10,10,10,0.95) 100%);
        }

        .project-card img {
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .project-card:hover img {
            transform: scale(1.15);
        }

        .project-content {
            position: relative;
            z-index: 2;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .project-card:hover .project-content {
            transform: translateY(0);
            opacity: 1;
        }

        .project-header {
            position: relative;
            z-index: 2;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .project-card:hover .project-header {
            transform: translateY(-10px);
        }

        /* Badge secteur avec animation */
        .sector-badge {
            position: relative;
            overflow: hidden;
        }

        .sector-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .project-card:hover .sector-badge::before {
            left: 100%;
        }

        /* Stats projet */
        .project-stat {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body>

    <nav id="main-nav" class="fixed w-full z-50 transition-all duration-500 py-6 px-6 lg:px-16 flex justify-between items-center bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100" x-data="{ mobileMenuOpen: false }">
        <div class="flex items-center gap-3">
            <a href="/" class="flex items-center gap-3">
                <img src="/images/logo.png" alt="Maat Global Solutions" class="h-16 w-auto">
            </a>
        </div>

        <!-- Desktop Menu -->
        <div class="hidden md:flex space-x-10 text-xs font-bold uppercase tracking-[0.2em]">
            <a href="/" class="text-brand-orange">Accueil</a>
            <a href="/apropos" class="text-gray-700 hover:text-brand-orange transition">À propos</a>
            <a href="/services" class="text-gray-700 hover:text-brand-orange transition">Nos services</a>
            <a href="/contact" class="text-gray-700 hover:text-brand-orange transition">Contact</a>
        </div>

        <a href="/contact" class="hidden lg:block bg-brand-orange text-white px-8 py-3 rounded-full text-xs font-bold uppercase tracking-widest hover:scale-105 transition-all shadow-lg hover:shadow-xl">Travaillons ensemble</a>

        <!-- Mobile Menu Button -->
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-brand-black focus:outline-none z-50 relative">
            <svg x-show="!mobileMenuOpen" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <svg x-show="mobileMenuOpen" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-x-full"
             x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-x-0"
             x-transition:leave-end="opacity-0 transform translate-x-full"
             class="fixed top-0 right-0 w-full h-screen bg-white md:hidden z-40 pt-32 px-6"
             @click.away="mobileMenuOpen = false"
             x-cloak>
            <div class="flex flex-col space-y-8 text-center">
                <a href="/" class="text-brand-orange text-2xl font-bold uppercase tracking-wider" @click="mobileMenuOpen = false">Accueil</a>
                <a href="/apropos" class="text-brand-black hover:text-brand-orange transition text-2xl font-bold uppercase tracking-wider" @click="mobileMenuOpen = false">À propos</a>
                <a href="/services" class="text-brand-black hover:text-brand-orange transition text-2xl font-bold uppercase tracking-wider" @click="mobileMenuOpen = false">Nos services</a>
                <a href="/contact" class="text-brand-black hover:text-brand-orange transition text-2xl font-bold uppercase tracking-wider" @click="mobileMenuOpen = false">Contact</a>
                <a href="/contact" class="bg-brand-orange text-white px-8 py-4 rounded-full font-bold uppercase tracking-widest hover:bg-white hover:text-brand-orange transition-all mx-auto mt-8 border-2 border-brand-orange" @click="mobileMenuOpen = false">Travaillons ensemble</a>
            </div>
        </div>
    </nav>

    <section id="accueil" class="relative h-screen flex items-center justify-center text-center px-6 overflow-hidden pt-32" x-data="{
        currentSlide: 0,
        slides: [
            'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1920&q=80',
            'https://images.unsplash.com/photo-1518770660439-4636190af475?w=1920&q=80',
            'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&q=80'
        ]
    }" x-init="setInterval(() => { currentSlide = (currentSlide + 1) % slides.length }, 5000)">

        <!-- Carrousel d'images en arrière-plan -->
        <div class="absolute inset-0">
            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="currentSlide === index"
                     x-transition:enter="transition ease-out duration-2000"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-2000"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0">
                    <img :src="slide" class="w-full h-full object-cover" alt="Background">
                    <div class="absolute inset-0 bg-gradient-to-b from-brand-black/95 via-brand-black/75 to-brand-black/90"></div>
                </div>
            </template>
        </div>

        <!-- Gradient supplémentaire en haut pour le logo -->
        <div class="absolute top-0 left-0 right-0 h-40 bg-gradient-to-b from-brand-black/90 via-brand-black/50 to-transparent z-5"></div>

        <div class="relative z-10 max-w-5xl" data-aos="zoom-out" data-aos-duration="1500">
            <!-- Main Title -->
            <h5 class="text-4xl md:text-6xl lg:text-7xl font-black leading-tight mb-8">
                MAAT <span class="text-brand-orange">GLOBAL</span> SOLUTIONS
            </h5>

            <!-- Animated Typing Text -->
            <div class="text-3xl md:text-5xl lg:text-6xl font-black text-brand-orange mb-8 min-h-[80px] lg:min-h-[100px] flex items-center justify-center">
                <h1 id="typing-container" class="typing-text"></h1>
            </div>

            <!-- Subtitle -->
            <p class="text-white/90 text-lg md:text-2xl max-w-3xl mx-auto mb-12 font-light tracking-wide">
                Des projets innovants à fort impact économique et social
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col md:flex-row justify-center gap-6 mb-12">
                <a href="{{ route('apropos') }}" class="bg-brand-orange text-white px-10 py-5 rounded-full font-bold text-sm md:text-base uppercase tracking-wider transition-all hover:bg-white hover:text-brand-orange hover:scale-105 shadow-xl">
                    Découvrir notre vision
                </a>
                <a href="{{ route('contact') }}" class="border-2 border-white text-white px-10 py-5 rounded-full font-bold text-sm md:text-base uppercase tracking-wider transition-all hover:bg-white hover:text-brand-black hover:scale-105 shadow-xl">
                    Proposer un projet
                </a>
            </div>

            <!-- Scroll Indicator -->
            <div class="animate-bounce mt-16">
                <svg class="w-6 h-6 mx-auto text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </div>
        </div>

        <div class="wave-container">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V46.35C25,65.52,73.12,73,121.39,71,175.49,68.86,241.54,71.21,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Qui sommes-nous ? -->
    <section id="qui-sommes-nous" class="bg-white py-32 text-brand-black">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Qui sommes-nous ?</span>
                    <h2 class="text-4xl lg:text-5xl font-black mt-4 mb-6 leading-tight">
                        Architectes de <span class="text-brand-orange">projets d'excellence</span> en Afrique
                    </h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6 text-justify">
                        Maat Global Solutions est une entreprise de droit béninois à vocation internationale, spécialisée dans la conception, la structuration et le développement de projets innovants à fort impact économique et social.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed mb-8 text-justify">
                        Nous accompagnons la création de plateformes, d’entreprises et de solutions durables dans des secteurs stratégiques tels que le digital, la finance alternative, la logistique, l’immobilier et l’investissement.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed mb-8 text-justify">
                        Chaque projet porté par Maat Global Solutions dispose de sa propre identité, de son équipe dédiée et de son site professionnel indépendant.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-brand-orange/10 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="font-bold">Expertise reconnue</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-brand-orange/10 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="font-bold">Approche sur-mesure</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-brand-orange/10 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="font-bold">Résultats mesurables</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6" data-aos="fade-left">
                    <div class="bg-gradient-to-br from-brand-orange to-orange-600 p-10 rounded-3xl text-white text-center transform hover:scale-105 transition-all">
                        <div class="text-5xl font-black mb-2">20+</div>
                        <div class="text-sm uppercase tracking-wider opacity-90">Projets Structurés</div>
                    </div>
                    <div class="bg-gradient-to-br from-zinc-900 to-brand-black p-10 rounded-3xl text-white text-center transform hover:scale-105 transition-all">
                        <div class="text-5xl font-black mb-2">5+</div>
                        <div class="text-sm uppercase tracking-wider opacity-90">Filiales Actives</div>
                    </div>
                    <div class="bg-gradient-to-br from-zinc-900 to-brand-black p-10 rounded-3xl text-white text-center transform hover:scale-105 transition-all">
                        <div class="text-5xl font-black mb-2">100%</div>
                        <div class="text-sm uppercase tracking-wider opacity-90">Satisfaction Client</div>
                    </div>
                    <div class="bg-gradient-to-br from-brand-orange to-orange-600 p-10 rounded-3xl text-white text-center transform hover:scale-105 transition-all">
                        <div class="text-5xl font-black mb-2">10+</div>
                        <div class="text-sm uppercase tracking-wider opacity-90">Années d'Expertise</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Nos Services -->
    <section id="services" class="relative bg-brand-black py-32 text-white overflow-hidden">
        <!-- Decorative Background Elements -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-orange/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-brand-orange/5 rounded-full blur-3xl"></div>

        <!-- Grid Pattern Overlay -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#FF8C00_1px,transparent_1px),linear-gradient(to_bottom,#FF8C00_1px,transparent_1px)] bg-[size:4rem_4rem]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center mb-24" data-aos="fade-up">
                <div class="inline-flex items-center gap-3 mb-6">
                    <div class="h-px w-12 bg-gradient-to-r from-transparent to-brand-orange"></div>
                    <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Nos Domaines d'Excellence</span>
                    <div class="h-px w-12 bg-gradient-to-l from-transparent to-brand-orange"></div>
                </div>
                <h2 class="text-5xl lg:text-7xl font-black mb-8 leading-tight">
                    Six pôles d'expertise<br/>
                    <span class="bg-gradient-to-r from-brand-orange via-orange-500 to-brand-orange bg-clip-text text-transparent">intégrés et complémentaires</span>
                </h2>
                <p class="text-gray-400 text-xl max-w-3xl mx-auto leading-relaxed">
                    Des solutions innovantes et structurées pour transformer vos ambitions en réussites concrètes
                </p>
            </div>

            <!-- Bento Grid Layout - Services -->
            <div class="grid grid-cols-1 lg:grid-cols-6 lg:grid-rows-2 gap-6 mb-16">
                <!-- Service 1: Ingénierie (Large - 2 cols, 2 rows) -->
                <div class="lg:col-span-2 lg:row-span-2 group relative bg-gradient-to-br from-zinc-900 to-zinc-800 rounded-3xl p-10 border border-zinc-700 hover:border-brand-orange transition-all duration-500 cursor-pointer overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-brand-orange/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>

                    <div class="relative z-10 h-full flex flex-col">
                        <div class="flex items-start justify-between mb-8">
                            <div class="w-16 h-16 bg-gradient-to-br from-brand-orange to-orange-600 rounded-2xl flex items-center justify-center group-hover:scale-110 group-hover:rotate-12 transition-all duration-500">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <span class="text-7xl font-black text-white/5 group-hover:text-brand-orange/20 transition-colors">01</span>
                        </div>

                        <div class="flex-grow">
                            <h3 class="text-3xl font-black mb-4 text-white group-hover:text-brand-orange transition-colors">Ingénierie & Structuration</h3>
                            <p class="text-gray-400 leading-relaxed text-lg mb-6">Conception rigoureuse et structuration complète de projets d'envergure, de l'idée initiale à la mise en œuvre opérationnelle.</p>
                        </div>

                        <div class="flex items-center gap-3 text-brand-orange font-semibold group-hover:gap-5 transition-all mt-auto">
                            <span>Explorer</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Service 2: Digital (Medium - 2 cols, 1 row) -->
                <div class="lg:col-span-2 group relative bg-gradient-to-br from-blue-950 to-blue-900 rounded-3xl p-8 border border-blue-800 hover:border-blue-500 transition-all duration-500 cursor-pointer overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-blue-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>

                    <div class="relative z-10">
                        <div class="flex items-start justify-between mb-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center group-hover:scale-110 group-hover:rotate-12 transition-all duration-500">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="text-5xl font-black text-white/5 group-hover:text-blue-500/20 transition-colors">02</span>
                        </div>

                        <h3 class="text-2xl font-black mb-3 text-white group-hover:text-blue-400 transition-colors">Digital & Plateformes Web</h3>
                        <p class="text-blue-200 leading-relaxed">Solutions digitales innovantes et transformation numérique pour propulser votre entreprise.</p>
                    </div>
                </div>

                <!-- Service 3: Finance (Medium - 2 cols, 1 row) -->
                <div class="lg:col-span-2 group relative bg-gradient-to-br from-green-950 to-green-900 rounded-3xl p-8 border border-green-800 hover:border-green-500 transition-all duration-500 cursor-pointer overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute bottom-0 right-0 w-48 h-48 bg-green-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>

                    <div class="relative z-10">
                        <div class="flex items-start justify-between mb-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-xl flex items-center justify-center group-hover:scale-110 group-hover:rotate-12 transition-all duration-500">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="text-5xl font-black text-white/5 group-hover:text-green-500/20 transition-colors">03</span>
                        </div>

                        <h3 class="text-2xl font-black mb-3 text-white group-hover:text-green-400 transition-colors">Finance Alternative</h3>
                        <p class="text-green-200 leading-relaxed">Solutions fintech et mécanismes de financement innovants pour soutenir la croissance.</p>
                    </div>
                </div>

                <!-- Service 4: Logistique (Medium - 2 cols, 1 row) -->
                <div class="lg:col-span-2 group relative bg-gradient-to-br from-purple-950 to-purple-900 rounded-3xl p-8 border border-purple-800 hover:border-purple-500 transition-all duration-500 cursor-pointer overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute top-0 left-0 w-48 h-48 bg-purple-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>

                    <div class="relative z-10">
                        <div class="flex items-start justify-between mb-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl flex items-center justify-center group-hover:scale-110 group-hover:rotate-12 transition-all duration-500">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                                </svg>
                            </div>
                            <span class="text-5xl font-black text-white/5 group-hover:text-purple-500/20 transition-colors">04</span>
                        </div>

                        <h3 class="text-2xl font-black mb-3 text-white group-hover:text-purple-400 transition-colors">Logistique Internationale</h3>
                        <p class="text-purple-200 leading-relaxed">Gestion optimale de la supply chain et facilitation des échanges commerciaux.</p>
                    </div>
                </div>

                <!-- Service 5: Immobilier (Medium - 2 cols, 1 row) -->
                <div class="lg:col-span-2 group relative bg-gradient-to-br from-red-950 to-red-900 rounded-3xl p-8 border border-red-800 hover:border-red-500 transition-all duration-500 cursor-pointer overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-red-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>

                    <div class="relative z-10">
                        <div class="flex items-start justify-between mb-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-700 rounded-xl flex items-center justify-center group-hover:scale-110 group-hover:rotate-12 transition-all duration-500">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <span class="text-5xl font-black text-white/5 group-hover:text-red-500/20 transition-colors">05</span>
                        </div>

                        <h3 class="text-2xl font-black mb-3 text-white group-hover:text-red-400 transition-colors">Immobilier & Hébergement</h3>
                        <p class="text-red-200 leading-relaxed">Développement de projets immobiliers et solutions d'hébergement adaptées.</p>
                    </div>
                </div>

                <!-- Service 6: Incubation (Medium - 2 cols, 1 row) -->
                <div class="lg:col-span-2 group relative bg-gradient-to-br from-yellow-950 to-yellow-900 rounded-3xl p-8 border border-yellow-800 hover:border-yellow-500 transition-all duration-500 cursor-pointer overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-yellow-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>

                    <div class="relative z-10">
                        <div class="flex items-start justify-between mb-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-yellow-500 to-yellow-700 rounded-xl flex items-center justify-center group-hover:scale-110 group-hover:rotate-12 transition-all duration-500">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <span class="text-5xl font-black text-white/5 group-hover:text-yellow-500/20 transition-colors">06</span>
                        </div>

                        <h3 class="text-2xl font-black mb-3 text-white group-hover:text-yellow-400 transition-colors">Incubation & Investissement</h3>
                        <p class="text-yellow-200 leading-relaxed">Accompagnement personnalisé de startups et investissement stratégique.</p>
                    </div>
                </div>
            </div>

            <!-- CTA Button -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <a href="/services" class="inline-flex items-center gap-4 bg-gradient-to-r from-brand-orange via-orange-600 to-brand-orange text-white px-12 py-6 rounded-2xl font-black text-lg hover:scale-105 transition-all shadow-2xl hover:shadow-brand-orange/50 group border-2 border-brand-orange/50">
                    <span>Explorer tous nos services en détail</span>
                    <svg class="w-6 h-6 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Notre Approche - Timeline Horizontale Moderne -->
    <section id="approche" class="bg-white py-32 text-brand-black">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-20" data-aos="fade-up">
                <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Notre Approche</span>
                <h2 class="text-4xl lg:text-5xl font-black mt-4 mb-6">
                    Une méthodologie éprouvée en 4 étapes
                </h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Notre processus structuré garantit le succès et la pérennité de chaque projet que nous accompagnons.
                </p>
            </div>

            <div class="timeline-container relative">
                <!-- Ligne de progression -->
                <div class="timeline-line hidden lg:block"></div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6" data-aos="fade-up" data-aos-delay="200">
                    <!-- Étape 1 - CONCEVOIR -->
                    <div class="timeline-card bg-gradient-to-br from-white to-gray-50 p-8 rounded-3xl border-2 border-gray-200 shadow-lg">
                        <div class="step-badge">1</div>

                        <div class="text-center mb-6">
                            <div class="step-number inline-flex w-24 h-24 bg-gradient-to-br from-brand-orange to-orange-600 rounded-2xl items-center justify-center mb-4 shadow-xl transform rotate-3">
                                <svg class="step-icon w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-black mb-3 text-brand-black">CONCEVOIR</h3>
                            <p class="text-gray-600 leading-relaxed mb-6">
                                Analyse de votre vision, étude de faisabilité et conception du modèle d'affaires optimal.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Audit stratégique</span>
                            </div>
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Étude de marché</span>
                            </div>
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Business plan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Étape 2 - STRUCTURER -->
                    <div class="timeline-card bg-gradient-to-br from-white to-gray-50 p-8 rounded-3xl border-2 border-gray-200 shadow-lg">
                        <div class="step-badge">2</div>

                        <div class="text-center mb-6">
                            <div class="step-number inline-flex w-24 h-24 bg-gradient-to-br from-brand-orange to-orange-600 rounded-2xl items-center justify-center mb-4 shadow-xl transform -rotate-3">
                                <svg class="step-icon w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-black mb-3 text-brand-black">STRUCTURER</h3>
                            <p class="text-gray-600 leading-relaxed mb-6">
                                Mise en place de la structure juridique, financière et opérationnelle du projet.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Montage juridique</span>
                            </div>
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Ingénierie financière</span>
                            </div>
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Organisation</span>
                            </div>
                        </div>
                    </div>

                    <!-- Étape 3 - DÉPLOYER -->
                    <div class="timeline-card bg-gradient-to-br from-white to-gray-50 p-8 rounded-3xl border-2 border-gray-200 shadow-lg">
                        <div class="step-badge">3</div>

                        <div class="text-center mb-6">
                            <div class="step-number inline-flex w-24 h-24 bg-gradient-to-br from-brand-orange to-orange-600 rounded-2xl items-center justify-center mb-4 shadow-xl transform rotate-3">
                                <svg class="step-icon w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-black mb-3 text-brand-black">DÉPLOYER</h3>
                            <p class="text-gray-600 leading-relaxed mb-6">
                                Lancement opérationnel, mise en marché et activation de tous les leviers de croissance.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Lancement</span>
                            </div>
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Marketing & Ventes</span>
                            </div>
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Scaling</span>
                            </div>
                        </div>
                    </div>

                    <!-- Étape 4 - INVESTIR -->
                    <div class="timeline-card bg-gradient-to-br from-white to-gray-50 p-8 rounded-3xl border-2 border-gray-200 shadow-lg">
                        <div class="step-badge">4</div>

                        <div class="text-center mb-6">
                            <div class="step-number inline-flex w-24 h-24 bg-gradient-to-br from-brand-orange to-orange-600 rounded-2xl items-center justify-center mb-4 shadow-xl transform -rotate-3">
                                <svg class="step-icon w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-black mb-3 text-brand-black">INVESTIR</h3>
                            <p class="text-gray-600 leading-relaxed mb-6">
                                Investissement stratégique et accompagnement long terme pour maximiser la valeur créée.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Capital investissement</span>
                            </div>
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Suivi performance</span>
                            </div>
                            <div class="flex items-center gap-3 bg-white p-3 rounded-lg">
                                <div class="w-6 h-6 bg-brand-orange/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-brand-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-bold text-gray-700">Optimisation continue</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Projets et Filiales - Design Moderne -->
    <section id="projets" class="py-32 bg-gradient-to-br from-brand-black via-zinc-900 to-brand-black text-white">
        <div class="max-w-7xl mx-auto px-6">
            <!-- En-tête de section -->
            <div class="text-center mb-20" data-aos="fade-up">
                <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Notre Écosystème</span>
                <h2 class="text-4xl lg:text-6xl font-black mt-4 mb-6">
                    Projets <span class="text-brand-orange">Structurés & Déployés</span>
                </h2>
                <p class="text-gray-300 text-xl max-w-3xl mx-auto font-light">
                    Découvrez nos réalisations concrètes, témoignages de notre expertise et de notre engagement envers l'excellence
                </p>
            </div>

            <!-- Grille de projets -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Projet 1 - ZURIGHEST -->
                <a href="https://www.zurighest.com" target="_blank" class="project-card rounded-3xl h-[500px] group" data-aos="fade-up" data-aos-delay="100">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=800" class="absolute inset-0 w-full h-full object-cover" alt="Zurighest">

                    <div class="absolute inset-0 p-8 flex flex-col justify-between">
                        <!-- Header -->
                        <div class="project-header">
                            <div class="sector-badge inline-block px-4 py-2 bg-brand-orange/90 backdrop-blur-sm rounded-full">
                                <span class="text-xs font-black uppercase tracking-wider">Immobilier</span>
                            </div>
                        </div>

                        <!-- Content caché qui apparaît au hover -->
                        <div class="project-content space-y-4">
                            <h3 class="text-4xl font-black">ZURIGHEST</h3>
                            <p class="text-gray-200 leading-relaxed">
                                Promotion immobilière de standing avec une approche innovante du marché béninois
                            </p>

                            <!-- Stats -->
                            <div class="grid grid-cols-3 gap-3 mt-6">
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">2023</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Lancement</div>
                                </div>
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">50+</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Logements</div>
                                </div>
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">★★★</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Premium</div>
                                </div>
                            </div>

                            <!-- CTA -->
                            <div class="flex items-center gap-3 text-brand-orange font-bold mt-4">
                                <span>Découvrir le projet</span>
                                <svg class="w-5 h-5 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Projet 2 - IFABIT -->
                <a href="https://www.ifabit.com" target="_blank" class="project-card rounded-3xl h-[500px] group" data-aos="fade-up" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1639762681485-074b7f938ba0?q=80&w=800" class="absolute inset-0 w-full h-full object-cover" alt="Ifabit">

                    <div class="absolute inset-0 p-8 flex flex-col justify-between">
                        <!-- Header -->
                        <div class="project-header">
                            <div class="sector-badge inline-block px-4 py-2 bg-brand-orange/90 backdrop-blur-sm rounded-full">
                                <span class="text-xs font-black uppercase tracking-wider">Fintech</span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="project-content space-y-4">
                            <h3 class="text-4xl font-black">IFABIT</h3>
                            <p class="text-gray-200 leading-relaxed">
                                Plateforme fintech révolutionnaire pour l'inclusion financière en Afrique de l'Ouest
                            </p>

                            <!-- Stats -->
                            <div class="grid grid-cols-3 gap-3 mt-6">
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">2021</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Lancement</div>
                                </div>
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">10K+</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Utilisateurs</div>
                                </div>
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">3</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Pays</div>
                                </div>
                            </div>

                            <!-- CTA -->
                            <div class="flex items-center gap-3 text-brand-orange font-bold mt-4">
                                <span>Découvrir le projet</span>
                                <svg class="w-5 h-5 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Projet 3 - DIGITAL SOLUTIONS -->
                <div class="project-card rounded-3xl h-[500px] group bg-gradient-to-br from-zinc-900 to-brand-black border-2 border-zinc-800" data-aos="fade-up" data-aos-delay="300">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800" class="absolute inset-0 w-full h-full object-cover opacity-30" alt="Digital Solutions">

                    <div class="absolute inset-0 p-8 flex flex-col justify-between">
                        <!-- Header -->
                        <div class="project-header">
                            <div class="sector-badge inline-block px-4 py-2 bg-brand-orange/90 backdrop-blur-sm rounded-full">
                                <span class="text-xs font-black uppercase tracking-wider">Digital & Tech</span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="project-content space-y-4">
                            <h3 class="text-4xl font-black">SOLUTIONS<br/>DIGITALES</h3>
                            <p class="text-gray-200 leading-relaxed">
                                Développement de plateformes numériques innovantes pour entreprises africaines
                            </p>

                            <!-- Stats -->
                            <div class="grid grid-cols-3 gap-3 mt-6">
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">2022</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Lancement</div>
                                </div>
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">15+</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Projets</div>
                                </div>
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">5</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Pays</div>
                                </div>
                            </div>

                            <!-- CTA -->
                            <div class="flex items-center gap-3 text-brand-orange font-bold mt-4">
                                <span>Bientôt disponible</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Projet 4 - INFRASTRUCTURE -->
                <div class="project-card rounded-3xl h-[500px] group bg-gradient-to-br from-zinc-900 to-brand-black border-2 border-zinc-800" data-aos="fade-up" data-aos-delay="100">
                    <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=800" class="absolute inset-0 w-full h-full object-cover opacity-30" alt="Infrastructure">

                    <div class="absolute inset-0 p-8 flex flex-col justify-between">
                        <!-- Header -->
                        <div class="project-header">
                            <div class="sector-badge inline-block px-4 py-2 bg-brand-orange/90 backdrop-blur-sm rounded-full">
                                <span class="text-xs font-black uppercase tracking-wider">Infrastructure</span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="project-content space-y-4">
                            <h3 class="text-4xl font-black">PROJETS<br/>INFRASTRUCTURE</h3>
                            <p class="text-gray-200 leading-relaxed">
                                Développement d'infrastructures modernes et durables pour l'Afrique
                            </p>

                            <!-- Stats -->
                            <div class="grid grid-cols-3 gap-3 mt-6">
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">2023</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Lancement</div>
                                </div>
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">3+</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Projets</div>
                                </div>
                                <div class="project-stat p-3 rounded-lg text-center">
                                    <div class="text-2xl font-black text-brand-orange">2</div>
                                    <div class="text-xs uppercase tracking-wider opacity-80">Pays</div>
                                </div>
                            </div>

                            <!-- CTA -->
                            <div class="flex items-center gap-3 text-brand-orange font-bold mt-4">
                                <span>En développement</span>
                                <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carte CTA - Votre Projet -->
                <div class="lg:col-span-2 project-card rounded-3xl h-[500px] group bg-gradient-to-br from-brand-orange via-orange-600 to-orange-700 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4zIj48cGF0aCBkPSJNMzYgMzRjMC0yIDItNCAyLTRzMiAyIDIgNHYyaC00di0yem0wLTMwVjBjMCAyIDIgNCAyIDRzLTIgMi0yIDR2LTRoLTJ6TTAgMnYyaDJjMi0yIDQtMiA0LTJzLTItMi00LTJIMHptMzQgMGMyIDAgNCAwIDQgMnMyLTItMi0yYy0yIDAtNCAwLTQgMHoiLz48L2c+PC9nPjwvc3ZnPg==')]"></div>
                    </div>

                    <div class="absolute inset-0 p-12 flex flex-col justify-center text-center">
                        <svg class="w-24 h-24 mx-auto mb-8 text-white opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>

                        <h3 class="text-5xl font-black mb-6">VOTRE PROJET ?</h3>
                        <p class="text-xl mb-8 opacity-90 max-w-lg mx-auto">
                            Prêt à rejoindre notre écosystème de projets d'excellence ? Discutons de votre vision.
                        </p>

                        <a href="/contact" class="inline-flex items-center justify-center gap-3 bg-white text-brand-orange px-10 py-5 rounded-full font-black text-lg hover:bg-brand-black hover:text-white transition-all transform hover:scale-105 mx-auto">
                            <span>Proposer mon projet</span>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Pourquoi nous choisir -->
    <section id="pourquoi-nous-choisir" class="py-32 bg-white text-brand-black">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-20" data-aos="fade-up">
                <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Pourquoi nous choisir</span>
                <h2 class="text-4xl lg:text-5xl font-black mt-4 mb-6">
                    Ce qui fait notre différence
                </h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Plus qu'un simple cabinet de conseil, nous sommes vos partenaires de croissance avec une approche unique sur le marché africain.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Avantage 1 -->
                <div class="bg-zinc-50 p-8 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-brand-orange rounded-2xl flex items-center justify-center mb-6 transform rotate-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Expérience Terrain</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Plus de 10 ans d'expérience opérationnelle sur le continent africain avec une compréhension profonde des réalités locales et des opportunités de marché.
                    </p>
                </div>

                <!-- Avantage 2 -->
                <div class="bg-zinc-50 p-8 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-brand-orange rounded-2xl flex items-center justify-center mb-6 transform -rotate-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Investisseurs Actifs</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Nous investissons notre propre capital dans les projets que nous structurons, alignant ainsi parfaitement nos intérêts avec ceux de nos partenaires.
                    </p>
                </div>

                <!-- Avantage 3 -->
                <div class="bg-zinc-50 p-8 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-brand-orange rounded-2xl flex items-center justify-center mb-6 transform rotate-2">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Track Record Prouvé</h3>
                    <p class="text-gray-600 leading-relaxed">
                        100% de nos projets structurés sont opérationnels et rentables, témoignant de l'efficacité de notre méthodologie et de notre accompagnement.
                    </p>
                </div>

                <!-- Avantage 4 -->
                <div class="bg-zinc-50 p-8 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 bg-brand-orange rounded-2xl flex items-center justify-center mb-6 transform -rotate-2">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Expertise Multisectorielle</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Notre équipe maîtrise plusieurs secteurs clés : immobilier, fintech, digital, infrastructure, nous permettant d'offrir des solutions complètes et intégrées.
                    </p>
                </div>

                <!-- Avantage 5 -->
                <div class="bg-zinc-50 p-8 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-16 h-16 bg-brand-orange rounded-2xl flex items-center justify-center mb-6 transform rotate-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Réseau Panafricain</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Accédez à notre vaste réseau de partenaires, investisseurs et experts à travers toute l'Afrique pour accélérer la croissance de vos projets.
                    </p>
                </div>

                <!-- Avantage 6 -->
                <div class="bg-zinc-50 p-8 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="600">
                    <div class="w-16 h-16 bg-brand-orange rounded-2xl flex items-center justify-center mb-6 transform -rotate-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Accompagnement Long Terme</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Nous restons à vos côtés bien après le lancement, avec un suivi continu et un support dédié pour garantir la pérennité et la croissance de vos projets.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section - Nouveau Design -->
    <section class="py-32 bg-brand-black text-white relative overflow-hidden">
        <!-- Éléments décoratifs de fond -->
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute top-20 left-10 w-96 h-96 bg-brand-orange/20 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-brand-orange/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-brand-orange/5 rounded-full blur-3xl"></div>
        </div>

        <!-- Motif de grille -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#FF8C00_1px,transparent_1px),linear-gradient(to_bottom,#FF8C00_1px,transparent_1px)] bg-[size:4rem_4rem]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Partie Gauche - Contenu Principal -->
                <div data-aos="fade-right">
                    <div class="inline-flex items-center gap-3 mb-6">
                        <div class="h-px w-12 bg-gradient-to-r from-transparent to-brand-orange"></div>
                        <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Prêt à démarrer ?</span>
                    </div>

                    <h2 class="text-5xl lg:text-6xl font-black mb-8 leading-tight">
                        Transformons ensemble<br/>
                        <span class="bg-gradient-to-r from-brand-orange via-orange-500 to-brand-orange bg-clip-text text-transparent">votre vision en succès</span>
                    </h2>

                    <p class="text-xl text-gray-400 mb-10 leading-relaxed">
                        De l'idée initiale au projet structuré et opérationnel, notre équipe d'experts vous accompagne à chaque étape du parcours entrepreneurial.
                    </p>

                    <!-- Boutons d'action -->
                    <div class="flex flex-col sm:flex-row gap-4 mb-12">
                        <a href="#contact" class="group relative px-10 py-5 bg-brand-orange rounded-2xl font-black text-lg hover:scale-105 transition-all shadow-2xl hover:shadow-brand-orange/50 overflow-hidden">
                            <span class="relative z-10">Démarrer votre projet</span>
                            <div class="absolute inset-0 bg-gradient-to-r from-orange-500 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </a>
                        <a href="{{ route('contact') }}" target="_blank" class="group px-10 py-5 bg-white/5 backdrop-blur-sm border-2 border-white/20 rounded-2xl font-bold text-lg hover:bg-white/10 hover:border-brand-orange transition-all flex items-center justify-center gap-3">
                            <span>Nous contacter</span>
                        </a>
                    </div>

                    <!-- Avantages clés -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="text-2xl font-black text-brand-orange mb-1">48h</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider">Réponse rapide</div>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <div class="text-2xl font-black text-brand-orange mb-1">100%</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider">Confidentiel</div>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                </svg>
                            </div>
                            <div class="text-2xl font-black text-brand-orange mb-1">Gratuit</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider">1er échange</div>
                        </div>
                    </div>
                </div>

                <!-- Partie Droite - Carte Interactive -->
                <div class="relative" data-aos="fade-left">
                    <div class="relative bg-gradient-to-br from-zinc-900 to-zinc-800 rounded-3xl p-10 border border-zinc-700 shadow-2xl">
                        <!-- Badge -->
                        <div class="absolute -top-4 left-10 bg-brand-orange px-6 py-2 rounded-full font-bold text-sm shadow-xl">
                            ⚡ Réponse en 48h
                        </div>

                        <!-- Contenu -->
                        <div class="space-y-6 mt-4">
                            <div>
                                <h3 class="text-2xl font-black mb-4">Ce que nous offrons</h3>
                                <div class="space-y-4">
                                    <div class="flex items-start gap-4 group cursor-pointer">
                                        <div class="w-10 h-10 bg-brand-orange/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-brand-orange/20 transition-colors">
                                            <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-white mb-1">Analyse approfondie</h4>
                                            <p class="text-sm text-gray-400">Étude de faisabilité et structuration de votre projet</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-4 group cursor-pointer">
                                        <div class="w-10 h-10 bg-brand-orange/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-brand-orange/20 transition-colors">
                                            <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-white mb-1">Accompagnement personnalisé</h4>
                                            <p class="text-sm text-gray-400">Conseils d'experts adaptés à vos besoins spécifiques</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-4 group cursor-pointer">
                                        <div class="w-10 h-10 bg-brand-orange/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-brand-orange/20 transition-colors">
                                            <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-white mb-1">Réseau de partenaires</h4>
                                            <p class="text-sm text-gray-400">Accès à notre écosystème d'investisseurs et experts</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-4 group cursor-pointer">
                                        <div class="w-10 h-10 bg-brand-orange/10 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-brand-orange/20 transition-colors">
                                            <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-white mb-1">Suivi post-lancement</h4>
                                            <p class="text-sm text-gray-400">Support continu pour assurer votre réussite</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Stats rapides -->
                            <div class="grid grid-cols-2 gap-4 pt-6 border-t border-zinc-700">
                                <div>
                                    <div class="text-3xl font-black text-brand-orange mb-1">50+</div>
                                    <div class="text-xs text-gray-500">Projets accompagnés</div>
                                </div>
                                <div>
                                    <div class="text-3xl font-black text-brand-orange mb-1">98%</div>
                                    <div class="text-xs text-gray-500">Taux de satisfaction</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Élément flottant décoratif -->
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-brand-orange/20 rounded-full blur-2xl"></div>
                    <div class="absolute -top-6 -left-6 w-24 h-24 bg-brand-orange/10 rounded-full blur-xl"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-32 bg-white text-brand-black">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Contact</span>
                <h2 class="text-5xl font-black mt-4 mb-6">Proposez votre projet</h2>
                <p class="text-gray-600 text-lg">Partagez votre vision avec nous et découvrons ensemble comment la structurer pour maximiser son impact.</p>
            </div>

            <div class="bg-zinc-50 p-8 md:p-12 rounded-3xl border border-gray-200" data-aos="fade-up" data-aos-delay="100">
                <form class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="name">Nom complet</label>
                            <input type="text" id="name" class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="email">Email</label>
                            <input type="email" id="email" class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="phone">Téléphone</label>
                        <input type="tel" id="phone" class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="project">Type de projet</label>
                        <select id="project" class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                            <option>Digital & Tech</option>
                            <option>Immobilier</option>
                            <option>Finance & Fintech</option>
                            <option>Infrastructure</option>
                            <option>Autre</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="message">Décrivez votre projet</label>
                        <textarea id="message" rows="6" class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all resize-none" required></textarea>
                    </div>

                    <button type="submit" class="w-full bg-brand-orange text-white py-5 rounded-full font-bold uppercase tracking-wider hover:bg-brand-black transition-all transform hover:scale-[1.02] shadow-lg">
                        Envoyer votre proposition
                    </button>
                </form>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mt-16 text-center" data-aos="fade-up" data-aos-delay="200">
                <div>
                    <div class="w-16 h-16 bg-brand-orange/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2">Email</h4>
                    <p class="text-gray-600 text-sm">contact@maatglobal.bj</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-brand-orange/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2">Adresse</h4>
                    <p class="text-gray-600 text-sm">Cotonou, Bénin</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-brand-orange/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <h4 class="font-bold mb-2">Téléphone</h4>
                    <p class="text-gray-600 text-sm">+229 XX XX XX XX</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Premium -->
    <footer class="relative bg-white text-brand-black overflow-hidden">
        <!-- Vague decorative en haut -->
        <div class="absolute top-0 left-0 w-full overflow-hidden leading-none rotate-180">
            <svg class="relative block w-full h-24" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V46.35C25,65.52,73.12,73,121.39,71,175.49,68.86,241.54,71.21,321.39,56.44Z" class="fill-gray-50"></path>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-6 pt-32 pb-12 relative z-10">
            <!-- Section Principale -->
            <div class="grid lg:grid-cols-5 gap-12 mb-16">

                <!-- Grande colonne - À propos (2 cols) -->
                <div class="lg:col-span-2" data-aos="fade-up">
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-6">
                            <img src="/images/logo.png" alt="Maat Global Solutions" class="h-20 w-auto">
                        </div>
                        <h3 class="text-3xl font-black mb-4">
                            <span class="text-brand-orange">MAAT</span> GLOBAL<br/>
                            <span class="text-2xl text-gray-600">SOLUTIONS</span>
                        </h3>
                        <p class="text-gray-600 leading-relaxed mb-6 text-lg">
                            Transformons vos ambitions en projets structures et perennes pour l'Afrique de demain.
                        </p>
                    </div>

                    <!-- Newsletter -->
                    <div class="bg-gradient-to-br from-brand-orange to-orange-600 p-8 rounded-3xl text-white shadow-xl">
                        <h4 class="font-black text-xl mb-3">Restez informe</h4>
                        <p class="text-sm opacity-90 mb-4">Recevez nos actualites et opportunites</p>
                        <div class="flex gap-2">
                            <input type="email" placeholder="Votre email" class="flex-1 px-4 py-3 rounded-xl bg-white/20 backdrop-blur-sm border border-white/30 placeholder-white/70 text-white focus:outline-none focus:ring-2 focus:ring-white/50">
                            <button class="px-6 py-3 bg-white text-brand-orange rounded-xl font-bold hover:bg-gray-100 transition-all hover:scale-105">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Colonne Navigation -->
                <div data-aos="fade-up" data-aos-delay="100">
                    <h4 class="font-black text-lg mb-6 text-brand-black">Navigation</h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="/" class="text-gray-600 hover:text-brand-orange transition-all group flex items-center gap-2">
                                <span class="w-0 h-0.5 bg-brand-orange group-hover:w-4 transition-all"></span>
                                Accueil
                            </a>
                        </li>
                        <li>
                            <a href="/apropos" class="text-gray-600 hover:text-brand-orange transition-all group flex items-center gap-2">
                                <span class="w-0 h-0.5 bg-brand-orange group-hover:w-4 transition-all"></span>
                                À propos
                            </a>
                        </li>
                        <li>
                            <a href="/services" class="text-gray-600 hover:text-brand-orange transition-all group flex items-center gap-2">
                                <span class="w-0 h-0.5 bg-brand-orange group-hover:w-4 transition-all"></span>
                                Nos services
                            </a>
                        </li>
                        <li>
                            <a href="/contact" class="text-gray-600 hover:text-brand-orange transition-all group flex items-center gap-2">
                                <span class="w-0 h-0.5 bg-brand-orange group-hover:w-4 transition-all"></span>
                                Contact
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Colonne Services -->
                <div data-aos="fade-up" data-aos-delay="200">
                    <h4 class="font-black text-lg mb-6 text-brand-black">Services</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="/services" class="text-gray-600 hover:text-brand-orange transition-colors">Ingénierie & Structuration</a></li>
                        <li><a href="/services" class="text-gray-600 hover:text-brand-orange transition-colors">Digital & Plateformes</a></li>
                        <li><a href="/services" class="text-gray-600 hover:text-brand-orange transition-colors">Finance Alternative</a></li>
                        <li><a href="/services" class="text-gray-600 hover:text-brand-orange transition-colors">Logistique Internationale</a></li>
                        <li><a href="/services" class="text-gray-600 hover:text-brand-orange transition-colors">Immobilier</a></li>
                        <li><a href="/services" class="text-gray-600 hover:text-brand-orange transition-colors">Incubation</a></li>
                    </ul>
                </div>

                <!-- Colonne Contact -->
                <div data-aos="fade-up" data-aos-delay="300">
                    <h4 class="font-black text-lg mb-6 text-brand-black">Contactez-nous</h4>
                    <ul class="space-y-4">
                        <li>
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-brand-orange/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-sm mb-1">Adresse</p>
                                    <p class="text-gray-600 text-sm">Cotonou, Bénin</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-brand-orange/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-sm mb-1">Email</p>
                                    <a href="mailto:contact@maatglobal.bj" class="text-gray-600 text-sm hover:text-brand-orange transition-colors">contact@maatglobal.bj</a>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-brand-orange/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-sm mb-1">Téléphone</p>
                                    <a href="https://wa.me/32467896777" class="text-gray-600 text-sm hover:text-brand-orange transition-colors">+32 467 89 67 77</a>
                                </div>
                            </div>
                        </li>
                    </ul>

                    <!-- Réseaux sociaux -->
                    <div class="mt-8">
                        <p class="font-bold text-sm mb-4">Suivez-nous</p>
                        <div class="flex gap-3">
                            <a href="#" class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center hover:bg-brand-orange hover:text-white transition-all hover:scale-110 group">
                                <svg class="w-5 h-5 text-gray-600 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center hover:bg-brand-orange hover:text-white transition-all hover:scale-110 group">
                                <svg class="w-5 h-5 text-gray-600 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                            <a href="https://wa.me/32467896777" target="_blank" class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center hover:bg-green-600 hover:text-white transition-all hover:scale-110 group">
                                <svg class="w-5 h-5 text-green-600 group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Barre de bas avec bordure orange -->
            <div class="border-t-4 border-brand-orange pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="text-center md:text-left">
                        <p class="text-gray-600 text-sm font-medium">
                            © 2026 <span class="text-brand-orange font-black">Maat Global Solutions</span> - Tous droits réservés
                        </p>
                        <p class="text-gray-500 text-xs mt-1">
                            Design & Développement par <span class="text-brand-black font-bold">Aimé LINGUE</span>
                        </p>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="#" class="text-xs text-gray-600 hover:text-brand-orange transition-colors">Politique de confidentialité</a>
                        <span class="text-gray-400">•</span>
                        <a href="#" class="text-xs text-gray-600 hover:text-brand-orange transition-colors">Mentions légales</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 1000 });

        // Changement de style du Nav au Scroll
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 100) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });

        // ===== TYPING ANIMATION =====
        const words = ['Concevoir', 'Structurer', 'Déployer', 'Investir'];
        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typingSpeed = 150;
        const typingContainer = document.getElementById('typing-container');

        function typeWord() {
            const currentWord = words[wordIndex];

            if (isDeleting) {
                // Remove characters
                typingContainer.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
                typingSpeed = 100;
            } else {
                // Add characters
                typingContainer.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
                typingSpeed = 150;
            }

            // Check if word is complete
            if (!isDeleting && charIndex === currentWord.length) {
                // Pause at end of word
                typingSpeed = 2000;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                // Move to next word
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                typingSpeed = 500;
            }

            setTimeout(typeWord, typingSpeed);
        }

        // Start typing animation after page load
        window.addEventListener('load', () => {
            setTimeout(typeWord, 1000);
        });
    </script>
</body>
</html>