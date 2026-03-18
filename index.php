<?php require_once 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PortfoliAI - AI-Driven Portfolio Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0a0a0f;
            color: #e2e8f0;
            overflow-x: hidden;
            transition: background-color 0.5s ease, color 0.5s ease;
        }
        
        /* Light mode overrides - ONLY changing colors for light mode, dark stays exactly as original */
        body.light-mode {
            background-color: #f8fafc;
            color: #1e293b;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Space Grotesk', sans-serif;
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .gradient-border {
            position: relative;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            border: 1px solid rgba(102, 126, 234, 0.2);
            transition: all 0.3s ease;
        }
        
        /* Light mode card styles */
        body.light-mode .gradient-border {
            background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            border: 1px solid rgba(102, 126, 234, 0.3);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .gradient-border::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s;
        }
        .gradient-border:hover::before {
            opacity: 1;
        }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.5s ease;
        }
        
        /* Light mode glass effect */
        body.light-mode .glass {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .pulse-glow {
            animation: pulse-glow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse-glow {
            0%, 100% { opacity: 1; box-shadow: 0 0 20px rgba(102, 126, 234, 0.5); }
            50% { opacity: .5; box-shadow: 0 0 40px rgba(102, 126, 234, 0.8); }
        }
        .typing-cursor::after {
            content: '|';
            animation: blink 1s infinite;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
        .grid-bg {
            background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.05) 1px, transparent 0);
            background-size: 40px 40px;
        }
        
        /* Light mode grid */
        body.light-mode .grid-bg {
            background-image: radial-gradient(circle at 1px 1px, rgba(0,0,0,0.05) 1px, transparent 0);
        }
        
        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }
        .scroll-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        .feature-card {
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
        }
        .tab-active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .demo-mockup {
            background: linear-gradient(135deg, #1e1e2e 0%, #2d2d44 100%);
            border: 1px solid rgba(102, 126, 234, 0.3);
            transition: all 0.5s ease;
        }
        
        /* Light mode demo mockup */
        body.light-mode .demo-mockup {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        
        /* Theme Toggle Button Styles */
        .theme-toggle {
            position: relative;
            width: 48px;
            height: 24px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        body.light-mode .theme-toggle {
            background: rgba(0,0,0,0.1);
            border: 1px solid rgba(0,0,0,0.1);
        }
        
        .theme-toggle-slider {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: transform 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        body.light-mode .theme-toggle-slider {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transform: translateX(24px);
        }
        
        .theme-icon {
            width: 12px;
            height: 12px;
            color: white;
        }
        
        /* Light mode text color adjustments - only apply in light mode */
        body.light-mode .text-gray-300 { color: #475569; }
        body.light-mode .text-gray-400 { color: #64748b; }
        body.light-mode .text-gray-500 { color: #94a3b8; }
        body.light-mode .text-white { color: #0f172a; }
        
        /* Navigation light mode */
        body.light-mode nav {
            background: rgba(255, 255, 255, 0.8);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        /* Keep dark mode nav as original */
        body:not(.light-mode) nav {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Demo section adjustments for light mode */
        body.light-mode .demo-mockup .bg-gray-700 { background: #cbd5e1; }
        body.light-mode .demo-mockup .bg-gray-800\/50 { background: #e2e8f0; }
        body.light-mode .demo-mockup .bg-gray-900\/50 { background: #f1f5f9; }
        body.light-mode .demo-mockup .border-gray-700 { border-color: #e2e8f0; }
        body.light-mode .demo-mockup .border-gray-600 { border-color: #cbd5e1; }
        
        /* Footer light mode */
        body.light-mode footer {
            background: rgba(255, 255, 255, 0.5);
            border-top: 1px solid rgba(0,0,0,0.05);
        }
        
        /* Keep dark mode footer as original */
        body:not(.light-mode) footer {
            background: rgba(0, 0, 0, 0.5);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* CTA section backgrounds */
        body.light-mode .bg-gradient-to-r.from-purple-900\/50 {
            background: linear-gradient(to right, rgb(243 232 255 / 0.5), rgb(219 234 254 / 0.5));
        }
        
        /* Feature section background */
        body.light-mode .to-purple-900\/10 {
            --tw-gradient-to: rgb(241 245 249 / 0.5);
        }
        
        /* Research section background */
        body.light-mode .from-purple-900\/10 {
            --tw-gradient-from: rgb(241 245 249 / 0.5);
        }
    </style>
</head>
<body class="antialiased selection:bg-purple-500 selection:text-white">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-purple-400 to-blue-400 bg-clip-text text-transparent">PortfoliAI</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#features" class="text-gray-300 hover:text-white transition-colors">Features</a>
                    <a href="#how-it-works" class="text-gray-300 hover:text-white transition-colors">How it Works</a>
                    <a href="#technology" class="text-gray-300 hover:text-white transition-colors">Technology</a>
                    <a href="#research" class="text-gray-300 hover:text-white transition-colors">Research</a>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Theme Toggle Button -->
                    <button id="theme-toggle" class="theme-toggle" aria-label="Toggle theme">
                        <div class="theme-toggle-slider">
                            <i data-lucide="moon" class="theme-icon dark-icon"></i>
                            <i data-lucide="sun" class="theme-icon light-icon hidden"></i>
                        </div>
                    </button>
                    
                    <a href="login.php" class="hidden md:block text-gray-300 hover:text-white transition-colors">Sign In</a>
                    <a href="signup.php" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-6 py-2 rounded-full font-medium transition-all transform hover:scale-105">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center pt-16 overflow-hidden grid-bg">
        <div class="absolute inset-0 bg-gradient-to-b from-purple-900/20 via-transparent to-transparent"></div>
        
        <!-- Animated Background Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-purple-500/30 rounded-full blur-3xl floating"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl floating" style="animation-delay: -3s;"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center space-x-2 glass px-4 py-2 rounded-full mb-8 border border-purple-500/30">
                <span class="w-2 h-2 bg-green-400 rounded-full pulse-glow"></span>
                <span class="text-sm text-purple-300">AI-Powered Portfolio Generation</span>
            </div>
            
            <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                From <span class="gradient-text">Documents</span><br>
                to <span class="typing-cursor text-white">Dynamic Web Presence</span>
            </h1>
            
            <p class="text-xl text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                Transform your PDF resume or LinkedIn profile into a stunning, professional portfolio website in seconds. 
                Zero design skills required. Maximum customization guaranteed.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <a href="signup.php" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all transform hover:scale-105 flex items-center justify-center space-x-2 group">
                    <span>Generate Your Portfolio</span>
                    <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                </a>
                <button class="glass hover:bg-white/10 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all flex items-center justify-center space-x-2">
                    <i data-lucide="play-circle" class="w-5 h-5"></i>
                    <span>Watch Demo</span>
                </button>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-3 gap-8 max-w-2xl mx-auto mt-16 border-t border-white/10 pt-8">
                <div>
                    <div class="text-3xl font-bold text-white">10k+</div>
                    <div class="text-sm text-gray-400">Portfolios Created</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white">30s</div>
                    <div class="text-sm text-gray-400">Average Generation Time</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white">98%</div>
                    <div class="text-sm text-gray-400">User Satisfaction</div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <i data-lucide="chevron-down" class="w-6 h-6 text-gray-400"></i>
        </div>
    </section>

    <!-- Interactive Demo Section -->
    <section id="how-it-works" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-reveal">
                <h2 class="text-4xl font-bold mb-4">Zero to Hero in <span class="gradient-text">Three Steps</span></h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Our AI handles the complexity while you maintain control. Watch your professional identity come to life.</p>
            </div>

            <!-- Interactive Tabs -->
            <div class="flex justify-center mb-12 scroll-reveal">
                <div class="glass rounded-full p-1 flex space-x-1">
                    <button onclick="switchTab('upload')" id="tab-upload" class="tab-active px-6 py-2 rounded-full text-sm font-medium transition-all">1. Upload</button>
                    <button onclick="switchTab('generate')" id="tab-generate" class="px-6 py-2 rounded-full text-sm font-medium text-gray-400 hover:text-white transition-all">2. AI Generation</button>
                    <button onclick="switchTab('customize')" id="tab-customize" class="px-6 py-2 rounded-full text-sm font-medium text-gray-400 hover:text-white transition-all">3. Customize</button>
                </div>
            </div>

            <!-- Demo Content -->
            <div class="relative scroll-reveal">
                <!-- Upload Tab -->
                <div id="content-upload" class="tab-content grid md:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <div class="demo-mockup rounded-2xl p-8 relative overflow-hidden group cursor-pointer hover:border-purple-500/50 transition-colors">
                            <div class="border-2 border-dashed border-gray-600 rounded-xl p-12 text-center group-hover:border-purple-500 transition-colors">
                                <i data-lucide="upload-cloud" class="w-16 h-16 mx-auto text-gray-400 mb-4 group-hover:text-purple-400 transition-colors"></i>
                                <p class="text-lg font-medium text-white mb-2">Drop your resume here</p>
                                <p class="text-sm text-gray-400">PDF, Word, or LinkedIn URL</p>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-blue-600/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </div>
                        <div class="flex items-center space-x-4 text-sm text-gray-400">
                            <div class="flex items-center space-x-2">
                                <i data-lucide="file-text" class="w-4 h-4"></i>
                                <span>PDF Parsing</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <i data-lucide="linkedin" class="w-4 h-4"></i>
                                <span>LinkedIn Import</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <i data-lucide="shield" class="w-4 h-4"></i>
                                <span>Secure</span>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-2xl font-bold text-white">Intelligent Document Parsing</h3>
                        <p class="text-gray-400 leading-relaxed">Our NLP engine extracts skills, experiences, and achievements from unstructured data. No manual data entry required.</p>
                        <ul class="space-y-3">
                            <li class="flex items-start space-x-3">
                                <div class="w-6 h-6 rounded-full bg-purple-500/20 flex items-center justify-center mt-0.5">
                                    <i data-lucide="check" class="w-4 h-4 text-purple-400"></i>
                                </div>
                                <span class="text-gray-300">Automatic entity recognition (companies, dates, skills)</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <div class="w-6 h-6 rounded-full bg-purple-500/20 flex items-center justify-center mt-0.5">
                                    <i data-lucide="check" class="w-4 h-4 text-purple-400"></i>
                                </div>
                                <span class="text-gray-300">Context-aware content structuring</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <div class="w-6 h-6 rounded-full bg-purple-500/20 flex items-center justify-center mt-0.5">
                                    <i data-lucide="check" class="w-4 h-4 text-purple-400"></i>
                                </div>
                                <span class="text-gray-300">Multi-format support (PDF, DOCX, URL)</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Generate Tab -->
                <div id="content-generate" class="tab-content hidden grid md:grid-cols-2 gap-12 items-center">
                    <div class="space-y-4">
                        <h3 class="text-2xl font-bold text-white">AI-Powered Generation</h3>
                        <p class="text-gray-400 leading-relaxed">Our system analyzes your professional persona and generates tailored content, design themes, and layout suggestions automatically.</p>
                        <div class="space-y-3 mt-6">
                            <div class="glass rounded-lg p-4 border-l-4 border-purple-500">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-medium text-purple-300">Tone Analysis</span>
                                    <span class="text-xs text-gray-400">Professional/Creative</span>
                                </div>
                                <div class="w-full bg-gray-700 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-purple-500 to-blue-500 h-2 rounded-full" style="width: 75%"></div>
                                </div>
                            </div>
                            <div class="glass rounded-lg p-4 border-l-4 border-blue-500">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-medium text-blue-300">Industry Match</span>
                                    <span class="text-xs text-gray-400">Tech/Design</span>
                                </div>
                                <div class="w-full bg-gray-700 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-blue-500 to-cyan-500 h-2 rounded-full" style="width: 90%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="demo-mockup rounded-2xl p-6 space-y-4">
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="space-y-3 animate-pulse">
                            <div class="h-4 bg-gray-700 rounded w-3/4"></div>
                            <div class="h-4 bg-gray-700 rounded w-1/2"></div>
                            <div class="h-20 bg-gray-700/50 rounded mt-4"></div>
                            <div class="grid grid-cols-3 gap-2 mt-4">
                                <div class="h-16 bg-purple-500/20 rounded"></div>
                                <div class="h-16 bg-blue-500/20 rounded"></div>
                                <div class="h-16 bg-pink-500/20 rounded"></div>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center space-x-2 text-sm text-purple-400">
                            <i data-lucide="loader" class="w-4 h-4 animate-spin"></i>
                            <span>Generating portfolio...</span>
                        </div>
                    </div>
                </div>

                <!-- Customize Tab -->
                <div id="content-customize" class="tab-content hidden grid md:grid-cols-2 gap-12 items-center">
                    <div class="demo-mockup rounded-2xl p-6">
                        <div class="flex space-x-4 mb-6 border-b border-gray-700 pb-4">
                            <button class="text-purple-400 border-b-2 border-purple-400 pb-2">Theme</button>
                            <button class="text-gray-400 hover:text-white pb-2">Content</button>
                            <button class="text-gray-400 hover:text-white pb-2">SEO</button>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="aspect-video bg-gradient-to-br from-purple-900 to-blue-900 rounded-lg border-2 border-purple-500 cursor-pointer"></div>
                            <div class="aspect-video bg-gradient-to-br from-gray-800 to-gray-900 rounded-lg border border-gray-700 cursor-pointer hover:border-gray-500"></div>
                            <div class="aspect-video bg-gradient-to-br from-orange-900 to-red-900 rounded-lg border border-gray-700 cursor-pointer hover:border-gray-500"></div>
                            <div class="aspect-video bg-gradient-to-br from-green-900 to-teal-900 rounded-lg border border-gray-700 cursor-pointer hover:border-gray-500"></div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-2xl font-bold text-white">Real-time Customization</h3>
                        <p class="text-gray-400 leading-relaxed">Fine-tune every aspect of your portfolio with our intuitive dashboard. Update content, switch themes, and optimize for recruiters on the fly.</p>
                        <div class="grid grid-cols-2 gap-4 mt-6">
                            <div class="glass rounded-lg p-4 text-center">
                                <i data-lucide="palette" class="w-8 h-8 mx-auto text-purple-400 mb-2"></i>
                                <div class="text-sm font-medium text-white">Dynamic Theming</div>
                            </div>
                            <div class="glass rounded-lg p-4 text-center">
                                <i data-lucide="edit-3" class="w-8 h-8 mx-auto text-blue-400 mb-2"></i>
                                <div class="text-sm font-medium text-white">Inline Editing</div>
                            </div>
                            <div class="glass rounded-lg p-4 text-center">
                                <i data-lucide="smartphone" class="w-8 h-8 mx-auto text-pink-400 mb-2"></i>
                                <div class="text-sm font-medium text-white">Responsive Preview</div>
                            </div>
                            <div class="glass rounded-lg p-4 text-center">
                                <i data-lucide="globe" class="w-8 h-8 mx-auto text-green-400 mb-2"></i>
                                <div class="text-sm font-medium text-white">SEO Optimization</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Grid -->
    <section id="features" class="py-24 bg-gradient-to-b from-transparent to-purple-900/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-reveal">
                <h2 class="text-4xl font-bold mb-4">Why <span class="gradient-text">PortfoliAI</span>?</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Solving the "effort barrier" in professional portfolio creation through intelligent automation.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="feature-card gradient-border rounded-2xl p-6 scroll-reveal">
                    <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="brain" class="w-6 h-6 text-purple-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">NLP-Powered Parsing</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Extract skills, experiences, and entities from unstructured documents using advanced Natural Language Processing.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card gradient-border rounded-2xl p-6 scroll-reveal">
                    <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="wand-2" class="w-6 h-6 text-blue-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Generative Copywriting</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">AI enhances your descriptions and creates compelling "About Me" sections based on your career trajectory.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card gradient-border rounded-2xl p-6 scroll-reveal">
                    <div class="w-12 h-12 bg-pink-500/20 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="layout" class="w-6 h-6 text-pink-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Context-Aware Design</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Templates automatically adapt to your industry, seniority level, and professional persona.</p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card gradient-border rounded-2xl p-6 scroll-reveal">
                    <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="zap" class="w-6 h-6 text-green-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">One-Click Migration</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Seamlessly transition from LinkedIn or PDF to a hosted website without manual data entry.</p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card gradient-border rounded-2xl p-6 scroll-reveal">
                    <div class="w-12 h-12 bg-orange-500/20 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="bar-chart-3" class="w-6 h-6 text-orange-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Portfolio Analytics</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Track visitor engagement, popular sections, and recruiter interactions with detailed insights.</p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card gradient-border rounded-2xl p-6 scroll-reveal">
                    <div class="w-12 h-12 bg-cyan-500/20 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="shield-check" class="w-6 h-6 text-cyan-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Admin Dashboard</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Dual-dashboard system for users and super admins to manage themes, track growth, and monitor performance.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Stack -->
    <section id="technology" class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="scroll-reveal">
                    <h2 class="text-4xl font-bold mb-6">Built with Modern <span class="gradient-text">Technology</span></h2>
                    <p class="text-gray-400 mb-8 leading-relaxed">Our stack combines robust backend systems with cutting-edge AI to deliver a seamless portfolio generation experience.</p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg bg-indigo-500/20 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="server" class="w-6 h-6 text-indigo-400"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-white mb-1">Backend Architecture</h4>
                                <p class="text-gray-400 text-sm">PHP for robust logic, MySQL for data persistence, and secure API integrations.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg bg-yellow-500/20 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="cpu" class="w-6 h-6 text-yellow-400"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-white mb-1">AI Integration</h4>
                                <p class="text-gray-400 text-sm">OpenAI API and Google Gemini for content generation, tone analysis, and design suggestions.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg bg-cyan-500/20 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="code" class="w-6 h-6 text-cyan-400"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-white mb-1">Frontend Experience</h4>
                                <p class="text-gray-400 text-sm">HTML5, CSS3, and JavaScript with real-time preview and responsive design capabilities.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative scroll-reveal">
                    <div class="glass rounded-2xl p-8 border border-purple-500/20">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-800/50 rounded-lg p-4 text-center hover:bg-gray-800 transition-colors">
                                <div class="text-2xl font-bold text-purple-400 mb-1">PHP</div>
                                <div class="text-xs text-gray-400">Backend Logic</div>
                            </div>
                            <div class="bg-gray-800/50 rounded-lg p-4 text-center hover:bg-gray-800 transition-colors">
                                <div class="text-2xl font-bold text-blue-400 mb-1">MySQL</div>
                                <div class="text-xs text-gray-400">Database</div>
                            </div>
                            <div class="bg-gray-800/50 rounded-lg p-4 text-center hover:bg-gray-800 transition-colors">
                                <div class="text-2xl font-bold text-yellow-400 mb-1">AI APIs</div>
                                <div class="text-xs text-gray-400">GPT/Gemini</div>
                            </div>
                            <div class="bg-gray-800/50 rounded-lg p-4 text-center hover:bg-gray-800 transition-colors">
                                <div class="text-2xl font-bold text-green-400 mb-1">Cloud</div>
                                <div class="text-xs text-gray-400">Storage</div>
                            </div>
                        </div>
                        <div class="mt-6 p-4 bg-gray-900/50 rounded-lg font-mono text-xs text-gray-400 overflow-hidden">
                            <div class="flex items-center space-x-2 mb-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <span>System Status: Operational</span>
                            </div>
                            <div class="space-y-1 opacity-60">
                                <div>> Parsing resume.pdf...</div>
                                <div>> Extracting entities...</div>
                                <div>> Generating layout...</div>
                                <div>> Optimizing for SEO...</div>
                                <div class="text-green-400">> Portfolio generated successfully!</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Research Gap & Solution -->
    <section id="research" class="py-24 bg-gradient-to-b from-purple-900/10 to-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 scroll-reveal">
                <h2 class="text-4xl font-bold mb-4">Filling the <span class="gradient-text">Research Gap</span></h2>
                <p class="text-gray-400 max-w-3xl mx-auto">Current solutions fail to bridge the gap between static documents and dynamic web presence. Here's how we solve it.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Problem -->
                <div class="glass rounded-2xl p-8 border border-red-500/20 scroll-reveal">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 rounded-full bg-red-500/20 flex items-center justify-center">
                            <i data-lucide="x-circle" class="w-5 h-5 text-red-400"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white">Current Market Problems</h3>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex items-start space-x-3 text-gray-400">
                            <i data-lucide="minus" class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5"></i>
                            <span>Generic templates without industry-specific customization</span>
                        </li>
                        <li class="flex items-start space-x-3 text-gray-400">
                            <i data-lucide="minus" class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5"></i>
                            <span>Manual data entry from PDF/LinkedIn to website builder</span>
                        </li>
                        <li class="flex items-start space-x-3 text-gray-400">
                            <i data-lucide="minus" class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5"></i>
                            <span>Disconnected generation and management phases</span>
                        </li>
                        <li class="flex items-start space-x-3 text-gray-400">
                            <i data-lucide="minus" class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5"></i>
                            <span>No administrative oversight for platform scaling</span>
                        </li>
                    </ul>
                </div>

                <!-- Solution -->
                <div class="glass rounded-2xl p-8 border border-green-500/20 scroll-reveal">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-5 h-5 text-green-400"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white">Our Solution</h3>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex items-start space-x-3 text-gray-300">
                            <i data-lucide="plus" class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5"></i>
                            <span>Context-aware generation based on professional persona</span>
                        </li>
                        <li class="flex items-start space-x-3 text-gray-300">
                            <i data-lucide="plus" class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5"></i>
                            <span>Seamless one-click migration from existing documents</span>
                        </li>
                        <li class="flex items-start space-x-3 text-gray-300">
                            <i data-lucide="plus" class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5"></i>
                            <span>Integrated editing with real-time preview dashboard</span>
                        </li>
                        <li class="flex items-start space-x-3 text-gray-300">
                            <i data-lucide="plus" class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5"></i>
                            <span>Super Admin controls for system-wide management</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-900/50 to-blue-900/50"></div>
        <div class="absolute inset-0 grid-bg opacity-30"></div>
        
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
            <h2 class="text-5xl font-bold mb-6">Ready to Transform Your <span class="gradient-text">Professional Presence</span>?</h2>
            <p class="text-xl text-gray-300 mb-10">Join thousands of professionals who have elevated their careers with AI-generated portfolios.</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="signup.php" class="bg-white text-purple-900 px-8 py-4 rounded-full font-bold text-lg hover:bg-gray-100 transition-all transform hover:scale-105 flex items-center justify-center space-x-2">
                    <span>Start Building Free</span>
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
                <button class="glass border border-white/30 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white/10 transition-all flex items-center justify-center space-x-2">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    <span>Schedule Demo</span>
                </button>
            </div>

            <p class="mt-8 text-sm text-gray-400">No credit card required. Free tier includes 1 portfolio with basic customization.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/10 bg-black/50 backdrop-blur-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div class="col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                        </div>
                        <span class="text-xl font-bold text-white">PortfoliAI</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-sm">
                        AI-Driven Portfolio Generator transforming the way professionals showcase their expertise. From documents to dynamic web presence in seconds.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Templates</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Pricing</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Enterprise</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Resources</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">API Reference</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Research Paper</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Support</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center gap-4">
                    <p class="text-gray-500 text-sm">© 2024 PortfoliAI. All rights reserved.</p>
                    <a href="admin_login.php" class="text-gray-800 hover:text-indigo-500/50 transition-colors" title="System Core">
                        <i data-lucide="shield" class="w-3 h-3"></i>
                    </a>
                </div>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i data-lucide="twitter" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i data-lucide="github" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors">
                        <i data-lucide="linkedin" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Theme Toggle Functionality
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        const darkIcon = document.querySelector('.dark-icon');
        const lightIcon = document.querySelector('.light-icon');
        
        // Check for saved theme preference or default to dark mode (original design)
        const currentTheme = localStorage.getItem('theme') || 'dark';
        
        // Apply saved theme on load
        if (currentTheme === 'light') {
            enableLightMode();
        } else {
            enableDarkMode();
        }
        
        // Theme toggle event listener
        themeToggle.addEventListener('click', () => {
            if (body.classList.contains('light-mode')) {
                enableDarkMode();
                localStorage.setItem('theme', 'dark');
            } else {
                enableLightMode();
                localStorage.setItem('theme', 'light');
            }
        });
        
        function enableLightMode() {
            body.classList.add('light-mode');
            darkIcon.classList.add('hidden');
            lightIcon.classList.remove('hidden');
        }
        
        function enableDarkMode() {
            body.classList.remove('light-mode');
            darkIcon.classList.remove('hidden');
            lightIcon.classList.add('hidden');
        }

        // Tab switching functionality
        function switchTab(tabName) {
            // Hide all content
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Show selected content
            document.getElementById(`content-${tabName}`).classList.remove('hidden');
            
            // Update tab buttons
            document.querySelectorAll('[id^="tab-"]').forEach(tab => {
                tab.classList.remove('tab-active');
                tab.classList.add('text-gray-400');
            });
            
            document.getElementById(`tab-${tabName}`).classList.add('tab-active');
            document.getElementById(`tab-${tabName}`).classList.remove('text-gray-400');
        }

        // Scroll reveal animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach((el) => observer.observe(el));

        // Typing effect for hero
        const words = ['Dynamic Web Presence', 'Professional Portfolio', 'Career Showcase', 'Digital Identity'];
        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const typingElement = document.querySelector('.typing-cursor');

        function typeEffect() {
            const currentWord = words[wordIndex];
            
            if (isDeleting) {
                typingElement.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingElement.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
            }

            let typeSpeed = isDeleting ? 50 : 100;

            if (!isDeleting && charIndex === currentWord.length) {
                typeSpeed = 2000;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                typeSpeed = 500;
            }

            setTimeout(typeEffect, typeSpeed);
        }

        // Start typing effect
        setTimeout(typeEffect, 1000);

        // Smooth scroll for navigation links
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

        // Add parallax effect to floating elements
        document.addEventListener('mousemove', (e) => {
            const floatingElements = document.querySelectorAll('.floating');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            
            floatingElements.forEach((el, index) => {
                const speed = (index + 1) * 20;
                const xOffset = (0.5 - x) * speed;
                const yOffset = (0.5 - y) * speed;
                el.style.transform = `translate(${xOffset}px, ${yOffset}px)`;
            });
        });
    </script>
</body>
</html>