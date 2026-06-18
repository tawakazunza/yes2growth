<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Yes2Growth provides website design, graphic design, custom software, ZIMRA fiscalization, and web/email hosting — all tailored for Zimbabwean businesses.">
    <meta name="keywords" content="website design Zimbabwe, graphic design Zimbabwe, custom software Zimbabwe, ZIMRA fiscalization, web hosting Zimbabwe, email hosting, POS systems Zimbabwe, digital agency Harare">
    <meta name="author" content="Yes2Growth">
    <meta property="og:title" content="Yes2Growth — Websites, Software, ZIMRA Fiscalization & More">
    <meta property="og:description" content="Full digital services for Zimbabwe: website design, custom software, ZIMRA-compliant POS, graphic design, and reliable hosting.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yes2growth.co.zw">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Yes2Growth — Websites, Software, ZIMRA Fiscalization & More">
    <meta name="twitter:description" content="Full digital services for Zimbabwe: websites, graphic design, software, ZIMRA fiscalization, and hosting.">
    
    <title>Yes2Growth — Website Design, Software, ZIMRA Fiscalization & Digital Services in Zimbabwe</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        :root {
            --primary: #063D52;
            --secondary: #F9A826;
            --primary-light: #0a5c73;
            --gray-soft: #f7f9fc;
            --text-dark: #1e2b3c;
            --text-muted: #5b6e7e;
            --shadow-elegant: 0 25px 50px -12px rgba(0,0,0,0.15);
            --shadow-card: 0 20px 35px -8px rgba(6,61,82,0.08);
            --border-soft: rgba(6,61,82,0.08);
        }
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #ffffff;
            color: var(--text-dark);
            overflow-x: hidden;
        }
        
        .bg-primary { background-color: var(--primary); }
        .text-primary { color: var(--primary); }
        .bg-secondary { background-color: var(--secondary); }
        .text-secondary { color: var(--secondary); }
        .border-primary { border-color: var(--primary); }
        
        .hero-blob {
            position: absolute;
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(249,168,38,0.15) 0%, rgba(6,61,82,0.08) 50%, transparent 70%);
            border-radius: 60% 40% 50% 50%;
            top: -150px;
            right: -180px;
            z-index: 0;
            animation: morphBlob 18s infinite alternate ease-in-out;
        }
        @keyframes morphBlob {
            0% { border-radius: 60% 40% 50% 50%; transform: rotate(0deg); }
            100% { border-radius: 40% 60% 40% 60%; transform: rotate(15deg); }
        }
        
        .dot-pattern {
            background-image: radial-gradient(rgba(6,61,82,0.15) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        
        .glass-card {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(6,61,82,0.1);
        }
        
        .hover-lift {
            transition: all 0.35s cubic-bezier(0.23, 1, 0.32, 1);
        }
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 45px -15px rgba(6,61,82,0.2);
        }
        
        .accent-line {
            width: 60px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }
        
        .service-icon-wrap {
            background: linear-gradient(135deg, rgba(249,168,38,0.15) 0%, rgba(6,61,82,0.1) 100%);
            border: 1px solid rgba(249,168,38,0.3);
        }
        
        .numbered-circle {
            background: linear-gradient(135deg, var(--secondary), #f7b84c);
            box-shadow: 0 15px 25px -8px rgba(249,168,38,0.4);
        }
        
        .testimonial-card {
            background: linear-gradient(145deg, #ffffff 0%, #f9fcff 100%);
            border-left: 4px solid var(--secondary);
        }
        
        input:focus, textarea:focus, select:focus {
            border-color: var(--secondary) !important;
            box-shadow: 0 0 0 3px rgba(249,168,38,0.2) !important;
            outline: none;
        }
        
        .nav-cta {
            background: var(--secondary);
            color: var(--primary);
            font-weight: 700;
            padding: 0.6rem 1.8rem;
            border-radius: 9999px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(249,168,38,0.35);
            font-size: 0.95rem;
            letter-spacing: -0.2px;
        }
        .nav-cta:hover {
            background: #e6971f;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(249,168,38,0.45);
        }
        
        .service-card-glow {
            transition: all 0.4s ease;
        }
        .service-card-glow:hover {
            box-shadow: 0 35px 55px -15px rgba(6,61,82,0.2);
            border-color: rgba(249,168,38,0.4);
        }
    </style>
</head>
<body class="font-sans antialiased">

    <!-- Top bar -->
    <div class="bg-primary text-white/90 text-sm py-2.5 px-4 sm:px-6 lg:px-8 border-b border-white/10">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex space-x-6 items-center">
                <span class="flex items-center gap-1.5"><i class="fas fa-phone-alt text-secondary text-xs"></i> +263 78 060 6941</span>
                <span class="hidden sm:flex items-center gap-1.5"><i class="far fa-envelope text-secondary text-xs"></i> hello@yes2growth.co.zw</span>
            </div>
            <div class="flex space-x-5 items-center text-white/80">
                <a href="https://www.facebook.com/yes2growth" class="hover:text-secondary transition-colors"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/yes2growth" class="hover:text-secondary transition-colors"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-secondary transition-colors"><i class="fab fa-x-twitter"></i></a>
            </div>
        </div>
    </div>

    <!-- Navigation with action button -->
    <nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="/" class="flex items-center">
                    <!-- Adjust h-10 to h-12 or h-8 depending on your logo's proportions -->
                    <img src="{{ asset('images/logo.png') }}" alt="Yes2Growth Logo" class="h-10 w-auto">
                </a>
                
                <div class="hidden lg:flex lg:items-center lg:space-x-7 font-medium text-[15px]">
                    <a href="#about" class="text-gray-700 hover:text-primary transition relative group">About <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-secondary group-hover:w-full transition-all"></span></a>
                    <a href="#services" class="text-gray-700 hover:text-primary transition relative group">Services <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-secondary group-hover:w-full transition-all"></span></a>
                    <a href="#process" class="text-gray-700 hover:text-primary transition relative group">Process <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-secondary group-hover:w-full transition-all"></span></a>
                    <a href="#testimonials" class="text-gray-700 hover:text-primary transition relative group">Testimonials <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-secondary group-hover:w-full transition-all"></span></a>
                    <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-primary transition relative group">Blog <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-secondary group-hover:w-full transition-all"></span></a>
                    
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 bg-primary text-white rounded-full hover:bg-opacity-90 transition font-semibold shadow-md">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary font-medium transition">Log in</a>
                    @endauth
                    
                    <a href="#contact" class="nav-cta">Start Your Journey <i class="fas fa-arrow-right ml-1.5 text-sm"></i></a>
                </div>

                <button @click="open = !open" class="lg:hidden text-gray-700 p-2">
                    <i class="fas fa-bars text-2xl" x-show="!open"></i>
                    <i class="fas fa-times text-2xl" x-show="open"></i>
                </button>
            </div>
        </div>
        <!-- Mobile menu with contact info -->
        <div x-show="open" x-transition class="lg:hidden bg-white border-t px-5 pb-6 pt-2 space-y-1">
            <a href="#about" class="block py-2.5 text-gray-700 font-medium">About Us</a>
            <a href="#services" class="block py-2.5 text-gray-700 font-medium">Services</a>
            <a href="#process" class="block py-2.5 text-gray-700 font-medium">Process</a>
            <a href="#testimonials" class="block py-2.5 text-gray-700 font-medium">Testimonials</a>
            <a href="{{ route('blog.index') }}" class="block py-2.5 text-gray-700 font-medium">Blog</a>
            @auth
                <a href="{{ url('/dashboard') }}" class="block py-2.5 text-primary font-semibold">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="block py-2.5 text-gray-700 font-medium">Log in</a>
            @endauth
            <a href="#contact" class="block py-2.5 text-secondary font-bold">Start Your Journey →</a>
            
            <div class="mt-5 pt-4 border-t border-gray-100 text-sm text-gray-500 space-y-2">
                <div class="flex items-center gap-2"><i class="fas fa-phone-alt text-secondary w-4"></i> +263 78 123 4567</div>
                <div class="flex items-center gap-2"><i class="far fa-envelope text-secondary w-4"></i> hello@yes2growth.co.zw</div>
                <div class="flex items-center gap-2"><i class="fas fa-map-marker-alt text-secondary w-4"></i> Harare, Zimbabwe</div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION (text left, image right) -->
    <section class="relative bg-white overflow-hidden pt-10 pb-20 lg:pt-16 lg:pb-28">
        <div class="hero-blob"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:flex lg:items-center lg:gap-16 xl:gap-24">
                <div class="lg:w-1/2 pt-8 lg:pt-0">
                    <div class="inline-flex items-center gap-2 bg-secondary/10 text-primary px-4 py-1.5 rounded-full text-sm font-semibold mb-6 border border-secondary/30">
                        <span class="w-2 h-2 bg-secondary rounded-full animate-pulse"></span> Zimbabwe's Digital Partner
                    </div>
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-black text-primary leading-[1.1] mb-6 tracking-tight">
                        Scale with <br><span class="text-secondary relative">Intention
                            <svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 200 20" preserveAspectRatio="none">
                                <path d="M0,10 Q50,25 100,10 Q150,-5 200,10" stroke="#F9A826" stroke-width="4" fill="none" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h1>
                    <p class="text-xl text-gray-600 max-w-xl mb-8 leading-relaxed font-light">
                        Website design, graphic design, custom software, ZIMRA fiscalization, and professional hosting — all tailored for Zimbabwean businesses.
                    </p>
                    <div class="flex flex-wrap gap-5">
                        <a href="#contact" class="px-8 py-4 bg-secondary text-primary font-bold rounded-full hover:brightness-105 transition shadow-xl text-lg flex items-center gap-2">
                            Start Your Journey <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#services" class="px-8 py-4 border-2 border-primary/20 text-primary font-semibold rounded-full hover:bg-primary/5 transition text-lg">
                            Our Services
                        </a>
                    </div>
                </div>
                
                <div class="lg:w-1/2 mt-14 lg:mt-0 relative">
                    <div class="relative z-10">
                        <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-gray-100">
                            <img src="https://placehold.co/700x550/063D52/F9A826?text=Your+Digital+Growth" alt="Zimbabwe business growth" class="w-full h-auto object-cover" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22700%22 height=%22550%22%3E%3Crect width=%22700%22 height=%22550%22 fill=%22%23063D52%22/%3E%3Ctext x=%22350%22 y=%22275%22 font-size=%2224%22 fill=%22%23F9A826%22 text-anchor=%22middle%22 dy=%22.3em%22 font-weight=%22bold%22%3EGROWTH%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-elegant border border-gray-100 flex items-center gap-4 glass-card">
                            <div class="w-12 h-12 bg-secondary/20 rounded-full flex items-center justify-center text-secondary text-xl"><i class="fas fa-chart-line"></i></div>
                            <div><div class="text-2xl font-black text-primary">+148%</div><div class="text-xs text-gray-500">Client Growth</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 bg-gray-50 dot-pattern relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="lg:flex gap-16 items-center">
                <div class="lg:w-5/12 mb-12 lg:mb-0">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-primary to-[#0a5c73] rounded-3xl p-8 text-white shadow-2xl">
                            <i class="fas fa-quote-right text-6xl text-secondary/30 mb-4"></i>
                            <p class="text-xl font-light italic mb-6">"Digital transformation is not just a trend — it's the key to unlocking Zimbabwe's economic potential."</p>
                            <div class="w-16 h-1 bg-secondary mb-6"></div>
                            <div class="flex items-center gap-3"><div class="w-10 h-10 bg-secondary rounded-full"></div><span class="font-semibold">Yes2Growth Philosophy</span></div>
                        </div>
                    </div>
                </div>
                <div class="lg:w-7/12">
                    <span class="text-secondary font-bold uppercase tracking-widest text-sm">About Us</span>
                    <h2 class="text-4xl lg:text-5xl font-black text-primary mt-2 mb-6 leading-tight">We build digital solutions for <span class="text-secondary">Zimbabwe's</span> future.</h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        Yes2Growth is a Harare-based digital agency delivering websites, graphic design, custom software, ZIMRA-compliant fiscalization, and hosting. We combine global standards with deep local expertise.
                    </p>
                    <div class="grid grid-cols-2 gap-6 mt-8">
                        <div class="flex items-start gap-3"><i class="fas fa-check-circle text-secondary text-xl"></i><span>Local expertise</span></div>
                        <div class="flex items-start gap-3"><i class="fas fa-check-circle text-secondary text-xl"></i><span>ZIMRA compliance</span></div>
                        <div class="flex items-start gap-3"><i class="fas fa-check-circle text-secondary text-xl"></i><span>Agile delivery</span></div>
                        <div class="flex items-start gap-3"><i class="fas fa-check-circle text-secondary text-xl"></i><span>Full support</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES SECTION (5 services, flex wrap with centered last row) -->
    <section id="services" class="py-24 bg-white relative overflow-hidden">
        <div class="absolute inset-0 dot-pattern opacity-20 pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-20">
                <span class="text-secondary font-bold uppercase tracking-widest text-sm bg-secondary/10 px-5 py-1.5 rounded-full inline-block mb-4">
                    Our Services
                </span>
                <h2 class="text-4xl lg:text-5xl font-black text-primary mt-2 leading-tight">
                    Everything <span class="text-secondary relative">Digital
                        <svg class="absolute -bottom-1 left-0 w-full" viewBox="0 0 160 10" preserveAspectRatio="none">
                            <path d="M0,5 Q40,12 80,5 Q120,-2 160,5" stroke="#F9A826" stroke-width="3" fill="none" stroke-linecap="round"/>
                        </svg>
                    </span>
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto mt-5 text-lg leading-relaxed">
                    From your first logo to full enterprise software, ZIMRA compliance, and reliable hosting — we've got you covered.
                </p>
            </div>
            
            <!-- Flex wrap layout for 5 cards, auto-centers last row -->
            <div class="flex flex-wrap justify-center -m-4">
                
                <!-- Website Design -->
                <div class="w-full md:w-1/2 lg:w-1/3 p-4 flex">
                    <div class="group relative bg-white rounded-3xl p-8 shadow-lg service-card-glow border border-gray-100 overflow-hidden w-full">
                        <div class="absolute -top-12 -right-12 w-36 h-36 bg-secondary/10 rounded-full blur-3xl group-hover:bg-secondary/20 transition-all duration-500"></div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 bg-primary/10 text-primary rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-secondary group-hover:text-white transition-all duration-300 shadow-sm">
                                <i class="fas fa-paint-brush"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-primary mb-4">Website Design</h3>
                            <p class="text-gray-600 leading-relaxed mb-6 flex-1">
                                Stunning, responsive websites that capture your brand and convert visitors into customers. Fast, mobile-friendly, and built with SEO in mind.
                            </p>
                            <a href="#contact" class="inline-flex items-center text-secondary font-semibold gap-1 group-hover:gap-2 transition-all mt-auto">
                                Get a quote <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Graphic Design & Branding -->
                <div class="w-full md:w-1/2 lg:w-1/3 p-4 flex">
                    <div class="group relative bg-white rounded-3xl p-8 shadow-lg service-card-glow border border-gray-100 overflow-hidden w-full">
                        <div class="absolute -top-12 -right-12 w-36 h-36 bg-secondary/10 rounded-full blur-3xl group-hover:bg-secondary/20 transition-all duration-500"></div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 bg-primary/10 text-primary rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-secondary group-hover:text-white transition-all duration-300 shadow-sm">
                                <i class="fas fa-vector-square"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-primary mb-4">Graphic Design & Branding</h3>
                            <p class="text-gray-600 leading-relaxed mb-6 flex-1">
                                Professional logos, brand identity, marketing collateral, and visual assets that make your business stand out and build recognition.
                            </p>
                            <a href="#contact" class="inline-flex items-center text-secondary font-semibold gap-1 group-hover:gap-2 transition-all mt-auto">
                                Start a project <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Custom Software Development -->
                <div class="w-full md:w-1/2 lg:w-1/3 p-4 flex">
                    <div class="group relative bg-white rounded-3xl p-8 shadow-lg service-card-glow border border-gray-100 overflow-hidden w-full">
                        <div class="absolute -top-12 -right-12 w-36 h-36 bg-secondary/10 rounded-full blur-3xl group-hover:bg-secondary/20 transition-all duration-500"></div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 bg-primary/10 text-primary rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-secondary group-hover:text-white transition-all duration-300 shadow-sm">
                                <i class="fas fa-code"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-primary mb-4">Custom Software Development</h3>
                            <p class="text-gray-600 leading-relaxed mb-6 flex-1">
                                Tailor-made software to automate operations, manage inventory, streamline workflows, and drive efficiency across your organization.
                            </p>
                            <a href="#contact" class="inline-flex items-center text-secondary font-semibold gap-1 group-hover:gap-2 transition-all mt-auto">
                                Discuss your project <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- ZIMRA Fiscalization -->
                <div class="w-full md:w-1/2 lg:w-1/3 p-4 flex">
                    <div class="group relative bg-white rounded-3xl p-8 shadow-lg service-card-glow border border-gray-100 overflow-hidden w-full">
                        <div class="absolute -top-12 -right-12 w-36 h-36 bg-secondary/10 rounded-full blur-3xl group-hover:bg-secondary/20 transition-all duration-500"></div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 bg-primary/10 text-primary rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-secondary group-hover:text-white transition-all duration-300 shadow-sm">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-primary mb-4">ZIMRA Fiscalization</h3>
                            <p class="text-gray-600 leading-relaxed mb-6 flex-1">
                                Fully compliant fiscal tax registers, POS systems, and invoicing solutions that meet ZIMRA requirements. Avoid penalties and stay compliant.
                            </p>
                            <a href="#contact" class="inline-flex items-center text-secondary font-semibold gap-1 group-hover:gap-2 transition-all mt-auto">
                                Become compliant <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Web & Email Hosting -->
                <div class="w-full md:w-1/2 lg:w-1/3 p-4 flex">
                    <div class="group relative bg-white rounded-3xl p-8 shadow-lg service-card-glow border border-gray-100 overflow-hidden w-full">
                        <div class="absolute -top-12 -right-12 w-36 h-36 bg-secondary/10 rounded-full blur-3xl group-hover:bg-secondary/20 transition-all duration-500"></div>
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 bg-primary/10 text-primary rounded-2xl flex items-center justify-center text-3xl mb-6 group-hover:bg-secondary group-hover:text-white transition-all duration-300 shadow-sm">
                                <i class="fas fa-server"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-primary mb-4">Web & Email Hosting</h3>
                            <p class="text-gray-600 leading-relaxed mb-6 flex-1">
                                Reliable hosting with professional email addresses (you@yourbusiness.co.zw). Secure servers, daily backups, and guaranteed uptime.
                            </p>
                            <a href="#contact" class="inline-flex items-center text-secondary font-semibold gap-1 group-hover:gap-2 transition-all mt-auto">
                                Get hosted <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Process -->
    <section id="process" class="py-24 bg-primary text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-secondary opacity-5 rounded-full blur-3xl"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative"><div class="text-center mb-16"><span class="text-secondary/80 font-bold uppercase tracking-widest">Methodology</span><h2 class="text-4xl font-black mt-2">How We Deliver</h2><div class="accent-line mx-auto mt-6 bg-secondary"></div></div>
            <div class="grid md:grid-cols-4 gap-10 text-center"><div><div class="numbered-circle w-20 h-20 rounded-full flex items-center justify-center mx-auto text-3xl font-black text-primary mb-5">1</div><h3 class="text-xl font-bold">Discover</h3><p class="text-blue-100/80">We listen & audit</p></div>
            <div><div class="numbered-circle w-20 h-20 rounded-full flex items-center justify-center mx-auto text-3xl font-black text-primary mb-5">2</div><h3 class="text-xl font-bold">Design</h3><p class="text-blue-100/80">Tailored blueprint</p></div>
            <div><div class="numbered-circle w-20 h-20 rounded-full flex items-center justify-center mx-auto text-3xl font-black text-primary mb-5">3</div><h3 class="text-xl font-bold">Build</h3><p class="text-blue-100/80">Agile development</p></div>
            <div><div class="numbered-circle w-20 h-20 rounded-full flex items-center justify-center mx-auto text-3xl font-black text-primary mb-5">4</div><h3 class="text-xl font-bold">Support</h3><p class="text-blue-100/80">Continuous optimization</p></div></div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="py-24 bg-gray-50"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16"><span class="text-secondary font-bold uppercase tracking-widest">Testimonials</span><h2 class="text-4xl font-black text-primary mt-2">Trusted by Businesses</h2><div class="accent-line mx-auto mt-6"></div></div><div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-10"><div class="testimonial-card p-8 rounded-2xl"><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><p class="text-gray-700 italic mt-4 mb-6">"Yes2Growth built our website, designed our logo, and set up our email hosting. Everything works perfectly. Highly recommended."</p><div class="font-bold text-primary">— Tariro M., Retail Director</div></div><div class="testimonial-card p-8 rounded-2xl"><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><p class="text-gray-700 italic mt-4 mb-6">"The custom inventory software and ZIMRA compliance solution transformed our operations. Finally a partner that understands Zimbabwe."</p><div class="font-bold text-primary">— Farai K., Operations Manager</div></div></div></section>

    <!-- Blog -->
    <section class="py-24 bg-white"><div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><div class="flex justify-between items-end mb-12"><div><span class="text-secondary font-bold uppercase tracking-widest">Insights</span><h2 class="text-4xl font-black text-primary mt-2">Latest Thinking</h2></div><a href="{{ route('blog.index') }}" class="text-primary font-semibold hover:text-secondary">All articles →</a></div><div class="grid md:grid-cols-3 gap-8">@forelse($recentPosts as $post)<div class="bg-white rounded-2xl shadow-card border overflow-hidden hover-lift"><div class="p-6"><span class="text-secondary text-sm font-semibold">{{ $post->created_at->format('M d') }}</span><h3 class="text-xl font-bold text-primary mt-2"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3><p class="text-gray-600">{{ Str::limit($post->excerpt ?? strip_tags($post->body), 90) }}</p></div></div>@empty<p class="col-span-3 text-gray-500">Coming soon.</p>@endforelse</div></div></section>

    <!-- Contact section (form left, image right, service dropdown updated) -->
    <section id="contact" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-secondary font-bold uppercase tracking-widest">Connect</span>
                <h2 class="text-4xl font-black text-primary mt-2">Let's Create Together</h2>
                <div class="accent-line mx-auto mt-6"></div>
            </div>
            
            <div class="lg:flex gap-12 items-start">
                <div class="lg:w-1/2 bg-white p-8 rounded-3xl shadow-card">
                    
                    <!-- Success Banner -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Full name" required class="w-full rounded-xl border-gray-200 p-3.5 bg-gray-50 focus:border-secondary focus:ring-secondary">
                                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email address" required class="w-full rounded-xl border-gray-200 p-3.5 bg-gray-50 focus:border-secondary focus:ring-secondary">
                                @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Select Service</label>
                            <select name="service" required class="w-full rounded-xl border-gray-200 p-3.5 bg-gray-50 text-gray-700 focus:border-secondary focus:ring-secondary">
                                <option value="" disabled {{ old('service') ? '' : 'selected' }}>Choose a service...</option>
                                <option value="Website Design" {{ old('service') == 'Website Design' ? 'selected' : '' }}>Website Design</option>
                                <option value="Graphic Design & Branding" {{ old('service') == 'Graphic Design & Branding' ? 'selected' : '' }}>Graphic Design & Branding</option>
                                <option value="Custom Software Development" {{ old('service') == 'Custom Software Development' ? 'selected' : '' }}>Custom Software Development</option>
                                <option value="ZIMRA Fiscalization" {{ old('service') == 'ZIMRA Fiscalization' ? 'selected' : '' }}>ZIMRA Fiscalization</option>
                                <option value="Web & Email Hosting" {{ old('service') == 'Web & Email Hosting' ? 'selected' : '' }}>Web & Email Hosting</option>
                                <option value="Other / Multiple" {{ old('service') == 'Other / Multiple' ? 'selected' : '' }}>Other / Multiple</option>
                            </select>
                            @error('service') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <textarea name="message" rows="4" placeholder="Tell us about your project..." required class="w-full rounded-xl border-gray-200 p-3.5 bg-gray-50 focus:border-secondary focus:ring-secondary">{{ old('message') }}</textarea>
                            @error('message') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="w-full bg-secondary text-primary font-bold py-4 rounded-xl hover:brightness-105 transition text-lg flex items-center justify-center gap-2">
                            Send Message <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
                
                <div class="lg:w-1/2 mt-10 lg:mt-0 relative">
                    <!-- Keep your existing image right side here -->
                    <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                        <img src="https://placehold.co/600x500/063D52/F9A826?text=Harare+Office" alt="Yes2Growth Zimbabwe office" class="w-full h-auto object-cover" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22500%22%3E%3Crect width=%22600%22 height=%22500%22 fill=%22%23063D52%22/%3E%3Ctext x=%22300%22 y=%22250%22 font-size=%2224%22 fill=%22%23F9A826%22 text-anchor=%22middle%22%3ECONTACT%3C/text%3E%3C/svg%3E';">
                    </div>
                    <div class="absolute -bottom-6 -right-6 bg-white p-4 rounded-2xl shadow-lg flex items-center gap-3">
                        <i class="fas fa-headset text-secondary text-2xl"></i>
                        <span class="text-sm font-semibold text-primary">24h response guaranteed</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer 4 columns (updated services list) -->
    <footer class="bg-primary text-white pt-16 pb-8 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-10">
            <div>
                <a href="/" class="text-3xl font-black text-white flex items-center gap-1 mb-4">Yes<span class="text-secondary">2</span>Growth</a>
                <p class="text-blue-200 text-sm leading-relaxed">Full-service digital agency for Zimbabwe — design, software, fiscalization & hosting.</p>
                <div class="flex space-x-4 mt-5 text-blue-300">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                </div>
            </div>
            <div>
                <h4 class="text-secondary font-bold mb-4 text-sm uppercase tracking-wider">Services</h4>
                <ul class="space-y-2.5 text-blue-200 text-sm">
                    <li><a href="#">Website Design</a></li>
                    <li><a href="#">Graphic Design & Branding</a></li>
                    <li><a href="#">Custom Software</a></li>
                    <li><a href="#">ZIMRA Fiscalization</a></li>
                    <li><a href="#">Web & Email Hosting</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-secondary font-bold mb-4 text-sm uppercase tracking-wider">Company</h4>
                <ul class="space-y-2.5 text-blue-200 text-sm">
                    <li><a href="#about">About</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="{{ route('login') }}">Admin</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-secondary font-bold mb-4 text-sm uppercase tracking-wider">Contact</h4>
                <ul class="space-y-3 text-blue-200 text-sm">
                    <li class="flex gap-2"><i class="fas fa-envelope text-secondary mt-0.5"></i> hello@yes2growth.co.zw</li>
                    <li class="flex gap-2"><i class="fas fa-phone-alt text-secondary mt-0.5"></i> +263 78 123 4567</li>
                    <li class="flex gap-2"><i class="fas fa-map-marker-alt text-secondary mt-0.5"></i> 123 Enterprise Road, Harare<br>Zimbabwe</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-12 pt-6 border-t border-blue-800 text-center text-blue-300 text-sm">
            &copy; {{ date('Y') }} Yes2Growth. All rights reserved. | ZIMRA Fiscalization Partner
        </div>
    </footer>

</body>
</html>