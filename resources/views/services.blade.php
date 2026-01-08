<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Services | Maat Global Solutions</title>
    <meta name="description" content="Découvrez nos services de structuration de projets, digital, finance alternative, logistique internationale, immobilier et investissement pour l'Afrique.">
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

        /* Service Card Hover Effect */
        .service-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .service-card:hover {
            transform: translateY(-8px);
        }
        .service-icon {
            transition: all 0.3s ease;
        }
        .service-card:hover .service-icon {
            transform: scale(1.1) rotate(5deg);
        }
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
    <section class="relative pt-40 pb-20 lg:pt-48 lg:pb-32 bg-gradient-to-br from-brand-black via-zinc-900 to-brand-black overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNGRjhDMDAiIGZpbGwtb3BhY2l0eT0iMC4zIj48cGF0aCBkPSJNMzYgMzRjMC0yIDItNCAyLTRzMiAyIDIgNHYyaC00di0yem0wLTMwVjBjMCAyIDIgNCAyIDRzLTIgMi0yIDR2LTRoLTJ6TTAgMnYyaDJjMi0yIDQtMiA0LTJzLTItMi00LTJIMHptMzQgMGMyIDAgNCAwIDQgMnMyLTItMi0yYy0yIDAtNCAwLTQgMHoiLz48L2c+PC9nPjwvc3ZnPg==')]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="text-center mb-20" data-aos="fade-up">
                <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Nos Services</span>
                <h1 class="text-5xl lg:text-7xl font-black mt-6 mb-8 leading-tight">
                    Des solutions <span class="text-brand-orange">innovantes</span><br/>pour transformer l'Afrique
                </h1>
                <p class="text-gray-300 text-xl lg:text-2xl max-w-4xl mx-auto font-light">
                    De la structuration à l'exécution, nous accompagnons chaque étape de votre projet avec excellence et innovation.
                </p>
            </div>

            <!-- Stats rapides -->
            <div class="grid md:grid-cols-4 gap-6 max-w-5xl mx-auto" data-aos="fade-up" data-aos-delay="200">
                <div class="bg-zinc-900/50 backdrop-blur-sm p-6 rounded-2xl border border-zinc-800 text-center">
                    <div class="text-4xl font-black text-brand-orange mb-2">6</div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider">Domaines d'Expertise</div>
                </div>
                <div class="bg-zinc-900/50 backdrop-blur-sm p-6 rounded-2xl border border-zinc-800 text-center">
                    <div class="text-4xl font-black text-brand-orange mb-2">50+</div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider">Projets Réalisés</div>
                </div>
                <div class="bg-zinc-900/50 backdrop-blur-sm p-6 rounded-2xl border border-zinc-800 text-center">
                    <div class="text-4xl font-black text-brand-orange mb-2">100%</div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider">Satisfaction Client</div>
                </div>
                <div class="bg-zinc-900/50 backdrop-blur-sm p-6 rounded-2xl border border-zinc-800 text-center">
                    <div class="text-4xl font-black text-brand-orange mb-2">15+</div>
                    <div class="text-sm text-gray-400 uppercase tracking-wider">Années d'Expérience</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-32 bg-white text-brand-black">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Service 1: Ingénierie et structuration de projets -->
                <div class="service-card bg-gradient-to-br from-white to-gray-50 rounded-3xl p-8 border border-gray-200 shadow-lg hover:shadow-2xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-icon bg-gradient-to-br from-brand-orange to-orange-600 w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Ingénierie et Structuration de Projets</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Nous accompagnons les porteurs de projets dans la formalisation de leur vision, la structuration juridique, économique et opérationnelle, ainsi que dans la mise en place de modèles viables et évolutifs.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-brand-orange flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Études de faisabilité techniques et économiques</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-brand-orange flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Conception de modèles d'affaires innovants</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-brand-orange flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Structuration juridique et gouvernance</span>
                        </li>
                    </ul>
                </div>

                <!-- Service 2: Digital et plateformes web -->
                <div class="service-card bg-gradient-to-br from-white to-gray-50 rounded-3xl p-8 border border-gray-200 shadow-lg hover:shadow-2xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-icon bg-gradient-to-br from-blue-500 to-blue-700 w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Digital et Plateformes Web</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Conception et structuration de plateformes digitales professionnelles : marketplaces, plateformes de services, solutions innovantes et outils numériques à fort potentiel.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Applications web et mobile sur-mesure</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Plateformes e-commerce et marketplaces</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Transformation digitale des entreprises</span>
                        </li>
                    </ul>
                </div>

                <!-- Service 3: Finance alternative et innovation -->
                <div class="service-card bg-gradient-to-br from-white to-gray-50 rounded-3xl p-8 border border-gray-200 shadow-lg hover:shadow-2xl" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-icon bg-gradient-to-br from-green-500 to-green-700 w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Finance Alternative et Innovation</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Développement de solutions financières innovantes intégrant des monnaies internes, des systèmes de fidélisation, des mécanismes d’investissement alternatifs et des outils de simulation.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Solutions Fintech et paiement mobile</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Microfinance et inclusion financière</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Levée de fonds et structuration financière</span>
                        </li>
                    </ul>
                </div>

                <!-- Service 4: Logistique et commerce international -->
                <div class="service-card bg-gradient-to-br from-white to-gray-50 rounded-3xl p-8 border border-gray-200 shadow-lg hover:shadow-2xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-icon bg-gradient-to-br from-purple-500 to-purple-700 w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Logistique et Commerce International</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Structuration de projets liés à la logistique, au transport, à l’import-export et à l’optimisation des chaînes de valeur commerciales.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Gestion de supply chain et logistique</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Import-export et douanes</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Trading et négoce international</span>
                        </li>
                    </ul>
                </div>

                <!-- Service 5: Immobilier et solutions d'hébergement -->
                <div class="service-card bg-gradient-to-br from-white to-gray-50 rounded-3xl p-8 border border-gray-200 shadow-lg hover:shadow-2xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-icon bg-gradient-to-br from-red-500 to-red-700 w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Immobilier et Solutions d'Hébergement</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Création et accompagnement de plateformes immobilières et de solutions d’hébergement sécurisées, modernes et adaptées aux nouveaux usages.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Promotion immobilière et développement</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Gestion de patrimoine immobilier</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Solutions d'hébergement innovantes</span>
                        </li>
                    </ul>
                </div>

                <!-- Service 6: Incubation et investissement -->
                <div class="service-card bg-gradient-to-br from-white to-gray-50 rounded-3xl p-8 border border-gray-200 shadow-lg hover:shadow-2xl" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-icon bg-gradient-to-br from-yellow-500 to-yellow-700 w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Incubation et Investissement</h3>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Maat Global Solutions intervient comme incubateur stratégique et, selon les projets, comme investisseur ou partenaire de développement.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Incubation de startups et projets innovants</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Investissement direct et capital-risque</span>
                        </li>
                        <li class="flex items-start gap-2 text-sm">
                            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Mentorat et coaching entrepreneurial</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-32 bg-gradient-to-br from-brand-orange to-orange-600 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRjMC0yIDItNCAyLTRzMiAyIDIgNHYyaC00di0yem0wLTMwVjBjMCAyIDIgNCAyIDRzLTIgMi0yIDR2LTRoLTJ6TTAgMnYyaDJjMi0yIDQtMiA0LTJzLTItMi00LTJIMHptMzQgMGMyIDAgNCAwIDQgMnMyLTItMi0yYy0yIDAtNCAwLTQgMHoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-20"></div>

        <div class="max-w-5xl mx-auto px-6 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-4xl lg:text-6xl font-black mb-6 leading-tight">
                Prêt à <span class="text-brand-black">transformer</span><br/>votre vision en réalité ?
            </h2>
            <p class="text-xl lg:text-2xl mb-12 opacity-90 max-w-3xl mx-auto font-light">
                Discutons de votre projet et découvrez comment nos services peuvent vous propulser vers le succès.
            </p>

            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="/contact" class="px-12 py-5 bg-white text-brand-orange font-black text-lg rounded-full hover:bg-brand-black hover:text-white transition-all transform hover:scale-105 shadow-2xl">
                    Démarrer votre projet
                </a>
                <a href="{{ route('contact') }}" target="_blank" class="px-12 py-5 border-2 border-white text-white font-black text-lg rounded-full hover:bg-white hover:text-brand-orange transition-all transform hover:scale-105">
                    Contactez-nous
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
