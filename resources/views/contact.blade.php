<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Maat Global Solutions</title>
    <meta name="description" content="Contactez Maat Global Solutions pour discuter de votre projet. Notre équipe est prête à vous accompagner vers le succès.">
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
                <span class="text-brand-orange font-bold tracking-[0.3em] uppercase text-sm">Contact</span>
                <h1 class="text-5xl lg:text-7xl font-black mt-6 mb-8 leading-tight">
                    Parlons de votre <span class="text-brand-orange">projet</span>
                </h1>
                <p class="text-xl lg:text-2xl text-gray-300 max-w-4xl mx-auto font-light leading-relaxed">
                    Notre équipe est à votre écoute pour discuter de vos ambitions et vous accompagner dans la structuration de vos projets d'envergure.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-32 bg-white text-brand-black">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Informations de Contact -->
                <div data-aos="fade-right">
                    <h2 class="text-3xl lg:text-4xl font-black mb-8">Nos Coordonnées</h2>

                    <div class="space-y-8 mb-12">
                        <!-- Adresse -->
                        <div class="flex items-start gap-6">
                            <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-8 h-8 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-black text-xl mb-2">Adresse</h3>
                                <p class="text-gray-600 leading-relaxed">
                                    Cotonou, Bénin<br/>
                                    Quartier des Affaires
                                </p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-6">
                            <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-8 h-8 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-black text-xl mb-2">Email</h3>
                                <a href="mailto:contact@maatglobal.bj" class="text-gray-600 hover:text-brand-orange transition text-lg">
                                    contact@maatglobal.bj
                                </a>
                                <p class="text-gray-500 text-sm mt-1">Réponse sous 24h</p>
                            </div>
                        </div>

                        <!-- Téléphone -->
                        <div class="flex items-start gap-6">
                            <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-8 h-8 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-black text-xl mb-2">Téléphone</h3>
                                <a href="tel:+229XXXXXXXX" class="text-gray-600 hover:text-brand-orange transition text-lg">
                                    +229 XX XX XX XX
                                </a>
                                <p class="text-gray-500 text-sm mt-1">Lun - Ven : 8h - 18h</p>
                            </div>
                        </div>

                        <!-- WhatsApp -->
                        <div class="flex items-start gap-6">
                            <div class="w-16 h-16 bg-brand-orange/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-8 h-8 text-brand-orange" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-black text-xl mb-2">WhatsApp</h3>
                                <a href="https://wa.me/229XXXXXXXX" target="_blank" class="text-gray-600 hover:text-brand-orange transition text-lg">
                                    +229 XX XX XX XX
                                </a>
                                <p class="text-gray-500 text-sm mt-1">Disponible 24/7</p>
                            </div>
                        </div>
                    </div>

                    <!-- Horaires -->
                    <div class="bg-zinc-50 p-8 rounded-2xl">
                        <h3 class="font-black text-xl mb-6">Horaires d'ouverture</h3>
                        <div class="space-y-3 text-gray-600">
                            <div class="flex justify-between">
                                <span class="font-bold">Lundi - Vendredi</span>
                                <span>8h00 - 18h00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-bold">Samedi</span>
                                <span>9h00 - 13h00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-bold">Dimanche</span>
                                <span class="text-gray-400">Fermé</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire de Contact -->
                <div data-aos="fade-left">
                    <div class="bg-zinc-50 p-8 lg:p-12 rounded-3xl border border-gray-200">
                        <h2 class="text-3xl font-black mb-8">Envoyez-nous un message</h2>

                        <form class="space-y-6" id="contactForm">
                            <!-- Nom & Prénom -->
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="nom">Nom *</label>
                                    <input type="text" id="nom" name="nom" required
                                           class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="prenom">Prénom *</label>
                                    <input type="text" id="prenom" name="prenom" required
                                           class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                                </div>
                            </div>

                            <!-- Email & Téléphone -->
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="email">Email *</label>
                                    <input type="email" id="email" name="email" required
                                           class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="telephone">Téléphone *</label>
                                    <input type="tel" id="telephone" name="telephone" required
                                           class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                                </div>
                            </div>

                            <!-- Entreprise & Secteur -->
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="entreprise">Entreprise</label>
                                    <input type="text" id="entreprise" name="entreprise"
                                           class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="secteur">Secteur d'activité</label>
                                    <select id="secteur" name="secteur"
                                            class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                                        <option value="">Sélectionnez un secteur</option>
                                        <option value="immobilier">Immobilier</option>
                                        <option value="fintech">Fintech</option>
                                        <option value="digital">Digital & Tech</option>
                                        <option value="infrastructure">Infrastructure</option>
                                        <option value="commerce">Commerce</option>
                                        <option value="industrie">Industrie</option>
                                        <option value="agriculture">Agriculture</option>
                                        <option value="education">Éducation</option>
                                        <option value="sante">Santé</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Type de projet -->
                            <div>
                                <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="type_projet">Type de projet *</label>
                                <select id="type_projet" name="type_projet" required
                                        class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                                    <option value="">Sélectionnez le type de projet</option>
                                    <option value="structuration">Structuration de projet</option>
                                    <option value="investissement">Recherche d'investissement</option>
                                    <option value="conseil">Conseil stratégique</option>
                                    <option value="gestion">Gestion de projet</option>
                                    <option value="audit">Audit & Évaluation</option>
                                    <option value="partenariat">Opportunité de partenariat</option>
                                    <option value="autre">Autre demande</option>
                                </select>
                            </div>

                            <!-- Budget estimé -->
                            <div>
                                <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="budget">Budget estimé du projet</label>
                                <select id="budget" name="budget"
                                        class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all">
                                    <option value="">Sélectionnez une fourchette</option>
                                    <option value="moins-100k">Moins de 100 000 €</option>
                                    <option value="100k-500k">100 000 € - 500 000 €</option>
                                    <option value="500k-1m">500 000 € - 1 000 000 €</option>
                                    <option value="1m-5m">1 000 000 € - 5 000 000 €</option>
                                    <option value="plus-5m">Plus de 5 000 000 €</option>
                                </select>
                            </div>

                            <!-- Message -->
                            <div>
                                <label class="block text-sm font-bold mb-2 uppercase tracking-wider" for="message">Décrivez votre projet *</label>
                                <textarea id="message" name="message" rows="6" required
                                          class="w-full px-4 py-4 bg-white border border-gray-300 rounded-lg focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 transition-all resize-none"
                                          placeholder="Parlez-nous de votre projet, vos objectifs et comment nous pouvons vous aider..."></textarea>
                            </div>

                            <!-- Consentement RGPD -->
                            <div class="flex items-start gap-3">
                                <input type="checkbox" id="rgpd" name="rgpd" required
                                       class="mt-1 w-5 h-5 text-brand-orange border-gray-300 rounded focus:ring-brand-orange">
                                <label for="rgpd" class="text-sm text-gray-600">
                                    J'accepte que mes données soient utilisées pour me recontacter concernant ma demande. *
                                </label>
                            </div>

                            <!-- Bouton Submit -->
                            <button type="submit" class="w-full bg-brand-orange text-white py-5 rounded-full font-bold uppercase tracking-wider hover:bg-brand-black transition-all transform hover:scale-[1.02] shadow-lg text-lg">
                                Envoyer ma demande
                            </button>

                            <p class="text-xs text-gray-500 text-center">
                                * Champs obligatoires - Réponse sous 48h maximum
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Engagements -->
    <section class="py-32 bg-gradient-to-br from-brand-black via-zinc-900 to-brand-black text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl lg:text-4xl font-black mb-4">Nos Engagements</h2>
                <p class="text-gray-300 text-lg">La confiance est au cœur de notre relation avec vous</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-zinc-900/50 p-8 rounded-2xl border border-zinc-800 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-brand-orange/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Réponse Rapide</h3>
                    <p class="text-gray-400">Réponse garantie sous 48h pour toute demande de contact</p>
                </div>

                <div class="bg-zinc-900/50 p-8 rounded-2xl border border-zinc-800 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-brand-orange/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Confidentialité</h3>
                    <p class="text-gray-400">100% de confidentialité sur tous vos projets et informations</p>
                </div>

                <div class="bg-zinc-900/50 p-8 rounded-2xl border border-zinc-800 text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-20 h-20 bg-brand-orange/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black mb-4">Premier Échange Gratuit</h3>
                    <p class="text-gray-400">Consultation initiale offerte pour évaluer votre projet</p>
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

        window.addEventListener('scroll', function() {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 100) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });

        // Gestion du formulaire
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Ici vous pouvez ajouter votre logique d'envoi de formulaire
            // Par exemple, via AJAX vers votre backend Laravel

            alert('Merci pour votre message ! Nous vous répondrons dans les plus brefs délais.');
            this.reset();
        });
    </script>
</body>
</html>
