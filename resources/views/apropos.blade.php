<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos | Maat Global Solutions</title>
    <meta name="description" content="Découvrez Maat Global Solutions, votre partenaire de confiance pour la structuration et le déploiement de projets d'excellence en Afrique.">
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

        /* Wave Separator for Footer */
        .wave-separator { position: absolute; top: -1px; left: 0; width: 100%; overflow: hidden; line-height: 0; }
        .wave-separator svg { position: relative; display: block; width: calc(100% + 1.3px); height: 80px; }
        .wave-fill { fill: #0A0A0A; }
    </style>
</head>
<body>

    <!-- Navigation Transparente -->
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

    <!-- Hero Section -->
    <section class="relative pt-40 pb-20 lg:pt-48 lg:pb-32 bg-gradient-to-br from-brand-black via-zinc-900 to-brand-black">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-20" data-aos="fade-up">
                <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">À Propos</span>
                <h1 class="text-5xl lg:text-7xl font-black mt-6 mb-8 leading-tight">
                    Bâtir l'Afrique de <span class="text-brand-orange">demain</span>
                </h1>
                <p class="text-xl lg:text-2xl text-gray-300 max-w-4xl mx-auto font-light leading-relaxed">
                    Chez Maat Global Solutions, nous croyons en la puissance des projets bien structurés pour transformer l'Afrique et créer un impact durable.
                </p>
            </div>
        </div>
    </section>

    <!-- Notre Histoire -->
    <section class="py-32 bg-white text-brand-black">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Notre Histoire</span>
                    <h2 class="text-4xl lg:text-5xl font-black mt-4 mb-6 leading-tight">
                        Une vision, une mission, un impact
                    </h2>
                    <div class="space-y-6 text-lg text-gray-600 leading-relaxed">
                        <p>
                            Fondée au Bénin, Maat Global Solutions est née d'une conviction profonde : chaque grande idée mérite une structure solide pour prospérer et générer un impact durable.
                        </p>
                        <p>
                            Nos fondateurs, forts de leurs expériences en structuration de projets et en investissement, ont identifié un besoin crucial sur le continent africain : accompagner les entrepreneurs et porteurs de projets dans la transformation de leurs visions en entreprises structurées, viables et rentables.
                        </p>
                        <p>
                            Aujourd'hui, nous sommes fiers d'avoir accompagné plus de 20 projets majeurs dans divers secteurs : immobilier, fintech, digital, infrastructure et bien d'autres. Notre approche unique combine expertise technique, vision stratégique et connaissance approfondie des réalités africaines.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6" data-aos="fade-left">
                    <div class="space-y-6">
                        <div class="bg-gradient-to-br from-brand-orange to-orange-600 p-8 rounded-3xl text-white">
                            <div class="text-5xl font-black mb-2">2014</div>
                            <div class="text-sm uppercase tracking-wider opacity-90">Année de création</div>
                        </div>
                        <div class="bg-zinc-900 p-8 rounded-3xl text-white">
                            <div class="text-5xl font-black mb-2 text-brand-orange">20+</div>
                            <div class="text-sm uppercase tracking-wider opacity-90">Projets réalisés</div>
                        </div>
                    </div>
                    <div class="space-y-6 pt-12">
                        <div class="bg-zinc-900 p-8 rounded-3xl text-white">
                            <div class="text-5xl font-black mb-2 text-brand-orange">5+</div>
                            <div class="text-sm uppercase tracking-wider opacity-90">Filiales actives</div>
                        </div>
                        <div class="bg-gradient-to-br from-brand-orange to-orange-600 p-8 rounded-3xl text-white">
                            <div class="text-5xl font-black mb-2">100%</div>
                            <div class="text-sm uppercase tracking-wider opacity-90">Satisfaction</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notre Identité -->
    <section class="py-32 bg-gradient-to-br from-brand-black via-zinc-900 to-brand-black text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Notre Identité</span>
                    <h2 class="text-4xl lg:text-5xl font-black mt-4 mb-6 leading-tight">
                        Un écosystème <span class="text-brand-orange">structuré</span> et durable
                    </h2>
                </div>

                <!-- Vision principale -->
                <div class="bg-zinc-900/50 p-12 rounded-3xl border border-zinc-800 mb-12" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-start gap-4 mb-8">
                        <div>
                            <p class="text-xl text-gray-100 leading-relaxed mb-6">
                                Maat Global Solutions, entreprise de droit béninois, est née d'une vision claire : <span class="text-brand-orange font-bold">créer un écosystème structuré capable de transformer des idées ambitieuses en projets solides, crédibles et pérennes.</span>
                            </p>
                            <p class="text-lg text-gray-300 leading-relaxed">
                                Le groupe agit comme une maison mère stratégique, intervenant en amont et tout au long du cycle de vie des projets :
                            </p>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-5 gap-4 ml-16">
                        <div class="bg-brand-orange/10 p-4 rounded-xl text-center border border-brand-orange/30">
                            <div class="text-brand-orange font-black text-lg mb-1">Réflexion</div>
                            <div class="text-xs text-gray-400 uppercase">Phase 1</div>
                        </div>
                        <div class="bg-brand-orange/10 p-4 rounded-xl text-center border border-brand-orange/30">
                            <div class="text-brand-orange font-black text-lg mb-1">Structuration</div>
                            <div class="text-xs text-gray-400 uppercase">Phase 2</div>
                        </div>
                        <div class="bg-brand-orange/10 p-4 rounded-xl text-center border border-brand-orange/30">
                            <div class="text-brand-orange font-black text-lg mb-1">Lancement</div>
                            <div class="text-xs text-gray-400 uppercase">Phase 3</div>
                        </div>
                        <div class="bg-brand-orange/10 p-4 rounded-xl text-center border border-brand-orange/30">
                            <div class="text-brand-orange font-black text-lg mb-1">Accompagnement</div>
                            <div class="text-xs text-gray-400 uppercase">Phase 4</div>
                        </div>
                        <div class="bg-brand-orange/10 p-4 rounded-xl text-center border border-brand-orange/30">
                            <div class="text-brand-orange font-black text-lg mb-1">Investissement</div>
                            <div class="text-xs text-gray-400 uppercase">Selon cas</div>
                        </div>
                    </div>
                </div>

                <!-- Notre Philosophie -->
                <div class="mb-16" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-3xl font-black mb-8 text-center">Notre Philosophie</h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="bg-zinc-900/50 p-8 rounded-2xl border border-zinc-800 hover:border-brand-orange/50 transition-all">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-brand-orange/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-black">Éthique et transparence</h4>
                            </div>
                            <p class="text-gray-400">Nous plaçons l'intégrité au cœur de chaque décision et relation d'affaires.</p>
                        </div>

                        <div class="bg-zinc-900/50 p-8 rounded-2xl border border-zinc-800 hover:border-brand-orange/50 transition-all">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-brand-orange/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-black">Structuration avant croissance</h4>
                            </div>
                            <p class="text-gray-400">Des fondations solides sont essentielles avant toute expansion.</p>
                        </div>

                        <div class="bg-zinc-900/50 p-8 rounded-2xl border border-zinc-800 hover:border-brand-orange/50 transition-all">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-brand-orange/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-black">Impact économique réel</h4>
                            </div>
                            <p class="text-gray-400">Chaque projet doit générer de la valeur mesurable et durable.</p>
                        </div>

                        <div class="bg-zinc-900/50 p-8 rounded-2xl border border-zinc-800 hover:border-brand-orange/50 transition-all">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-brand-orange/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                                    </svg>
                                </div>
                                <h4 class="text-xl font-black">Séparation claire groupe/projets</h4>
                            </div>
                            <p class="text-gray-400">Indépendance juridique et opérationnelle pour chaque entité.</p>
                        </div>
                    </div>
                </div>

                <!-- Zone d'intervention -->
                <div class="bg-gradient-to-br from-brand-orange to-orange-600 p-10 rounded-3xl text-white text-center" data-aos="zoom-in" data-aos-delay="300">
                    <div class="flex items-center justify-center gap-3 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h4 class="text-2xl font-black">Zone d'Intervention</h4>
                    </div>
                    <p class="text-xl leading-relaxed mb-2">
                        Maat Global Solutions intervient principalement en <span class="font-black">Afrique francophone</span> et en <span class="font-black">Europe</span>
                    </p>
                    <p class="text-lg opacity-90">
                        avec une approche adaptée aux réalités locales et conforme aux standards internationaux.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Message du Fondateur -->
    <section class="py-32 bg-white text-brand-black">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Leadership</span>
                <h2 class="text-4xl lg:text-5xl font-black mt-4 mb-6">
                    Message du Fondateur
                </h2>
            </div>

            <div class="grid lg:grid-cols-5 gap-12 items-start">
                <!-- Photo et infos du fondateur -->
                <div class="lg:col-span-2" data-aos="fade-right">
                    <div class="sticky top-32">
                        <!-- Photo du fondateur -->
                        <div class="aspect-[4/5] bg-gradient-to-br from-zinc-900 to-zinc-800 rounded-3xl mb-6 overflow-hidden shadow-2xl">
                            <img src="/images/fondateur.jpeg" alt="Fondateur Maat Global Solutions" class="w-full h-full object-cover">
                        </div>

                        <div class="text-center">
                            <h3 class="text-2xl font-black mb-2">Abdel Kader DANGO-NADEY</h3>
                            <p class="text-brand-orange font-bold mb-4">Fondateur & CEO</p>
                            <p class="text-gray-600 text-sm italic mb-6">« La structuration est la clé de la pérennité. »</p>

                            <div class="flex gap-3 justify-center">
                                <a href="#" class="w-10 h-10 bg-zinc-100 rounded-full flex items-center justify-center hover:bg-brand-orange hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                </a>
                                <a href="#" class="w-10 h-10 bg-zinc-100 rounded-full flex items-center justify-center hover:bg-brand-orange hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message du fondateur -->
                <div class="lg:col-span-3" data-aos="fade-left">
                    <div class="prose prose-lg max-w-none">
                        <div class="bg-zinc-50 p-10 rounded-3xl border-l-4 border-brand-orange mb-8">
                            <p class="text-xl leading-relaxed text-gray-700 mb-0">
                                « Mon objectif à travers Maat Global Solutions est d'être au centre de projets structurants, capables de créer de la valeur durable et un impact économique réel. »
                            </p>
                        </div>

                        <div class="space-y-6 text-lg text-gray-600 leading-relaxed">
                            <p class="font-semibold text-brand-black text-xl mb-4">
                                Je souhaite :
                            </p>

                            <div class="space-y-4 pl-6 border-l-2 border-brand-orange/30">
                                <p class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-brand-orange flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span><strong>Accompagner et mener à bien des projets</strong>, qu'ils soient portés par moi-même ou par des tiers,</span>
                                </p>

                                <p class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-brand-orange flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span><strong>Structurer et sécuriser les projets</strong> afin de les rendre crédibles, viables et attractifs,</span>
                                </p>

                                <p class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-brand-orange flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span><strong>Identifier et mobiliser des solutions de financement</strong> adaptées à chaque projet,</span>
                                </p>

                                <p class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-brand-orange flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span><strong>Permettre à des investisseurs</strong>, particuliers comme institutionnels, d'accéder à des opportunités d'investissement claires, encadrées et transparentes,</span>
                                </p>

                                <p class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-brand-orange flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span><strong>Faciliter l'investissement</strong> dans des secteurs à fort potentiel tels que l'immobilier, l'agriculture, le commerce, la logistique et d'autres activités productives.</span>
                                </p>
                            </div>

                            <div class="bg-gradient-to-r from-brand-orange/10 to-transparent p-6 rounded-2xl border-l-4 border-brand-orange mt-8">
                                <p class="text-brand-black font-medium">
                                    À travers Maat Global Solutions, l'ambition est de <strong>créer un pont entre les porteurs de projets, les investisseurs et les opportunités économiques</strong>, en assurant une structuration rigoureuse, une gouvernance transparente et un accompagnement stratégique de qualité.
                                </p>
                            </div>
                        </div>

                        <!-- Signature -->
                        <div class="mt-10 pt-8 border-t-2 border-zinc-200">
                            <div class="flex items-center gap-4">
                                <div class="flex-1">
                                    <div class="text-2xl font-black text-brand-black mb-1">Abdel Kader DANGO-NADEY</div>
                                    <div class="text-brand-orange font-bold">Fondateur & CEO, Maat Global Solutions</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notre Vision & Mission -->
    <section class="py-32 bg-gradient-to-br from-brand-black via-zinc-900 to-brand-black text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16">
                <div class="bg-zinc-900/50 p-12 rounded-3xl border border-zinc-800" data-aos="fade-up">
                    <div class="w-20 h-20 bg-brand-orange/20 rounded-2xl flex items-center justify-center mb-8">
                        <svg class="w-10 h-10 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-black mb-6">Notre Vision</h3>
                    <p class="text-gray-300 text-lg leading-relaxed">
                        Devenir le partenaire de référence en Afrique pour la structuration, le déploiement et l'investissement dans des projets à fort impact économique et social. Nous aspirons à contribuer activement à la transformation du continent en catalysant l'émergence d'entreprises solides et pérennes.
                    </p>
                </div>

                <div class="bg-zinc-900/50 p-12 rounded-3xl border border-zinc-800" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-brand-orange/20 rounded-2xl flex items-center justify-center mb-8">
                        <svg class="w-10 h-10 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-black mb-6">Notre Mission</h3>
                    <p class="text-gray-300 text-lg leading-relaxed">
                        Transformer les visions entrepreneuriales en actifs structurés et rentables en offrant un accompagnement complet, de la conception à l'exploitation. Nous mettons notre expertise, notre réseau et nos ressources au service de la réussite de chaque projet que nous accompagnons.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Valeurs -->
    <section class="py-32 bg-white text-brand-black">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-20" data-aos="fade-up">
                <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Nos Valeurs</span>
                <h2 class="text-4xl lg:text-5xl font-black mt-4 mb-6">
                    Les principes qui nous guident
                </h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-8 bg-zinc-50 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-brand-orange/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Excellence</h3>
                    <p class="text-gray-600">Nous visons la perfection dans chaque détail de nos interventions et livrables.</p>
                </div>

                <div class="text-center p-8 bg-zinc-50 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-brand-orange/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Intégrité</h3>
                    <p class="text-gray-600">Transparence, honnêteté et éthique au cœur de toutes nos relations professionnelles.</p>
                </div>

                <div class="text-center p-8 bg-zinc-50 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-20 h-20 bg-brand-orange/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Innovation</h3>
                    <p class="text-gray-600">Solutions créatives et avant-gardistes adaptées aux défis du continent.</p>
                </div>

                <div class="text-center p-8 bg-zinc-50 rounded-2xl hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-20 h-20 bg-brand-orange/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Impact</h3>
                    <p class="text-gray-600">Création de valeur économique et contribution au développement social.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- CTA Section -->
    <section class="py-32 bg-gradient-to-br from-brand-orange to-orange-600 text-white">
        <div class="max-w-5xl mx-auto px-6 text-center" data-aos="zoom-in">
            <h2 class="text-4xl lg:text-6xl font-black mb-6 leading-tight">
                Prêt à transformer<br/>votre <span class="text-brand-black">vision en réalité</span> ?
            </h2>
            <p class="text-xl lg:text-2xl mb-12 opacity-90 max-w-3xl mx-auto font-light">
                Rejoignez les nombreux entrepreneurs qui nous font confiance pour structurer et déployer leurs projets d'envergure.
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="/contact" class="px-12 py-5 bg-white text-brand-orange font-black text-lg rounded-full hover:bg-brand-black hover:text-white transition-all transform hover:scale-105 shadow-2xl">
                    Contactez-nous
                </a>
                <a href="/services" class="px-12 py-5 border-2 border-white text-white font-black text-lg rounded-full hover:bg-white hover:text-brand-orange transition-all transform hover:scale-105">
                    Voir nos projets
                </a>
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

        window.addEventListener('scroll', function() {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 100) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });
    </script>
</body>
</html>
