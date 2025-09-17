<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <title>{{ $name ?? 'Afif Baharuddin' }} - Full Stack Developer</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/media/logo/favicon.ico') }}" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --orange: #f36e21;
            --orange-glow: rgba(243, 110, 33, 0.5);
            --dark-bg: #0a0a0a;
            --dark-secondary: #1a1a1a;
            --dark-tertiary: #2a2a2a;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            overflow-x: hidden;
        }
        
        .font-orbitron {
            font-family: 'Orbitron', monospace;
        }
        
        /* Animated Background */
        .animated-bg {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0a0a0a 100%);
            background-size: 400% 400%;
            animation: gradientShift 10s ease infinite;
        }
        
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        /* Glowing Effects */
        .glow-orange {
            filter: drop-shadow(0 0 10px var(--orange-glow))
                drop-shadow(0 0 20px var(--orange-glow))
                drop-shadow(0 0 40px var(--orange-glow));
        }
        
        .text-glow {
            text-shadow: 0 0 10px var(--orange), 0 0 20px var(--orange), 0 0 40px var(--orange);
        }
        
        /* Floating Animation */
        .float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        /* Typing Animation */
        .typing-animation {
            border-right: 2px solid var(--orange);
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0%, 50% { border-color: var(--orange); }
            51%, 100% { border-color: transparent; }
        }
        
        /* Card Hover Effects */
        .tech-card {
            background: linear-gradient(135deg, var(--dark-secondary) 0%, var(--dark-tertiary) 100%);
            border: 1px solid rgba(243, 110, 33, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .tech-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(243, 110, 33, 0.1), transparent);
            transition: left 0.6s;
        }
        
        .tech-card:hover::before {
            left: 100%;
        }
        
        .tech-card:hover {
            border-color: var(--orange);
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(243, 110, 33, 0.3);
        }
        
        /* Matrix Rain Effect */
        .matrix-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.9;
            pointer-events: none;
        }
        
        .matrix-char {
            position: absolute;
            color: var(--orange);
            font-family: 'Orbitron', monospace;
            font-size: 14px;
            animation: matrixFall 3s linear infinite;
        }
        
        @keyframes matrixFall {
            0% {
                opacity: 1;
                transform: translateY(-100vh);
            }
            100% {
                opacity: 0;
                transform: translateY(100vh);
            }
        }
        
        /* Pulse Animation */
        .pulse-orange {
            animation: pulseOrange 2s infinite;
        }
        
        @keyframes pulseOrange {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(243, 110, 33, 0.7);
            }
            50% {
                box-shadow: 0 0 0 20px rgba(243, 110, 33, 0);
            }
        }
        
        /* Slide-in animations */
        .slide-in-left {
            animation: slideInLeft 1s ease-out forwards;
            opacity: 0;
            transform: translateX(-100px);
        }
        
        .slide-in-right {
            animation: slideInRight 1s ease-out forwards;
            opacity: 0;
            transform: translateX(100px);
        }
        
        .slide-in-up {
            animation: slideInUp 1s ease-out forwards;
            opacity: 0;
            transform: translateY(100px);
        }
        
        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Navbar blur effect */
        .navbar-blur {
            backdrop-filter: blur(10px);
            background: rgba(10, 10, 10, 0.8);
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--dark-secondary);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--orange);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #e55a1a;
        }
    </style>
</head>
<body class="animated-bg text-white">
    <!-- Matrix Background Effect -->
    <div class="matrix-bg" id="matrixBg"></div>
    
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 navbar-blur border-b border-orange-500/20">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="font-orbitron font-bold text-2xl text-orange-500 glow-orange">
                    <img src="{{ asset('assets/media/logo/logo.png')}}" alt="Logo" class="inline-block w-8 h-8">
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="hover:text-orange-500 transition-colors duration-300 relative group">
                        Home
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="#about" class="hover:text-orange-500 transition-colors duration-300 relative group">
                        About
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="#skills" class="hover:text-orange-500 transition-colors duration-300 relative group">
                        Skills
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="#portfolio" class="hover:text-orange-500 transition-colors duration-300 relative group">
                        Portfolio
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="#contact" class="hover:text-orange-500 transition-colors duration-300 relative group">
                        Contact
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-orange-500 group-hover:w-full transition-all duration-300"></span>
                    </a>
                </div>
                <div class="md:hidden">
                    <button id="mobileMenuBtn" class="text-orange-500">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="fixed inset-0 z-40 bg-black/95 backdrop-blur-lg hidden md:hidden">
        <div class="flex flex-col items-center justify-center h-full space-y-8 text-2xl">
            <a href="#home" class="hover:text-orange-500 transition-colors">Home</a>
            <a href="#about" class="hover:text-orange-500 transition-colors">About</a>
            <a href="#skills" class="hover:text-orange-500 transition-colors">Skills</a>
            <a href="#portfolio" class="hover:text-orange-500 transition-colors">Portfolio</a>
            <a href="#contact" class="hover:text-orange-500 transition-colors">Contact</a>
        </div>
    </div>
    
    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <div class="container mx-auto px-6 text-center">
            <div class="slide-in-up" style="animation-delay: 0.2s;">
                <h1 class="font-orbitron font-black text-5xl md:text-7xl lg:text-8xl mt-10 mb-6">
                    <span class="text-orange-500 text-glow">FULL STACK</span><br>
                    <span class="text-white">DEVELOPER</span>
                </h1>
            </div>
            
            <div class="slide-in-up" style="animation-delay: 0.4s;">
                <div class="text-xl md:text-2xl mb-8 font-light">
                    <span id="typingText" class="typing-animation">Crafting Digital Experiences</span>
                </div>
            </div>
            
            <div class="slide-in-up" style="animation-delay: 0.6s;">
                <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-10">
                    Specialized in web and mobile application development with modern technologies.  
                    Transforming ideas into innovative and user-friendly digital solutions.
                </p>
            </div>
            
            <div class="slide-in-up" style="animation-delay: 0.8s;">
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="#portfolio" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 pulse-orange">
                        <i class="fas fa-rocket mr-2"></i>
                        View Portfolio
                    </a>
                    <a href="#contact" class="border-2 border-orange-500 text-orange-500 hover:bg-orange-500 hover:text-white px-8 py-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-envelope mr-2"></i>
                        Contact Me
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-20 left-10 text-orange-500/30 text-6xl float" style="animation-delay: 0s;">
            <i class="fab fa-react"></i>
        </div>
        <div class="absolute top-40 right-10 text-orange-500/30 text-4xl float" style="animation-delay: 1s;">
            <i class="fab fa-laravel"></i>
        </div>
        <div class="absolute bottom-15 left-40 text-orange-500/30 text-5xl float" style="animation-delay: 1.5s;">
            <i class="fab fa-git-alt"></i>
        </div>
        <div class="absolute bottom-40 left-20 text-orange-500/30 text-5xl float" style="animation-delay: 3s;">
            <i class="fab fa-js-square"></i>
        </div>
        <div class="absolute bottom-15 right-40 text-orange-500/30 text-6xl float" style="animation-delay: 4s;">
            <i class="fab fa-node-js"></i>
        </div>
        <div class="absolute bottom-20 right-10 text-orange-500/30 text-4xl float" style="animation-delay: 5s;">
            <i class="fab fa-android"></i>
        </div>
    </section>
    
    <!-- About Section -->
    <section id="about" class="py-20 relative">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-orbitron font-bold text-4xl md:text-5xl mb-4">
                    <span class="text-orange-500">&lt;</span>ABOUT<span class="text-orange-500">/&gt;</span>
                </h2>
                <div class="w-24 h-1 bg-orange-500 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="slide-in-left">
                    <div class="relative">
                        <div class="w-80 h-80 mx-auto bg-gradient-to-br from-orange-500/20 to-transparent rounded-full flex items-center justify-center border-2 border-orange-500/30">
                            <div class="w-64 h-64 bg-gray-800 rounded-full flex items-center justify-center border border-orange-500/50">
                                <i class="fas fa-user text-6xl text-orange-500"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="slide-in-right">
                    <h3 class="font-orbitron font-bold text-2xl mb-6 text-orange-500">Passionate Developer</h3>
                    <p class="text-gray-300 text-lg leading-relaxed mb-6">
                        I am a Full Stack Developer with more than 5 years of experience in  
                        developing web and mobile applications. Proficient in various modern  
                        technologies and always passionate about learning new ones.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div class="tech-card p-4 rounded-lg">
                            <i class="fas fa-code text-orange-500 text-2xl mb-2"></i>
                            <h4 class="font-semibold mb-2">Frontend</h4>
                            <p class="text-sm text-gray-400">React, Vue.js, Angular</p>
                        </div>
                        <div class="tech-card p-4 rounded-lg">
                            <i class="fas fa-server text-orange-500 text-2xl mb-2"></i>
                            <h4 class="font-semibold mb-2">Backend</h4>
                            <p class="text-sm text-gray-400">Laravel, Node.js, Python</p>
                        </div>
                        <div class="tech-card p-4 rounded-lg">
                            <i class="fas fa-mobile-alt text-orange-500 text-2xl mb-2"></i>
                            <h4 class="font-semibold mb-2">Mobile</h4>
                            <p class="text-sm text-gray-400">React Native, Flutter</p>
                        </div>
                        <div class="tech-card p-4 rounded-lg">
                            <i class="fas fa-database text-orange-500 text-2xl mb-2"></i>
                            <h4 class="font-semibold mb-2">Database</h4>
                            <p class="text-sm text-gray-400">MySQL, PostgreSQL, MongoDB</p>
                        </div>
                    </div>
                    
                    <a href="#" class="inline-flex items-center text-orange-500 hover:text-orange-400 transition-colors">
                        <i class="fas fa-download mr-2"></i>
                        Download CV
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Skills Section -->
    <section id="skills" class="py-20 bg-gray-900/30">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-orbitron font-bold text-4xl md:text-5xl mb-4">
                    <span class="text-orange-500">&lt;</span>SKILLS<span class="text-orange-500">/&gt;</span>
                </h2>
                <div class="w-24 h-1 bg-orange-500 mx-auto mb-6"></div>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                    Technologies and tools I master to develop powerful digital solutions
                </p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-html5 text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">HTML5</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-css3-alt text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">CSS3</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-js-square text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">JavaScript</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-react text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">React</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-vuejs text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">Vue.js</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-laravel text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">Laravel</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-node-js text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">Node.js</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-python text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">Python</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-php text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">PHP</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fas fa-database text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">MySQL</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-git-alt text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">Git</h4>
                </div>
                <div class="tech-card p-6 rounded-xl text-center group">
                    <i class="fab fa-docker text-4xl text-orange-500 mb-4 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold">Docker</h4>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Portfolio Section -->
    <section id="portfolio" class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-orbitron font-bold text-4xl md:text-5xl mb-4">
                    <span class="text-orange-500">&lt;</span>PORTFOLIO<span class="text-orange-500">/&gt;</span>
                </h2>
                <div class="w-24 h-1 bg-orange-500 mx-auto mb-6"></div>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                    Some of the latest projects I have worked on with passion and high dedication
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="tech-card rounded-xl overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-orange-500/20 to-orange-600/20 flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-4xl text-orange-500"></i>
                    </div>
                    <div class="p-6">
                        <h4 class="font-orbitron font-bold text-xl mb-2">E-Commerce Platform</h4>
                        <p class="text-gray-400 mb-4">Complete e-commerce platform with payment gateway, inventory management, and admin dashboard.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 bg-orange-500/20 text-orange-500 rounded-full text-sm">Laravel</span>
                            <span class="px-3 py-1 bg-orange-500/20 text-orange-500 rounded-full text-sm">React</span>
                            <span class="px-3 py-1 bg-orange-500/20 text-orange-500 rounded-full text-sm">MySQL</span>
                        </div>
                        <div class="flex space-x-4">
                            <a href="#" class="text-orange-500 hover:text-orange-400 transition-colors">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <a href="#" class="text-orange-500 hover:text-orange-400 transition-colors">
                                <i class="fab fa-github"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="tech-card rounded-xl overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-orange-500/20 to-orange-600/20 flex items-center justify-center">
                        <i class="fas fa-mobile-alt text-4xl text-orange-500"></i>
                    </div>
                    <div class="p-6">
                        <h4 class="font-orbitron font-bold text-xl mb-2">Mobile Banking App</h4>
                        <p class="text-gray-400 mb-4">Mobile banking application with transfer, payment, and real-time notification features.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 bg-orange-500/20 text-orange-500 rounded-full text-sm">React Native</span>
                            <span class="px-3 py-1 bg-orange-500/20 text-orange-500 rounded-full text-sm">Node.js</span>
                            <span class="px-3 py-1 bg-orange-500/20 text-orange-500 rounded-full text-sm">MongoDB</span>
                        </div>
                        <div class="flex space-x-4">
                            <a href="#" class="text-orange-500 hover:text-orange-400 transition-colors">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <a href="#" class="text-orange-500 hover:text-orange-400 transition-colors">
                                <i class="fab fa-github"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="tech-card rounded-xl overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-orange-500/20 to-orange-600/20 flex items-center justify-center">
                        <i class="fas fa-chart-line text-4xl text-orange-500"></i>
                    </div>
                    <div class="p-6">
                        <h4 class="font-orbitron font-bold text-xl mb-2">Analytics Dashboard</h4>
                        <p class="text-gray-400 mb-4">Analytics dashboard with real-time data visualization and comprehensive reporting.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-3 py-1 bg-orange-500/20 text-orange-500 rounded-full text-sm">Vue.js</span>
                            <span class="px-3 py-1 bg-orange-500/20 text-orange-500 rounded-full text-sm">Python</span>
                            <span class="px-3 py-1 bg-orange-500/20 text-orange-500 rounded-full text-sm">PostgreSQL</span>
                        </div>
                        <div class="flex space-x-4">
                            <a href="#" class="text-orange-500 hover:text-orange-400 transition-colors">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <a href="#" class="text-orange-500 hover:text-orange-400 transition-colors">
                                <i class="fab fa-github"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gray-900/30">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-orbitron font-bold text-4xl md:text-5xl mb-4">
                    <span class="text-orange-500">&lt;</span>CONTACT<span class="text-orange-500">/&gt;</span>
                </h2>
                <div class="w-24 h-1 bg-orange-500 mx-auto mb-6"></div>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                    Let’s collaborate and bring your digital ideas to life
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 max-w-6xl mx-auto">
                <div class="slide-in-left">
                    <h3 class="font-orbitron font-bold text-2xl mb-6 text-orange-500">Get In Touch</h3>
                    <div class="space-y-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-envelope text-orange-500"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Email</h4>
                                <p class="text-gray-400">hi.afifbaharuddin@gmail.com</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-phone text-orange-500"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Phone</h4>
                                <p class="text-gray-400">+62 813-7771-1466</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-orange-500"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Location</h4>
                                <p class="text-gray-400">Surabaya, Indonesia</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <h4 class="font-semibold mb-4">Follow Me</h4>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 bg-orange-500/20 hover:bg-orange-500 text-orange-500 hover:text-white rounded-lg flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="https://id.linkedin.com/in/afif-baharuddin-693652131" class="w-12 h-12 bg-orange-500/20 hover:bg-orange-500 text-orange-500 hover:text-white rounded-lg flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-orange-500/20 hover:bg-orange-500 text-orange-500 hover:text-white rounded-lg flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.instagram.com/afif.baharuddin" class="w-12 h-12 bg-orange-500/20 hover:bg-orange-500 text-orange-500 hover:text-white rounded-lg flex items-center justify-center transition-all duration-300 transform hover:scale-110">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="slide-in-right">
                    <form class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium mb-2">Name</label>
                                <input type="text" class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2">Email</label>
                                <input type="email" class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition-colors">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">Subject</label>
                            <input type="text" class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition-colors">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">Message</label>
                            <textarea rows="5" class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition-colors resize-none"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 flex items-center justify-center space-x-2">
                            <i class="fas fa-paper-plane"></i>
                            <span>Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="py-8 border-t border-gray-800">
        <div class="container mx-auto px-6 text-center">
            <div class="font-orbitron font-bold text-2xl text-orange-500 mb-4">
                
                    <img src="{{ asset('assets/media/logo/logo.png')}}" alt="Logo" class="inline-block w-8 h-8">
            </div>
            <p class="text-gray-400 mb-4">
                © {{date('Y')}} Afif Baharuddin. All rights reserved. Built with ❤️ and lots of ☕
            </p>
            <div class="flex justify-center space-x-6 text-sm text-gray-500">
                <span>Made with passion and high dedication</span>
                <span>•</span>
                <span>Designed in Surabaya, Indonesia</span>
            </div>
        </div>
    </footer>
    
    <!-- Back to Top Button -->
    <button id="backToTop" class="fixed bottom-8 right-8 w-12 h-12 bg-orange-500 hover:bg-orange-600 text-white rounded-full flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 transform hover:scale-110 z-50">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <script>
        // Typing Animation
        const texts = [
            "Crafting Digital Experiences",
            "Building Modern Web Apps",
            "Creating Mobile Solutions",
            "Developing APIs & Backends",
            "Designing User Interfaces"
        ];
        let textIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const typingElement = document.getElementById('typingText');
        
        function typeWriter() {
            const currentText = texts[textIndex];
            
            if (isDeleting) {
                typingElement.textContent = currentText.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingElement.textContent = currentText.substring(0, charIndex + 1);
                charIndex++;
            }
            
            if (!isDeleting && charIndex === currentText.length) {
                isDeleting = true;
                setTimeout(typeWriter, 2000);
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                textIndex = (textIndex + 1) % texts.length;
                setTimeout(typeWriter, 500);
            } else {
                setTimeout(typeWriter, isDeleting ? 50 : 100);
            }
        }
        
        // Start typing animation
        setTimeout(typeWriter, 1000);
        
        // Matrix Background Effect
        function createMatrixRain() {
            const matrixBg = document.getElementById('matrixBg');
            const chars = '01';
            const columns = Math.floor(window.innerWidth / 20);
            
            for (let i = 0; i < 50; i++) {
                const char = document.createElement('div');
                char.className = 'matrix-char';
                char.textContent = chars[Math.floor(Math.random() * chars.length)];
                char.style.left = Math.random() * 100 + '%';
                char.style.animationDelay = Math.random() * 3 + 's';
                char.style.animationDuration = (Math.random() * 3 + 2) + 's';
                matrixBg.appendChild(char);
            }
        }
        
        // Initialize matrix effect
        createMatrixRain();
        
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
        
        // Close mobile menu when clicking on links
        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Back to top button
        const backToTopBtn = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('opacity-100');
                backToTopBtn.classList.remove('pointer-events-none');
            } else {
                backToTopBtn.classList.remove('opacity-100');
                backToTopBtn.classList.add('pointer-events-none');
            }
        });
        
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationDelay = '0s';
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);
        
        // Observe all animated elements
        document.querySelectorAll('.slide-in-left, .slide-in-right, .slide-in-up').forEach(el => {
            el.style.animationPlayState = 'paused';
            observer.observe(el);
        });
        
        // Parallax effect for floating elements
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallaxElements = document.querySelectorAll('.float');
            
            parallaxElements.forEach(element => {
                const speed = 0.5;
                element.style.transform = `translateY(${scrolled * speed}px)`;
            });
        });
        
        // Tech card hover sound effect (optional - remove if not needed)
        document.querySelectorAll('.tech-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                // Add subtle scale animation on hover
                card.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0) scale(1)';
            });
        });
        
        // Form submission with loading state
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
            button.disabled = true;
            
            // Simulate form submission
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check mr-2"></i>Message Sent!';
                button.classList.remove('bg-orange-500', 'hover:bg-orange-600');
                button.classList.add('bg-green-500');
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                    button.classList.remove('bg-green-500');
                    button.classList.add('bg-orange-500', 'hover:bg-orange-600');
                    this.reset();
                }, 2000);
            }, 2000);
        });
        
        // Add glitch effect to main title on hover
        const mainTitle = document.querySelector('h1');
        let glitchTimeout;
        
        mainTitle.addEventListener('mouseenter', () => {
            mainTitle.style.animation = 'none';
            mainTitle.style.textShadow = `
                2px 0 #ff0000,
                -2px 0 #00ff00,
                0 2px #0000ff,
                0 -2px #ff00ff
            `;
            
            glitchTimeout = setTimeout(() => {
                mainTitle.style.textShadow = '0 0 10px #f36e21, 0 0 20px #f36e21, 0 0 40px #f36e21';
            }, 200);
        });
        
        mainTitle.addEventListener('mouseleave', () => {
            clearTimeout(glitchTimeout);
            mainTitle.style.textShadow = '0 0 10px #f36e21, 0 0 20px #f36e21, 0 0 40px #f36e21';
        });
    </script>
</body>
</html>