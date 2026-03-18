<?php
require_once 'db_connect.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';

    if (empty($email) || empty($password_raw)) {
        $message = "Email and password are required!";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password_raw, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header("Location: user_dashboard.php");
            exit();
        } else {
            $message = "Invalid email or password!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PortfoliAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ... existing styles ... */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }
        
        /* Light Mode - Default */
        body {
            background-color: #ffffff;
            color: #0f172a;
        }
        
        /* Dark Mode */
        body.dark {
            background-color: #0a0a0f;
            color: #e2e8f0;
        }
        
        /* Glass Morphism - Light */
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
        
        body.dark .glass {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
        }
        
        /* Grid Background - Light */
        .grid-bg {
            background-image: 
                radial-gradient(circle at 1px 1px, rgba(99, 102, 241, 0.08) 1px, transparent 0);
            background-size: 24px 24px;
        }
        
        body.dark .grid-bg {
            background-image: 
                radial-gradient(circle at 1px 1px, rgba(139, 92, 246, 0.06) 1px, transparent 0);
        }
        
        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        
        /* Theme Toggle */
        .theme-toggle {
            width: 48px;
            height: 26px;
            background: #e2e8f0;
            border-radius: 13px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #cbd5e1;
        }
        
        body.dark .theme-toggle {
            background: #1e293b;
            border-color: #475569;
        }
        
        .theme-toggle-slider {
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            position: absolute;
            top: 1px;
            left: 2px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        
        body.dark .theme-toggle-slider {
            transform: translateX(22px);
            background: #fbbf24;
        }
        
        .theme-icon {
            width: 12px;
            height: 12px;
            color: #6366f1;
        }
        
        body.dark .theme-icon {
            color: #1e293b;
        }
        
        /* Input Fields - Light */
        .input-field {
            transition: all 0.3s ease;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            color: #0f172a;
        }
        
        body.dark .input-field {
            background: rgba(15, 23, 42, 0.6);
            border: 1.5px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }
        
        .input-field:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }
        
        body.dark .input-field:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2);
        }
        
        .input-field::placeholder {
            color: #94a3b8;
        }
        
        body.dark .input-field::placeholder {
            color: #64748b;
        }
        
        /* Button Primary */
        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4);
        }
        
        /* Social Buttons - Light */
        .social-btn {
            transition: all 0.3s ease;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
        }
        
        body.dark .social-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1.5px solid rgba(255, 255, 255, 0.1);
        }
        
        .social-btn:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }
        
        body.dark .social-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }
        
        /* Form Container - Light */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #e2e8f0;
        }
        
        body.dark .form-container {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(139, 92, 246, 0.2);
        }
        
        /* Text Colors */
        .text-primary {
            color: #0f172a;
        }
        
        body.dark .text-primary {
            color: #ffffff;
        }
        
        .text-secondary {
            color: #475569;
        }
        
        body.dark .text-secondary {
            color: #94a3b8;
        }
        
        .text-muted {
            color: #64748b;
        }
        
        body.dark .text-muted {
            color: #64748b;
        }
        
        /* Navigation */
        .nav-link {
            color: #475569;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        body.dark .nav-link {
            color: #cbd5e1;
        }
        
        .nav-link:hover {
            color: #0f172a;
        }
        
        body.dark .nav-link:hover {
            color: #ffffff;
        }
        
        /* Mobile Menu - Light */
        .mobile-menu-bg {
            background: rgba(255, 255, 255, 0.98);
            border-bottom: 1px solid #e2e8f0;
        }
        
        body.dark .mobile-menu-bg {
            background: rgba(15, 23, 42, 0.98);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Divider */
        .divider-line {
            background: #e2e8f0;
            height: 1px;
        }
        
        body.dark .divider-line {
            background: rgba(255, 255, 255, 0.1);
        }
        
        /* Background blobs */
        .blob-light {
            background: rgba(99, 102, 241, 0.15);
        }
        
        body.dark .blob-light {
            background: rgba(139, 92, 246, 0.2);
        }
        
        .blob-blue {
            background: rgba(59, 130, 246, 0.1);
        }
        
        body.dark .blob-blue {
            background: rgba(59, 130, 246, 0.15);
        }
        
        /* Main card container */
        .main-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        body.dark .main-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(139, 92, 246, 0.3);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body class="antialiased selection:bg-purple-500 selection:text-white">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.php" class="flex items-center space-x-2 group">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-600 to-blue-600 rounded-lg flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300 shadow-lg">
                        <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 dark:from-purple-400 dark:to-blue-400 bg-clip-text text-transparent">PortfoliAI</span>
                </a>
                <div class="flex items-center space-x-4">
                    <!-- Theme Toggle Button -->
                    <button id="theme-toggle" class="theme-toggle" aria-label="Toggle theme">
                        <div class="theme-toggle-slider">
                            <i data-lucide="moon" class="theme-icon dark-icon"></i>
                            <i data-lucide="sun" class="theme-icon light-icon hidden"></i>
                        </div>
                    </button>
                    
                    <a href="login.php" class="hidden md:block nav-link">Sign In</a>
                    <a href="signup.php" class="hidden md:block bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-6 py-2 rounded-full font-medium transition-all transform hover:scale-105 shadow-lg shadow-purple-500/25">
                        Get Started
                    </a>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="md:hidden p-2 rounded-lg nav-link hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-menu" class="hidden md:hidden absolute w-full mobile-menu-bg shadow-xl">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="index.php#features" class="block px-4 py-3 text-base font-semibold nav-link hover:bg-slate-50 dark:hover:bg-white/5 rounded-xl transition-colors">Features</a>
                <a href="index.php#how-it-works" class="block px-4 py-3 text-base font-semibold nav-link hover:bg-slate-50 dark:hover:bg-white/5 rounded-xl transition-colors">How it Works</a>
                <a href="index.php#technology" class="block px-4 py-3 text-base font-semibold nav-link hover:bg-slate-50 dark:hover:bg-white/5 rounded-xl transition-colors">Technology</a>
                <a href="index.php#research" class="block px-4 py-3 text-base font-semibold nav-link hover:bg-slate-50 dark:hover:bg-white/5 rounded-xl transition-colors">Research</a>
                <div class="pt-4 border-t border-slate-200 dark:border-white/10 flex flex-col space-y-3">
                    <a href="login.php" class="block px-4 py-3 text-center text-base font-bold nav-link hover:bg-slate-50 dark:hover:bg-white/5 rounded-xl transition-colors border border-slate-200 dark:border-white/10">Sign In</a>
                    <a href="signup.php" class="block px-4 py-4 text-center text-base font-bold text-white bg-gradient-to-r from-purple-600 to-blue-600 rounded-xl shadow-lg">Get Started</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="relative min-h-screen flex items-center justify-center pt-20 pb-12 overflow-hidden grid-bg">
        <!-- Background Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 blob-light rounded-full blur-3xl floating pointer-events-none"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 blob-blue rounded-full blur-3xl floating pointer-events-none" style="animation-delay: -3s;"></div>
        
        <div class="relative z-10 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="main-card rounded-3xl overflow-hidden shadow-2xl flex flex-col md:flex-row min-h-[600px]">
                <!-- Image Side -->
                <div class="hidden md:block md:w-1/2 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/80 to-purple-700/80 z-10 mix-blend-multiply"></div>
                    <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&q=80&w=800" alt="AI Technology" class="absolute inset-0 w-full h-full object-cover scale-110 hover:scale-105 transition-transform duration-700">
                    <div class="relative z-20 h-full flex flex-col justify-end p-12 text-white">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center mb-6">
                            <i data-lucide="sparkles" class="w-6 h-6 text-white"></i>
                        </div>
                        <h2 class="text-4xl font-bold mb-4 leading-tight">Elevate Your Career with <span class="text-indigo-200">PortfoliAI</span></h2>
                        <p class="text-indigo-100 text-lg font-medium opacity-90">Unlock the power of generative AI to build a professional presence that stands out to recruiters.</p>
                    </div>
                </div>

                <!-- Form Side -->
                <div class="w-full md:w-1/2 p-8 sm:p-12 flex flex-col justify-center form-container">
                    <div class="text-center md:text-left mb-10">
                        <h1 class="text-3xl font-bold mb-2 text-primary">Welcome Back</h1>
                        <p class="text-secondary font-medium">Sign in to continue to your dashboard.</p>
                        <?php if ($message): ?>
                            <p class="text-red-500 mt-2"><?php echo $message; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <form class="space-y-6" id="login-form" method="POST" action="login.php">
                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 dark:text-gray-300 mb-2 ml-1">Email Address</label>
                            <div class="relative">
                                <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                                <input type="email" id="email" name="email" required 
                                    class="input-field w-full rounded-xl pl-12 pr-4 py-3.5 text-base" 
                                    placeholder="you@example.com">
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div>
                            <div class="flex justify-between items-center mb-2 ml-1">
                                <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-gray-300">Password</label>
                                <a href="#" class="text-sm font-semibold text-purple-600 dark:text-purple-400 hover:text-purple-700 transition-colors">Forgot password?</a>
                            </div>
                            <div class="relative">
                                <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                                <input type="password" id="password" name="password" required 
                                    class="input-field w-full rounded-xl pl-12 pr-12 py-3.5 text-base" 
                                    placeholder="••••••••">
                                <button type="button" id="toggle-password" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-gray-300 transition-colors">
                                    <i data-lucide="eye" class="w-5 h-5" id="eye-icon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-primary w-full px-8 py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 group">
                            <span>Sign In</span>
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="divider-line w-full"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white dark:bg-[#0a0a0f] text-muted font-medium">Or continue with</span>
                        </div>
                    </div>

                    <!-- Social Login -->
                    <div class="grid grid-cols-3 gap-3">
                        <button class="social-btn flex items-center justify-center py-3 rounded-xl" title="Sign in with Google">
                            <svg class="w-5 h-5" viewBox="0 0 24 24">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.18 1-.78 1.85-1.63 2.53v2.1h2.63c1.54-1.42 2.43-3.5 2.43-5.38z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-2.63-2.1c-.73.5-1.66.79-2.65.79-2.04 0-3.77-1.38-4.39-3.23H3.07v2.13C4.89 20.58 8.21 23 12 23z" fill="#34A853"/>
                                <path d="M7.61 15.8c-.16-.48-.25-.99-.25-1.52s.09-1.04.25-1.52V10.63H3.07C2.53 11.67 2.23 12.8 2.23 14s.3 2.33.84 3.37l4.54-2.13z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 8.21 1 4.89 3.42 3.07 6.87l4.54 2.13c.62-1.85 2.35-3.23 4.39-3.23z" fill="#EA4335"/>
                            </svg>
                        </button>
                        <button class="social-btn flex items-center justify-center py-3 rounded-xl" title="Sign in with GitHub">
                            <i data-lucide="github" class="w-5 h-5 text-slate-700 dark:text-white"></i>
                        </button>
                        <button class="social-btn flex items-center justify-center py-3 rounded-xl" title="Sign in with LinkedIn">
                            <i data-lucide="linkedin" class="w-5 h-5 text-[#0077b5]"></i>
                        </button>
                    </div>

                    <!-- Sign Up Link -->
                    <div class="text-center mt-8 pt-6 border-t border-slate-200 dark:border-white/10">
                        <p class="text-sm text-secondary">
                            Don't have an account? 
                            <a href="signup.php" class="font-semibold text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 transition-colors inline-flex items-center gap-1 group">
                                Sign Up 
                                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Theme Toggle Functionality
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        const darkIcon = document.querySelector('.dark-icon');
        const lightIcon = document.querySelector('.light-icon');
        
        // Check saved theme or default to light
        const currentTheme = localStorage.getItem('theme') || 'light';
        
        function applyTheme(theme) {
            if (theme === 'dark') {
                body.classList.add('dark');
                darkIcon.classList.remove('hidden');
                lightIcon.classList.add('hidden');
            } else {
                body.classList.remove('dark');
                darkIcon.classList.add('hidden');
                lightIcon.classList.remove('hidden');
            }
        }
        
        // Apply initial theme
        applyTheme(currentTheme);
        
        // Toggle handler
        themeToggle.addEventListener('click', () => {
            const isDark = body.classList.contains('dark');
            const newTheme = isDark ? 'light' : 'dark';
            applyTheme(newTheme);
            localStorage.setItem('theme', newTheme);
        });

        // Mobile Menu Functionality
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const menuIcon = mobileMenuButton.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                menuIcon.setAttribute('data-lucide', 'menu');
            } else {
                menuIcon.setAttribute('data-lucide', 'x');
            }
            lucide.createIcons();
        });

        // Password Visibility Toggle
        const togglePassword = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');

        togglePassword.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.setAttribute('data-lucide', type === 'password' ? 'eye' : 'eye-off');
            lucide.createIcons();
        });

        // Form Submission Animation
        // Removed e.preventDefault() to allow PHP submission, or use AJAX
        const form = document.getElementById('login-form');
        /*
        form.addEventListener('submit', (e) => {
            // e.preventDefault();
            const button = form.querySelector('button[type="submit"]');
            
            button.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Signing In...';
            button.disabled = true;
            lucide.createIcons();
        });
        */
    </script>
</body>
</html>