<?php
require_once 'db_connect.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password_raw)) {
        $message = "All fields are required!";
    } else {
        $password = password_hash($password_raw, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $password]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            header("Location: user_dashboard.php");
            exit();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "Email already exists!";
            } else {
                $message = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - PortfoliAI</title>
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
        
        body .light-only {
            display: block;
        }
        
        body .dark-only {
            display: none;
        }
        
        /* Dark Mode */
        body.dark {
            background-color: #0a0a0f;
            color: #e2e8f0;
        }
        
        body.dark .light-only {
            display: none;
        }
        
        body.dark .dark-only {
            display: block;
        }
        
        /* Glass Morphism */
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
        
        /* Grid Background */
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
        
        @keyframes float-delayed {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-delayed {
            animation: float-delayed 8s ease-in-out infinite;
            animation-delay: -2s;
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
        
        /* Input Fields */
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
        
        /* Social Buttons */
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
        
        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Custom Checkbox */
        .custom-checkbox {
            appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid #cbd5e1;
            border-radius: 4px;
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
            background: white;
        }
        
        body.dark .custom-checkbox {
            border-color: #475569;
            background: transparent;
        }
        
        .custom-checkbox:checked {
            background: #6366f1;
            border-color: #6366f1;
        }
        
        .custom-checkbox:checked::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 1px;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
        
        /* Feature Item */
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            background: rgba(99, 102, 241, 0.05);
        }
        
        body.dark .feature-item:hover {
            background: rgba(99, 102, 241, 0.1);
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
        
        /* Mobile Menu */
        .mobile-menu-bg {
            background: rgba(255, 255, 255, 0.98);
            border-bottom: 1px solid #e2e8f0;
        }
        
        body.dark .mobile-menu-bg {
            background: rgba(15, 23, 42, 0.98);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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
        
        /* Badge */
        .badge {
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
        }
        
        body.dark .badge {
            background: rgba(139, 92, 246, 0.2);
            color: #c4b5fd;
            border: 1px solid rgba(139, 92, 246, 0.3);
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
        
        /* Form container */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.01);
        }
        
        body.dark .form-container {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(139, 92, 246, 0.2);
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

    <!-- Sign Up Section -->
    <section class="relative min-h-screen flex items-center justify-center pt-20 pb-12 overflow-hidden grid-bg">
        <!-- Background Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 blob-light rounded-full blur-3xl floating pointer-events-none"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 blob-blue rounded-full blur-3xl floating-delayed pointer-events-none"></div>
        
        <div class="relative z-10 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                
                <!-- Left Side - Value Proposition -->
                <div class="hidden lg:block space-y-8">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full badge text-sm font-semibold w-fit">
                            <i data-lucide="zap" class="w-4 h-4"></i>
                            <span>Launch in 30 seconds</span>
                        </div>
                        <h1 class="font-display text-5xl font-bold leading-tight text-primary">
                            Start Your <span class="gradient-text">Professional Journey</span> Today
                        </h1>
                        <p class="text-lg text-secondary leading-relaxed max-w-md">
                            Join thousands of professionals who've transformed their careers with AI-generated portfolios that stand out to recruiters.
                        </p>
                    </div>

                    <!-- Feature List -->
                    <div class="space-y-3">
                        <div class="feature-item">
                            <div class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-purple-500/20 flex items-center justify-center text-indigo-600 dark:text-purple-400 shrink-0">
                                <i data-lucide="wand-2" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-primary">AI-Powered Generation</h3>
                                <p class="text-sm text-secondary">Upload your resume, get a portfolio instantly</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-blue-500/20 flex items-center justify-center text-purple-600 dark:text-blue-400 shrink-0">
                                <i data-lucide="palette" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-primary">Smart Templates</h3>
                                <p class="text-sm text-secondary">Industry-specific designs that match your field</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="w-10 h-10 rounded-lg bg-pink-100 dark:bg-pink-500/20 flex items-center justify-center text-pink-600 dark:text-pink-400 shrink-0">
                                <i data-lucide="globe" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-primary">Custom Domain</h3>
                                <p class="text-sm text-secondary">Yourname.portfoliai.com or bring your own</p>
                            </div>
                        </div>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="pt-6 border-t border-slate-200 dark:border-white/10">
                        <p class="text-sm text-muted mb-4 font-medium">Trusted by professionals from</p>
                        <div class="flex gap-6 opacity-60 grayscale dark:opacity-40">
                            <span class="text-lg font-bold text-slate-700 dark:text-slate-300">Google</span>
                            <span class="text-lg font-bold text-slate-700 dark:text-slate-300">Meta</span>
                            <span class="text-lg font-bold text-slate-700 dark:text-slate-300">Netflix</span>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Sign Up Form -->
                <div class="w-full max-w-md mx-auto lg:max-w-none">
                    <div class="form-container rounded-3xl p-8 sm:p-10 backdrop-blur-xl">
                        <div class="text-center mb-8">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-600 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-purple-500/30 transform hover:scale-110 transition-transform duration-300">
                                <i data-lucide="user-plus" class="w-8 h-8 text-white"></i>
                            </div>
                            <h2 class="text-3xl font-bold font-display text-primary mb-2">Create Account</h2>
                            <p class="text-secondary">Start your 14-day free trial today</p>
                            <?php if ($message): ?>
                                <p class="text-red-500 mt-2"><?php echo $message; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <form class="space-y-5" id="signup-form" method="POST" action="signup.php">
                            <!-- Name Field -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-slate-700 dark:text-gray-300 mb-2 ml-1">Full Name</label>
                                <div class="relative">
                                    <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                                    <input type="text" id="name" name="name" required 
                                        class="input-field w-full rounded-xl pl-12 pr-4 py-3.5 text-base" 
                                        placeholder="John Doe">
                                </div>
                            </div>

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
                                <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-gray-300 mb-2 ml-1">Password</label>
                                <div class="relative">
                                    <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                                    <input type="password" id="password" name="password" required 
                                        class="input-field w-full rounded-xl pl-12 pr-12 py-3.5 text-base" 
                                        placeholder="••••••••">
                                    <button type="button" id="toggle-password" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-gray-300 transition-colors">
                                        <i data-lucide="eye" class="w-5 h-5" id="eye-icon"></i>
                                    </button>
                                </div>
                                <!-- Password Strength -->
                                <div class="flex gap-1 mt-2" id="password-strength">
                                    <div class="flex-1 h-1 rounded-full bg-slate-200 dark:bg-gray-700 transition-colors duration-300"></div>
                                    <div class="flex-1 h-1 rounded-full bg-slate-200 dark:bg-gray-700 transition-colors duration-300"></div>
                                    <div class="flex-1 h-1 rounded-full bg-slate-200 dark:bg-gray-700 transition-colors duration-300"></div>
                                    <div class="flex-1 h-1 rounded-full bg-slate-200 dark:bg-gray-700 transition-colors duration-300"></div>
                                </div>
                                <p class="text-xs text-muted mt-1" id="password-hint">Use 8+ characters with letters, numbers & symbols</p>
                            </div>

                            <!-- Terms Checkbox -->
                            <div class="flex items-start gap-3">
                                <input type="checkbox" id="terms" name="terms" required class="custom-checkbox mt-0.5 shrink-0">
                                <label for="terms" class="text-sm text-secondary leading-relaxed">
                                    I agree to the <a href="#" class="text-purple-600 dark:text-purple-400 hover:underline font-semibold">Terms of Service</a> and <a href="#" class="text-purple-600 dark:text-purple-400 hover:underline font-semibold">Privacy Policy</a>
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn-primary w-full px-8 py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 group">
                                <span>Create Account</span>
                                <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </form>
                        <!-- ... (rest of social login and footer remains similar but with .php links) ... -->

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
                            <button class="social-btn flex items-center justify-center py-3 rounded-xl" title="Sign up with Google">
                                <svg class="w-5 h-5" viewBox="0 0 24 24">
                                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.18 1-.78 1.85-1.63 2.53v2.1h2.63c1.54-1.42 2.43-3.5 2.43-5.38z" fill="#4285F4"/>
                                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-2.63-2.1c-.73.5-1.66.79-2.65.79-2.04 0-3.77-1.38-4.39-3.23H3.07v2.13C4.89 20.58 8.21 23 12 23z" fill="#34A853"/>
                                    <path d="M7.61 15.8c-.16-.48-.25-.99-.25-1.52s.09-1.04.25-1.52V10.63H3.07C2.53 11.67 2.23 12.8 2.23 14s.3 2.33.84 3.37l4.54-2.13z" fill="#FBBC05"/>
                                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 8.21 1 4.89 3.42 3.07 6.87l4.54 2.13c.62-1.85 2.35-3.23 4.39-3.23z" fill="#EA4335"/>
                                </svg>
                            </button>
                            <button class="social-btn flex items-center justify-center py-3 rounded-xl" title="Sign up with GitHub">
                                <i data-lucide="github" class="w-5 h-5 text-slate-700 dark:text-white"></i>
                            </button>
                            <button class="social-btn flex items-center justify-center py-3 rounded-xl" title="Sign up with LinkedIn">
                                <i data-lucide="linkedin" class="w-5 h-5 text-[#0077b5]"></i>
                            </button>
                        </div>

                        <!-- Sign In Link -->
                        <div class="text-center mt-8 pt-6 border-t border-slate-200 dark:border-white/10">
                            <p class="text-sm text-secondary">
                                Already have an account? 
                                <a href="login.php" class="font-semibold text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 transition-colors inline-flex items-center gap-1 group">
                                    Sign In 
                                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </p>
                        </div>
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
        
        // Check saved theme or default to dark
        const currentTheme = localStorage.getItem('theme') || 'dark';
        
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

        // Password Strength Indicator
        const passwordStrength = document.getElementById('password-strength');
        const strengthBars = passwordStrength.querySelectorAll('div');
        const passwordHint = document.getElementById('password-hint');

        passwordInput.addEventListener('input', (e) => {
            const value = e.target.value;
            let strength = 0;
            
            if (value.length >= 8) strength++;
            if (value.match(/[a-z]/) && value.match(/[A-Z]/)) strength++;
            if (value.match(/[0-9]/)) strength++;
            if (value.match(/[^a-zA-Z0-9]/)) strength++;

            const colors = ['bg-slate-200', 'bg-red-500', 'bg-yellow-500', 'bg-blue-500', 'bg-green-500'];
            const darkColors = ['dark:bg-gray-700', 'dark:bg-red-500', 'dark:bg-yellow-500', 'dark:bg-blue-500', 'dark:bg-green-500'];
            
            strengthBars.forEach((bar, index) => {
                if (index < strength) {
                    bar.className = `flex-1 h-1 rounded-full ${colors[strength]} ${darkColors[strength]} transition-colors duration-300`;
                } else {
                    bar.className = 'flex-1 h-1 rounded-full bg-slate-200 dark:bg-gray-700 transition-colors duration-300';
                }
            });

            const hints = [
                'Use 8+ characters with letters, numbers & symbols',
                'Too weak - add more characters',
                'Fair - add uppercase letters',
                'Good - add special characters',
                'Strong password!'
            ];
            passwordHint.textContent = hints[strength];
            
            const hintColors = ['text-muted', 'text-red-500', 'text-yellow-600', 'text-blue-600', 'text-green-600'];
            const darkHintColors = ['dark:text-muted', 'dark:text-red-400', 'dark:text-yellow-400', 'dark:text-blue-400', 'dark:text-green-400'];
            passwordHint.className = `text-xs mt-1 ${hintColors[strength]} ${darkHintColors[strength]}`;
        });

        // Form Submission Animation
        const form = document.getElementById('signup-form');
        form.addEventListener('submit', (e) => {
            const button = form.querySelector('button[type="submit"]');
            button.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Creating Account...';
            button.disabled = true;
            lucide.createIcons();
        });
    </script>
</body>
</html>