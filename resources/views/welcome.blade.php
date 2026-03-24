<!DOCTYPE html>
<html lang="en-NG">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- SEO Meta Tags -->
    <title>Find Skilled Artisans in Abeokuta, Ogun State | Southwest Nigeria's Trusted Artisan Marketplace</title>
    <meta name="description" content="Connect with verified artisans in Abeokuta and Southwest Nigeria. Find expert carpenters, plumbers, electricians, tailors, and more. Book trusted local professionals for your home and business needs.">
    <meta name="keywords" content="artisans Abeokuta, skilled workers Nigeria, carpenter Abeokuta, plumber Ogun State, electrician Southwest Nigeria, local artisans, verified craftsmen, handyman services Nigeria">
    <meta name="author" content="Artisan Marketplace Nigeria">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="Find Skilled Artisans in Abeokuta, Ogun State">
    <meta property="og:description" content="Connect with verified artisans in Abeokuta and Southwest Nigeria. Book trusted local professionals for your home and business needs.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="Artisan Marketplace Nigeria">
    
    <!-- Location-Based SEO -->
    <meta name="geo.region" content="NG-OG">
    <meta name="geo.placename" content="Abeokuta, Ogun State">
    <meta name="geo.position" content="7.1559;3.3523">
    <meta name="ICBM" content="7.1559, 3.3523">
    
    <!-- Local Business Schema Markup -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "LocalBusiness",
        "name": "Artisan Marketplace Nigeria",
        "description": "Connect with verified skilled artisans in Abeokuta and Southwest Nigeria",
        "url": "{{ url('/') }}",
        "telephone": "+234-800-000-0000",
        "address": {
            "@@type": "PostalAddress",
            "addressLocality": "Abeokuta",
            "addressRegion": "Ogun State",
            "addressCountry": "Nigeria"
        },
        "geo": {
            "@@type": "GeoCoordinates",
            "latitude": "7.1559",
            "longitude": "3.3523"
        },
        "areaServed": [
            "Abeokuta", "Ikeja", "Ibadan", "Lagos", "Ilorin", "Oyo", "Oshogbo", "Akure"
        ]
    }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('/images/hero-gradient.png') center/cover;
            opacity: 0.3;
            z-index: 0;
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
        }
        
        .service-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .card-hover:hover .service-icon {
            transform: rotate(10deg) scale(1.1);
        }
        
        .stat-number {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm fixed w-full top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-600 to-purple-800 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-2xl">🔨</span>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold gradient-text">ArtisanNG</h1>
                        <p class="text-xs text-gray-500">Southwest Nigeria</p>
                    </div>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('artisans.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">Find Artisans</a>
                    <a href="{{ route('artisans.index') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">Services</a>
                    <a href="#locations" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">Locations</a>
                    <a href="#how-it-works" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">How It Works</a>
                </div>
                
                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg font-semibold hover:shadow-lg hover:scale-105 transition-all">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-purple-600 font-medium transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg font-semibold hover:shadow-lg hover:scale-105 transition-all">
                            Get Started
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient text-white pt-32 pb-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="animate-fade-in-up">
                    <div class="inline-block mb-4 px-4 py-2 bg-white/20 backdrop-blur-md rounded-full text-sm font-semibold">
                        🎉 Trusted by 10,000+ Customers
                    </div>
                    <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                        Find Skilled Artisans in 
                        <span class="block mt-2">Southwest Nigeria</span>
                    </h1>
                    <p class="text-xl mb-8 text-purple-100 leading-relaxed">
                        Connect with verified, trusted local professionals for all your home and business needs. From carpenters to electricians, find the perfect artisan today.
                    </p>
                    
                    <!-- Search Box -->
                    <form action="{{ route('artisans.search') }}" method="GET" class="mb-8">
                        <div class="bg-white rounded-2xl shadow-2xl p-2 flex flex-col md:flex-row gap-2">
                            <input 
                                type="text" 
                                name="q" 
                                placeholder="Search for services (e.g., plumber, carpenter)..." 
                                class="flex-1 px-6 py-4 rounded-xl border-0 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            >
                            <select 
                                name="location" 
                                class="px-6 py-4 rounded-xl border-0 text-gray-800 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            >
                                <option value="">All Locations</option>
                                <option value="Abeokuta">Abeokuta</option>
                                <option value="Ikeja">Ikeja</option>
                                <option value="Ibadan">Ibadan</option>
                                <option value="Lagos">Lagos</option>
                                <option value="Ilorin">Ilorin</option>
                            </select>
                            <button 
                                type="submit" 
                                class="px-8 py-4 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-xl font-semibold hover:shadow-lg hover:scale-105 transition-all"
                            >
                                Search
                            </button>
                        </div>
                    </form>

                    <!-- CTA Buttons -->
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('artisans.index') }}" class="px-8 py-4 bg-white text-purple-700 rounded-xl font-semibold hover:shadow-xl hover:scale-105 transition-all inline-flex items-center">
                            <span>Browse Artisans</span>
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="px-8 py-4 glass-effect text-white rounded-xl font-semibold hover:bg-white/20 transition-all">
                                Become an Artisan
                            </a>
                        @endguest
                    </div>
                </div>
                
                <!-- Right Image -->
                <div class="hidden md:block animate-float">
                    <img src="/images/hero-artisans.png" alt="Skilled Artisans" class="rounded-3xl shadow-2xl">
                </div>
            </div>
        </div>
        
        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#F9FAFB"/>
            </svg>
        </div>
    </section>

    <!-- Trust Stats -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-5xl font-bold stat-number mb-2">500+</div>
                    <div class="text-gray-600 font-medium">Verified Artisans</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold stat-number mb-2">10,000+</div>
                    <div class="text-gray-600 font-medium">Happy Customers</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold stat-number mb-2">8</div>
                    <div class="text-gray-600 font-medium">Cities Covered</div>
                </div>
                <div class="text-center">
                    <div class="text-5xl font-bold stat-number mb-2">4.8★</div>
                    <div class="text-gray-600 font-medium">Average Rating</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Services -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Popular Services</h2>
                <p class="text-xl text-gray-600">Find expert artisans for every need</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Plumbing -->
                <div class="bg-white rounded-2xl shadow-lg p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 service-icon rounded-2xl flex items-center justify-center mb-6 text-white text-3xl">
                        🔧
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Plumbing Services</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">Expert plumbers for pipe repairs, installations, and maintenance in Abeokuta and beyond.</p>
                    <a href="{{ route('artisans.index') }}" class="text-purple-600 font-semibold inline-flex items-center hover:gap-2 transition-all">
                        Find Plumbers
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Electrical -->
                <div class="bg-white rounded-2xl shadow-lg p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 service-icon rounded-2xl flex items-center justify-center mb-6 text-white text-3xl">
                        ⚡
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Electrical Work</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">Licensed electricians for wiring, repairs, and electrical installations across Southwest Nigeria.</p>
                    <a href="{{ route('artisans.index') }}" class="text-purple-600 font-semibold inline-flex items-center hover:gap-2 transition-all">
                        Find Electricians
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Carpentry -->
                <div class="bg-white rounded-2xl shadow-lg p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 service-icon rounded-2xl flex items-center justify-center mb-6 text-white text-3xl">
                        🔨
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Carpentry</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">Skilled carpenters for furniture making, repairs, and custom woodwork projects.</p>
                    <a href="{{ route('artisans.index') }}" class="text-purple-600 font-semibold inline-flex items-center hover:gap-2 transition-all">
                        Find Carpenters
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Tailoring -->
                <div class="bg-white rounded-2xl shadow-lg p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 service-icon rounded-2xl flex items-center justify-center mb-6 text-white text-3xl">
                        🧵
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Tailoring & Fashion</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">Professional tailors for custom clothing, alterations, and fashion design services.</p>
                    <a href="{{ route('artisans.index') }}" class="text-purple-600 font-semibold inline-flex items-center hover:gap-2 transition-all">
                        Find Tailors
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Painting -->
                <div class="bg-white rounded-2xl shadow-lg p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 service-icon rounded-2xl flex items-center justify-center mb-6 text-white text-3xl">
                        🎨
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Painting & Decoration</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">Expert painters for interior and exterior painting, wallpapering, and home decoration.</p>
                    <a href="{{ route('artisans.index') }}" class="text-purple-600 font-semibold inline-flex items-center hover:gap-2 transition-all">
                        Find Painters
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Auto Mechanics -->
                <div class="bg-white rounded-2xl shadow-lg p-8 card-hover border border-gray-100">
                    <div class="w-16 h-16 service-icon rounded-2xl flex items-center justify-center mb-6 text-white text-3xl">
                        🚗
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Auto Mechanics</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">Certified mechanics for car repairs, maintenance, and vehicle servicing services.</p>
                    <a href="{{ route('artisans.index') }}" class="text-purple-600 font-semibold inline-flex items-center hover:gap-2 transition-all">
                        Find Mechanics
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-20 bg-gradient-to-br from-purple-50 to-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">How It Works</h2>
                <p class="text-xl text-gray-600">Get started in three simple steps</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-12">
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-600 to-purple-700 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-4xl shadow-xl">
                        🔍
                    </div>
                    <div class="w-12 h-1 bg-gradient-to-r from-purple-600 to-purple-700 mx-auto mb-6 rounded-full"></div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">1. Search & Find</h3>
                    <p class="text-gray-600 leading-relaxed">Browse our verified artisans by skill, location, or read reviews from other customers.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-600 to-purple-700 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-4xl shadow-xl">
                        📅
                    </div>
                    <div class="w-12 h-1 bg-gradient-to-r from-purple-600 to-purple-700 mx-auto mb-6 rounded-full"></div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">2. Book & Schedule</h3>
                    <p class="text-gray-600 leading-relaxed">Book your preferred artisan directly through our platform and schedule a convenient time.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-600 to-purple-700 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-4xl shadow-xl">
                        ⭐
                    </div>
                    <div class="w-12 h-1 bg-gradient-to-r from-purple-600 to-purple-700 mx-auto mb-6 rounded-full"></div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">3. Review & Rate</h3>
                    <p class="text-gray-600 leading-relaxed">After service completion, share your experience to help others make informed decisions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Locations -->
    <section id="locations" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Serving Cities Across Southwest Nigeria</h2>
                <p class="text-xl text-gray-600">Quality artisan services in major cities</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 text-center card-hover border border-purple-100">
                    <div class="text-4xl mb-3">🏛️</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Abeokuta</h3>
                    <p class="text-gray-600 text-sm">Ogun State Capital</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 text-center card-hover border border-purple-100">
                    <div class="text-4xl mb-3">🏙️</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Ikeja</h3>
                    <p class="text-gray-600 text-sm">Lagos State Capital</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 text-center card-hover border border-purple-100">
                    <div class="text-4xl mb-3">🌆</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Ibadan</h3>
                    <p class="text-gray-600 text-sm">Oyo State Capital</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 text-center card-hover border border-purple-100">
                    <div class="text-4xl mb-3">🏘️</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Ilorin</h3>
                    <p class="text-gray-600 text-sm">Kwara State Capital</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 text-center card-hover border border-purple-100">
                    <div class="text-4xl mb-3">🏛️</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Lagos</h3>
                    <p class="text-gray-600 text-sm">Economic Hub</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 text-center card-hover border border-purple-100">
                    <div class="text-4xl mb-3">🌳</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Oyo</h3>
                    <p class="text-gray-600 text-sm">Historic City</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 text-center card-hover border border-purple-100">
                    <div class="text-4xl mb-3">🏞️</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Oshogbo</h3>
                    <p class="text-gray-600 text-sm">Osun State Capital</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-2xl p-6 text-center card-hover border border-purple-100">
                    <div class="text-4xl mb-3">🌴</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Akure</h3>
                    <p class="text-gray-600 text-sm">Ondo State Capital</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-purple-600 via-purple-700 to-purple-800 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('/images/hero-gradient.png'); background-size: cover;"></div>
        </div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">Ready to Find Your Perfect Artisan?</h2>
            <p class="text-xl mb-10 text-purple-100">Join thousands of satisfied customers across Southwest Nigeria</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('artisans.index') }}" class="px-10 py-4 bg-white text-purple-700 rounded-xl font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all">
                    Start Hiring Now
                </a>
                @guest
                    <a href="{{ route('register') }}" class="px-10 py-4 bg-purple-800 text-white rounded-xl font-bold text-lg hover:bg-purple-900 hover:shadow-2xl hover:scale-105 transition-all border-2 border-white/30">
                        Join as Artisan
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <!-- Brand -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-purple-800 rounded-lg flex items-center justify-center">
                            <span class="text-xl">🔨</span>
                        </div>
                        <h4 class="text-2xl font-bold">ArtisanNG</h4>
                    </div>
                    <p class="text-gray-400 leading-relaxed">Connecting skilled artisans with customers across Southwest Nigeria.</p>
                </div>
                
                <!-- Services -->
                <div>
                    <h4 class="text-lg font-bold mb-4">Services</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('artisans.index') }}" class="text-gray-400 hover:text-white transition-colors">Plumbing</a></li>
                        <li><a href="{{ route('artisans.index') }}" class="text-gray-400 hover:text-white transition-colors">Electrical</a></li>
                        <li><a href="{{ route('artisans.index') }}" class="text-gray-400 hover:text-white transition-colors">Carpentry</a></li>
                        <li><a href="{{ route('artisans.index') }}" class="text-gray-400 hover:text-white transition-colors">Tailoring</a></li>
                    </ul>
                </div>
                
                <!-- Locations -->
                <div>
                    <h4 class="text-lg font-bold mb-4">Locations</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('artisans.index') }}" class="text-gray-400 hover:text-white transition-colors">Abeokuta</a></li>
                        <li><a href="{{ route('artisans.index') }}" class="text-gray-400 hover:text-white transition-colors">Ikeja</a></li>
                        <li><a href="{{ route('artisans.index') }}" class="text-gray-400 hover:text-white transition-colors">Ibadan</a></li>
                        <li><a href="{{ route('artisans.index') }}" class="text-gray-400 hover:text-white transition-colors">Lagos</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h4 class="text-lg font-bold mb-4">Contact</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center">
                            <span class="mr-2">📞</span>
                            <span>+234-800-000-0000</span>
                        </li>
                        <li class="flex items-center">
                            <span class="mr-2">📧</span>
                            <span>info@artisanng.com</span>
                        </li>
                        <li class="flex items-center">
                            <span class="mr-2">📍</span>
                            <span>Abeokuta, Ogun State</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-400">&copy; {{ date('Y') }} ArtisanNG. All rights reserved. | Serving Southwest Nigeria with pride</p>
            </div>
        </div>
    </footer>

</body>
</html>