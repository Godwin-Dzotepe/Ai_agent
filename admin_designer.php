<?php
require_once 'db_connect.php';

// Admin check
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch API Key from settings
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'gemini_api_key'");
$stmt->execute();
$api_key_row = $stmt->fetch();
$gemini_api_key = $api_key_row ? $api_key_row['setting_value'] : '';

// ... rest of PHP handler ...
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['publish_template'])) {
    $name = $_POST['template_name'];
    $css = $_POST['css_content'] ?? '';
    $nav = $_POST['nav_html'] ?? '';
    $hero = $_POST['hero_html'] ?? '';
    $services = $_POST['services_html'] ?? '';
    $footer = $_POST['footer_html'] ?? '';
    $preview_image = $_POST['preview_image'] ?? '';

    try {
        $stmt = $pdo->prepare("INSERT INTO templates (name, category, badge, price, preview_class, css_content, nav_html, hero_html, services_html, footer_html, is_db_driven) 
                               VALUES (?, 'custom', 'AI', 'Pro', ?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([$name, $preview_image, $css, $nav, $hero, $services, $footer]);
        
        echo json_encode(['status' => 'success', 'message' => 'Template saved to database!']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Template Builder - PortfoliAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0a0a0f;
            color: #e2e8f0;
            overflow: hidden;
            transition: background-color 0.5s ease, color 0.5s ease;
        }
        
        body.light-mode {
            background-color: #f8fafc;
            color: #1e293b;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Space Grotesk', sans-serif;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(99, 102, 241, 0.3);
            border-radius: 3px;
        }

        /* Glass Effect */
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        body.light-mode .glass {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        /* Builder Canvas - WordPress Style */
        .builder-canvas {
            background-image: 
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 20px 20px;
            background-color: #0f0f1a;
        }
        
        body.light-mode .builder-canvas {
            background-image: 
                linear-gradient(rgba(0,0,0,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,0,0,0.03) 1px, transparent 1px);
            background-color: #f1f5f9;
        }

        /* Block Editor Styles - WordPress Gutenberg-like */
        .wp-block {
            position: relative;
            margin-bottom: 0;
            transition: all 0.2s ease;
        }
        
        .wp-block:hover {
            box-shadow: inset 0 0 0 1px rgba(99, 102, 241, 0.5);
        }
        
        .wp-block.is-selected {
            box-shadow: inset 0 0 0 2px #6366f1;
            z-index: 10;
        }
        
        .wp-block.is-hovered {
            box-shadow: inset 0 0 0 1px rgba(99, 102, 241, 0.3);
        }

        /* Block Toolbar - WordPress Style */
        .block-toolbar {
            position: absolute;
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
            background: #1e1e2e;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 4px;
            display: none;
            align-items: center;
            padding: 4px;
            gap: 2px;
            z-index: 100;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            white-space: nowrap;
        }
        
        body.light-mode .block-toolbar {
            background: #ffffff;
            border-color: rgba(0,0,0,0.1);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .wp-block:hover .block-toolbar,
        .wp-block.is-selected .block-toolbar {
            display: flex;
        }

        .toolbar-btn {
            padding: 6px 8px;
            border-radius: 3px;
            color: #94a3b8;
            transition: all 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .toolbar-btn:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        
        body.light-mode .toolbar-btn:hover {
            background: rgba(0,0,0,0.05);
            color: #1e293b;
        }

        /* Inserter Button */
        .block-inserter {
            position: absolute;
            left: 50%;
            bottom: -16px;
            transform: translateX(-50%);
            width: 24px;
            height: 24px;
            background: #6366f1;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            z-index: 20;
            transition: transform 0.2s;
        }
        
        .block-inserter:hover {
            transform: translateX(-50%) scale(1.2);
        }
        
        .wp-block:hover .block-inserter {
            display: flex;
        }

        /* Sidebar Blocks */
        .sidebar-block-item {
            cursor: grab;
            transition: all 0.2s;
        }
        
        .sidebar-block-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.2);
            border-color: #6366f1;
        }
        
        .sidebar-block-item:active {
            cursor: grabbing;
        }

        /* Sortable Ghost */
        .sortable-ghost {
            opacity: 0.4;
            background: rgba(99, 102, 241, 0.1);
            border: 2px dashed #6366f1;
        }

        /* Code Editor */
        .code-editor-container {
            font-family: 'Fira Code', monospace;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .code-editor {
            width: 100%;
            min-height: 600px;
            background: #1e1e2e;
            color: #e2e8f0;
            border: none;
            padding: 20px;
            resize: none;
            outline: none;
            tab-size: 2;
        }
        
        body.light-mode .code-editor {
            background: #1e293b;
            color: #f8fafc;
        }

        /* Syntax Highlight Simulation */
        .code-tag { color: #ff79c6; }
        .code-attr { color: #50fa7b; }
        .code-string { color: #f1fa8c; }
        .code-content { color: #f8f8f2; }

        /* Device Preview Frames */
        .device-frame {
            transition: all 0.3s ease;
            margin: 0 auto;
            background: white;
            min-height: 800px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        .device-desktop { width: 100%; max-width: 1200px; }
        .device-tablet { width: 768px; }
        .device-mobile { width: 375px; }

        /* AI Chat Interface */
        .ai-chat-bubble {
            max-width: 80%;
            padding: 12px 16px;
            border-radius: 16px;
            margin-bottom: 12px;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .ai-chat-user {
            background: #6366f1;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }
        
        .ai-chat-ai {
            background: rgba(255,255,255,0.1);
            color: #e2e8f0;
            margin-right: auto;
            border-bottom-left-radius: 4px;
        }
        
        body.light-mode .ai-chat-ai {
            background: #e2e8f0;
            color: #1e293b;
        }

        /* Loading Animation */
        .ai-typing {
            display: flex;
            gap: 4px;
            padding: 16px;
        }
        
        .ai-typing span {
            width: 8px;
            height: 8px;
            background: #6366f1;
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out both;
        }
        
        .ai-typing span:nth-child(1) { animation-delay: -0.32s; }
        .ai-typing span:nth-child(2) { animation-delay: -0.16s; }
        
        @keyframes typing {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        /* Tabs */
        .editor-tab {
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 500;
            color: #94a3b8;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
            cursor: pointer;
        }
        
        .editor-tab.active {
            color: #6366f1;
            border-bottom-color: #6366f1;
        }
        
        body.light-mode .editor-tab.active {
            color: #4338ca;
            border-bottom-color: #4338ca;
        }

        /* Theme Toggle */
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

        /* Color Picker */
        .color-picker-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            width: 32px;
            height: 32px;
        }
        
        .color-picker-wrapper input[type="color"] {
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            cursor: pointer;
            border: none;
        }

        /* Range Slider */
        input[type="range"] {
            -webkit-appearance: none;
            appearance: none;
            background: transparent;
            cursor: pointer;
        }
        
        input[type="range"]::-webkit-slider-track {
            background: rgba(255,255,255,0.1);
            height: 4px;
            border-radius: 2px;
        }
        
        body.light-mode input[type="range"]::-webkit-slider-track {
            background: rgba(0,0,0,0.1);
        }
        
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            background: #6366f1;
            height: 16px;
            width: 16px;
            border-radius: 50%;
            margin-top: -6px;
        }

        /* Adaptive Colors */
        body.light-mode .text-adaptive { color: #1e293b; }
        body.light-mode .text-adaptive-secondary { color: #64748b; }
        body.light-mode .border-adaptive { border-color: rgba(0,0,0,0.1); }
        body.light-mode .bg-adaptive { background-color: rgba(255,255,255,0.7); }
        
        body:not(.light-mode) .text-adaptive { color: #ffffff; }
        body:not(.light-mode) .text-adaptive-secondary { color: #94a3b8; }
        body:not(.light-mode) .border-adaptive { border-color: rgba(255,255,255,0.1); }
        body:not(.light-mode) .bg-adaptive { background-color: rgba(255,255,255,0.03); }

        /* Modal */
        .modal-backdrop {
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(4px);
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #10b981;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body class="h-screen flex flex-col">

    <!-- Top Navigation -->
    <header class="h-16 glass border-b border-white/10 flex items-center justify-between px-6 z-50 flex-shrink-0">
        <div class="flex items-center space-x-4">
            <a href="admin_dashboard.php" class="flex items-center space-x-2 text-gray-400 hover:text-white transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div class="h-6 w-px bg-white/10"></div>
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-blue-600 rounded-lg flex items-center justify-center">
                    <i data-lucide="layout-template" class="w-4 h-4 text-white"></i>
                </div>
                <span class="font-bold text-lg">Template Builder</span>
            </div>
            <div class="h-6 w-px bg-white/10 mx-4"></div>
            
            <!-- Editor Mode Tabs -->
            <div class="flex">
                <button onclick="setEditorMode('visual')" id="tab-visual" class="editor-tab active flex items-center space-x-2">
                    <i data-lucide="layout" class="w-4 h-4"></i>
                    <span>Visual</span>
                </button>
                <button onclick="setEditorMode('code')" id="tab-code" class="editor-tab flex items-center space-x-2">
                    <i data-lucide="code-2" class="w-4 h-4"></i>
                    <span>Code</span>
                </button>
                <button onclick="setEditorMode('ai')" id="tab-ai" class="editor-tab flex items-center space-x-2">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    <span>AI Assist</span>
                </button>
            </div>
        </div>

        <div class="flex items-center space-x-4">
            <!-- Template Name Input -->
            <input type="text" id="template-name" placeholder="Untitled Template" 
                class="bg-black/20 border border-white/10 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-purple-500 w-48">
            
            <!-- Theme Toggle -->
            <button id="theme-toggle" class="theme-toggle" aria-label="Toggle theme">
                <div class="theme-toggle-slider">
                    <i data-lucide="moon" class="theme-icon dark-icon"></i>
                    <i data-lucide="sun" class="theme-icon light-icon hidden"></i>
                </div>
            </button>

            <!-- Device Preview -->
            <div class="flex items-center bg-black/20 rounded-lg p-1 space-x-1">
                <button onclick="setDevice('desktop')" id="device-desktop" class="p-2 rounded-md bg-white/10 text-white transition-all">
                    <i data-lucide="monitor" class="w-4 h-4"></i>
                </button>
                <button onclick="setDevice('tablet')" id="device-tablet" class="p-2 rounded-md text-gray-400 hover:text-white transition-all">
                    <i data-lucide="tablet" class="w-4 h-4"></i>
                </button>
                <button onclick="setDevice('mobile')" id="device-mobile" class="p-2 rounded-md text-gray-400 hover:text-white transition-all">
                    <i data-lucide="smartphone" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="h-6 w-px bg-white/10"></div>

            <button onclick="previewTemplate()" class="text-gray-300 hover:text-white transition-colors px-3 py-2 rounded-lg hover:bg-white/5 text-sm font-medium">
                Preview
            </button>
            
            <button onclick="saveTemplate()" class="bg-white text-black hover:bg-gray-100 px-5 py-2 rounded-lg font-bold text-sm transition-all transform hover:scale-105 flex items-center space-x-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Publish</span>
            </button>
        </div>
    </header>

    <!-- Main Content Area -->
    <div class="flex-1 flex overflow-hidden relative">
        
        <!-- Left Sidebar - Available Blocks (Visual Mode) -->
        <aside id="blocks-sidebar" class="w-80 glass border-r border-white/10 flex flex-col z-40 transition-all duration-300">
            <div class="p-4 border-b border-white/10">
                <h2 class="font-bold text-sm uppercase tracking-wider text-gray-400 mb-1">Blocks</h2>
                <p class="text-xs text-gray-500">Drag to canvas or click to insert</p>
            </div>
            
            <div class="flex-1 overflow-y-auto p-4 space-y-6">
                <!-- Common Blocks -->
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center">
                        <i data-lucide="layers" class="w-3 h-3 mr-1"></i>
                        Common
                    </h3>
                    <div id="common-blocks" class="space-y-2">
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="heading">
                            <i data-lucide="type" class="w-5 h-5 text-purple-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Heading</span>
                                <span class="text-xs text-gray-500">Section titles and headers</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="paragraph">
                            <i data-lucide="align-left" class="w-5 h-5 text-blue-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Paragraph</span>
                                <span class="text-xs text-gray-500">Text content blocks</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="image">
                            <i data-lucide="image" class="w-5 h-5 text-green-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Image</span>
                                <span class="text-xs text-gray-500">Photos and graphics</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="button">
                            <i data-lucide="mouse-pointer-2" class="w-5 h-5 text-pink-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Button</span>
                                <span class="text-xs text-gray-500">Call-to-action buttons</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Layout Blocks -->
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center">
                        <i data-lucide="layout-grid" class="w-3 h-3 mr-1"></i>
                        Layout
                    </h3>
                    <div id="layout-blocks" class="space-y-2">
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="container">
                            <i data-lucide="square" class="w-5 h-5 text-gray-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Container</span>
                                <span class="text-xs text-gray-500">Wrapper for content</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="columns">
                            <i data-lucide="columns" class="w-5 h-5 text-gray-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Columns</span>
                                <span class="text-xs text-gray-500">Multi-column layout</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="spacer">
                            <i data-lucide="minus" class="w-5 h-5 text-gray-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Spacer</span>
                                <span class="text-xs text-gray-500">Add vertical space</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="divider">
                            <i data-lucide="separator-horizontal" class="w-5 h-5 text-gray-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Divider</span>
                                <span class="text-xs text-gray-500">Horizontal line separator</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Blocks -->
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center">
                        <i data-lucide="briefcase" class="w-3 h-3 mr-1"></i>
                        Portfolio
                    </h3>
                    <div id="portfolio-blocks" class="space-y-2">
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="hero">
                            <i data-lucide="user" class="w-5 h-5 text-yellow-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Hero Section</span>
                                <span class="text-xs text-gray-500">Profile header with image</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="skills">
                            <i data-lucide="zap" class="w-5 h-5 text-orange-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Skills</span>
                                <span class="text-xs text-gray-500">Skills showcase grid</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="experience">
                            <i data-lucide="trending-up" class="w-5 h-5 text-cyan-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Experience</span>
                                <span class="text-xs text-gray-500">Work history timeline</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="projects">
                            <i data-lucide="folder" class="w-5 h-5 text-indigo-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Projects</span>
                                <span class="text-xs text-gray-500">Project gallery grid</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="contact">
                            <i data-lucide="mail" class="w-5 h-5 text-teal-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Contact</span>
                                <span class="text-xs text-gray-500">Contact form section</span>
                            </div>
                        </div>
                        <div class="sidebar-block-item glass p-3 rounded-lg cursor-grab flex items-center space-x-3 hover:border-purple-500/50" data-block="social">
                            <i data-lucide="share-2" class="w-5 h-5 text-red-400"></i>
                            <div>
                                <span class="text-sm font-medium block">Social Links</span>
                                <span class="text-xs text-gray-500">Social media buttons</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pre-built Templates -->
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center">
                        <i data-lucide="copy" class="w-3 h-3 mr-1"></i>
                        Templates
                    </h3>
                    <div class="grid grid-cols-2 gap-2">
                        <button onclick="loadTemplate('minimal')" class="glass p-2 rounded-lg hover:border-purple-500/50 transition-all text-left">
                            <div class="aspect-[4/3] bg-gradient-to-br from-gray-700 to-gray-800 rounded mb-2"></div>
                            <span class="text-xs font-medium">Minimal</span>
                        </button>
                        <button onclick="loadTemplate('creative')" class="glass p-2 rounded-lg hover:border-purple-500/50 transition-all text-left">
                            <div class="aspect-[4/3] bg-gradient-to-br from-purple-900 to-blue-900 rounded mb-2"></div>
                            <span class="text-xs font-medium">Creative</span>
                        </button>
                        <button onclick="loadTemplate('professional')" class="glass p-2 rounded-lg hover:border-purple-500/50 transition-all text-left">
                            <div class="aspect-[4/3] bg-gradient-to-br from-slate-700 to-slate-800 rounded mb-2"></div>
                            <span class="text-xs font-medium">Professional</span>
                        </button>
                        <button onclick="loadTemplate('modern')" class="glass p-2 rounded-lg hover:border-purple-500/50 transition-all text-left">
                            <div class="aspect-[4/3] bg-gradient-to-br from-indigo-900 to-purple-900 rounded mb-2"></div>
                            <span class="text-xs font-medium">Modern</span>
                        </button>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Center - Editor Canvas -->
        <main class="flex-1 builder-canvas overflow-y-auto relative" id="main-canvas">
            
            <!-- Visual Editor -->
            <div id="visual-editor" class="min-h-full p-8 flex items-start justify-center">
                <div id="editor-canvas" class="device-frame device-desktop rounded-lg overflow-hidden relative transition-all duration-300 bg-white">
                    <!-- Empty State -->
                    <div id="empty-state" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 bg-gray-50 dark:bg-gray-900">
                        <div class="w-20 h-20 rounded-full bg-gray-200 dark:bg-gray-800 flex items-center justify-center mb-4">
                            <i data-lucide="plus-circle" class="w-10 h-10"></i>
                        </div>
                        <p class="text-lg font-medium mb-2 text-gray-600 dark:text-gray-300">Start Building Your Template</p>
                        <p class="text-sm text-gray-500 mb-6">Drag blocks from the sidebar or use AI to generate</p>
                        <button onclick="setEditorMode('ai')" class="bg-purple-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-purple-700 transition-all flex items-center space-x-2">
                            <i data-lucide="sparkles" class="w-5 h-5"></i>
                            <span>Generate with AI</span>
                        </button>
                    </div>
                    
                    <!-- Blocks Container (Sortable) -->
                    <div id="blocks-container" class="relative min-h-[200px]">
                        <!-- Blocks will be inserted here -->
                    </div>
                </div>
            </div>

            <!-- Code Editor (Hidden by default) -->
            <div id="code-editor" class="hidden h-full flex flex-col">
                <div class="flex items-center justify-between px-6 py-3 bg-black/20 border-b border-white/10">
                    <div class="flex items-center space-x-4">
                        <span class="text-sm font-medium text-gray-400">template.html</span>
                        <span class="text-xs text-gray-500">Last saved: Just now</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button onclick="formatCode()" class="text-xs text-gray-400 hover:text-white px-3 py-1.5 rounded hover:bg-white/5 transition-colors flex items-center space-x-1">
                            <i data-lucide="align-left" class="w-3 h-3"></i>
                            <span>Format</span>
                        </button>
                        <button onclick="applyCodeChanges()" class="bg-purple-600 text-white text-xs px-4 py-1.5 rounded hover:bg-purple-700 transition-colors flex items-center space-x-1">
                            <i data-lucide="check" class="w-3 h-3"></i>
                            <span>Apply Changes</span>
                        </button>
                    </div>
                </div>
                <div class="flex-1 relative code-editor-container">
                    <textarea id="code-textarea" class="code-editor" spellcheck="false" placeholder="<!-- Start writing your HTML here -->"><!-- Your template HTML will appear here -->
<!-- Switch to Visual mode to use drag-and-drop --></textarea>
                </div>
            </div>

            <!-- AI Assist Panel (Hidden by default) -->
            <div id="ai-panel" class="hidden h-full flex">
                <!-- AI Chat Sidebar -->
                <div class="w-96 glass border-r border-white/10 flex flex-col">
                    <div class="p-4 border-b border-white/10">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                                <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-bold">AI Builder</h3>
                                <p class="text-xs text-gray-400">Powered by Gemini</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Chat Messages -->
                    <div id="ai-chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4">
                        <div class="ai-chat-bubble ai-chat-ai">
                            <p>Hi! I'm your AI assistant. I can help you build portfolio templates. Describe what you need, or choose a preset below.</p>
                        </div>
                    </div>
                    
                    <!-- AI Input -->
                    <div class="p-4 border-t border-white/10">
                        <div class="space-y-3 mb-4">
                            <button onclick="setAIPreset('developer')" class="w-full glass p-2 rounded-lg text-left text-sm hover:border-purple-500/50 transition-all flex items-center space-x-2">
                                <i data-lucide="code" class="w-4 h-4 text-blue-400"></i>
                                <span>Developer Portfolio</span>
                            </button>
                            <button onclick="setAIPreset('designer')" class="w-full glass p-2 rounded-lg text-left text-sm hover:border-purple-500/50 transition-all flex items-center space-x-2">
                                <i data-lucide="palette" class="w-4 h-4 text-pink-400"></i>
                                <span>Designer Portfolio</span>
                            </button>
                            <button onclick="setAIPreset('marketer')" class="w-full glass p-2 rounded-lg text-left text-sm hover:border-purple-500/50 transition-all flex items-center space-x-2">
                                <i data-lucide="trending-up" class="w-4 h-4 text-green-400"></i>
                                <span>Marketer Portfolio</span>
                            </button>
                        </div>
                        <div class="relative">
                            <textarea id="ai-input" rows="2" class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-3 pr-12 text-sm focus:outline-none focus:border-purple-500 resize-none" placeholder="Describe your template..."></textarea>
                            <button onclick="sendAIMessage()" class="absolute right-2 bottom-2 p-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- AI Preview Canvas -->
                <div class="flex-1 builder-canvas overflow-y-auto p-8">
                    <div id="ai-preview-canvas" class="device-frame device-desktop rounded-lg overflow-hidden relative transition-all duration-300 bg-white min-h-[600px]">
                        <div class="absolute inset-0 flex items-center justify-center text-gray-400">
                            <div class="text-center">
                                <i data-lucide="sparkles" class="w-16 h-16 mx-auto mb-4 text-purple-500/50"></i>
                                <p class="text-lg font-medium mb-2">AI Preview</p>
                                <p class="text-sm text-gray-500">Generated templates will appear here</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Right Sidebar - Block Properties (Visual Mode) -->
        <aside id="properties-sidebar" class="w-80 glass border-l border-white/10 flex flex-col z-40">
            <div class="p-4 border-b border-white/10">
                <h2 class="font-bold text-sm uppercase tracking-wider text-gray-400 mb-1">Block Settings</h2>
                <p class="text-xs text-gray-500">Customize selected block</p>
            </div>
            
            <div id="properties-content" class="flex-1 overflow-y-auto p-4 space-y-6">
                <!-- No Selection State -->
                <div id="no-selection" class="text-center py-12 text-gray-500">
                    <i data-lucide="mouse-pointer-click" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
                    <p class="text-sm">Click on a block in the canvas to edit its properties</p>
                </div>

                <!-- Block Properties Form -->
                <div id="block-properties" class="hidden space-y-6">
                    
                    <!-- Content Section -->
                    <div class="space-y-3">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Content</h3>
                        <div>
                            <label class="text-xs text-gray-400 mb-1.5 block">Text</label>
                            <textarea id="prop-content" rows="3" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-500 transition-colors"></textarea>
                        </div>
                        <div id="prop-url-wrapper">
                            <label class="text-xs text-gray-400 mb-1.5 block">URL / Link</label>
                            <input type="text" id="prop-url" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-500 transition-colors" placeholder="https://...">
                        </div>
                    </div>

                    <!-- Style Section -->
                    <div class="space-y-3">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Style</h3>
                        
                        <!-- Colors -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs text-gray-400 mb-1.5 block">Background</label>
                                <div class="flex items-center space-x-2">
                                    <div class="color-picker-wrapper">
                                        <input type="color" id="prop-bg-color" value="#ffffff">
                                    </div>
                                    <input type="text" id="prop-bg-color-text" value="#ffffff" class="flex-1 bg-black/20 border border-white/10 rounded px-2 py-1 text-xs">
                                </div>
                            </div>
                            <div>
                                <label class="text-xs text-gray-400 mb-1.5 block">Text Color</label>
                                <div class="flex items-center space-x-2">
                                    <div class="color-picker-wrapper">
                                        <input type="color" id="prop-text-color" value="#000000">
                                    </div>
                                    <input type="text" id="prop-text-color-text" value="#000000" class="flex-1 bg-black/20 border border-white/10 rounded px-2 py-1 text-xs">
                                </div>
                            </div>
                        </div>

                        <!-- Typography -->
                        <div>
                            <label class="text-xs text-gray-400 mb-1.5 block">Font Size <span id="font-size-display" class="text-gray-500 ml-1">(16px)</span></label>
                            <input type="range" id="prop-font-size" min="12" max="72" value="16" class="w-full">
                        </div>

                        <div>
                            <label class="text-xs text-gray-400 mb-1.5 block">Font Weight</label>
                            <select id="prop-font-weight" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-purple-500">
                                <option value="300">Light (300)</option>
                                <option value="400">Regular (400)</option>
                                <option value="500">Medium (500)</option>
                                <option value="600">Semibold (600)</option>
                                <option value="700">Bold (700)</option>
                                <option value="800">Extra Bold (800)</option>
                            </select>
                        </div>

                        <!-- Alignment -->
                        <div>
                            <label class="text-xs text-gray-400 mb-1.5 block">Text Align</label>
                            <div class="flex bg-black/20 rounded-lg p-1">
                                <button onclick="setAlignment('left')" class="flex-1 py-2 rounded hover:bg-white/10 transition-colors" id="btn-align-left">
                                    <i data-lucide="align-left" class="w-4 h-4 mx-auto"></i>
                                </button>
                                <button onclick="setAlignment('center')" class="flex-1 py-2 rounded hover:bg-white/10 transition-colors" id="btn-align-center">
                                    <i data-lucide="align-center" class="w-4 h-4 mx-auto"></i>
                                </button>
                                <button onclick="setAlignment('right')" class="flex-1 py-2 rounded hover:bg-white/10 transition-colors" id="btn-align-right">
                                    <i data-lucide="align-right" class="w-4 h-4 mx-auto"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Spacing Section -->
                    <div class="space-y-3">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Spacing</h3>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs text-gray-400 mb-1.5 block">Padding Top</label>
                                <input type="number" id="prop-padding-top" value="16" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="text-xs text-gray-400 mb-1.5 block">Padding Bottom</label>
                                <input type="number" id="prop-padding-bottom" value="16" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="text-xs text-gray-400 mb-1.5 block">Padding Left</label>
                                <input type="number" id="prop-padding-left" value="24" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="text-xs text-gray-400 mb-1.5 block">Padding Right</label>
                                <input type="number" id="prop-padding-right" value="24" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="text-xs text-gray-400 mb-1.5 block">Margin Bottom</label>
                            <input type="number" id="prop-margin-bottom" value="0" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>

                    <!-- Advanced Section -->
                    <div class="space-y-3">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Advanced</h3>
                        <div>
                            <label class="text-xs text-gray-400 mb-1.5 block">Border Radius</label>
                            <input type="range" id="prop-border-radius" min="0" max="50" value="0" class="w-full">
                        </div>
                        <div>
                            <label class="text-xs text-gray-400 mb-1.5 block">Custom CSS Class</label>
                            <input type="text" id="prop-class" class="w-full bg-black/20 border border-white/10 rounded-lg px-3 py-2 text-sm" placeholder="e.g., my-custom-class">
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="pt-4 border-t border-white/10">
                        <button onclick="deleteSelectedBlock()" class="w-full bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 rounded-lg py-2.5 text-sm font-medium transition-all flex items-center justify-center space-x-2">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                            <span>Remove Block</span>
                        </button>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Preview Modal -->
    <div id="preview-modal" class="fixed inset-0 z-[100] hidden flex-col modal-backdrop">
        <div class="h-16 glass border-b border-white/10 flex items-center justify-between px-6 flex-shrink-0">
            <div class="flex items-center space-x-4">
                <h3 class="font-bold">Live Preview</h3>
                <span class="text-sm text-gray-400">This is how your template will appear to users</span>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="copyPreviewLink()" class="text-sm text-gray-400 hover:text-white px-3 py-2 rounded-lg hover:bg-white/5 transition-colors flex items-center space-x-2">
                    <i data-lucide="link" class="w-4 h-4"></i>
                    <span>Copy Link</span>
                </button>
                <button onclick="closePreview()" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center space-x-2">
                    <i data-lucide="x" class="w-4 h-4"></i>
                    <span>Close Preview</span>
                </button>
            </div>
        </div>
        <div class="flex-1 overflow-auto p-8 flex items-start justify-center bg-black/50">
            <div id="preview-frame" class="bg-white w-full max-w-5xl min-h-[800px] rounded-lg shadow-2xl overflow-hidden">
                <!-- Preview content -->
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast">
        <span id="toast-message">Action completed successfully</span>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // API Configuration
        const GEMINI_API_KEY = '<?php echo $gemini_api_key; ?>';
        const GEMINI_API_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent';

        // Global State
        let selectedBlock = null;
        let blockCounter = 0;
        let currentDevice = 'desktop';
        let currentMode = 'visual';
        let sortableInstance = null;

        // Theme Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        
        const savedTheme = localStorage.getItem('theme') || 'dark';
        if (savedTheme === 'light') enableLightMode();
        
        themeToggle.addEventListener('click', () => {
            if (body.classList.contains('light-mode')) {
                body.classList.remove('light-mode');
                localStorage.setItem('theme', 'dark');
                document.querySelector('.dark-icon').classList.remove('hidden');
                document.querySelector('.light-icon').classList.add('hidden');
            } else {
                body.classList.add('light-mode');
                localStorage.setItem('theme', 'light');
                document.querySelector('.dark-icon').classList.add('hidden');
                document.querySelector('.light-icon').classList.remove('hidden');
            }
        });

        function enableLightMode() {
            body.classList.add('light-mode');
            document.querySelector('.dark-icon').classList.add('hidden');
            document.querySelector('.light-icon').classList.remove('hidden');
        }

        // Initialize Sortable (WordPress-like drag and drop)
        function initSortable() {
            const container = document.getElementById('blocks-container');
            
            sortableInstance = new Sortable(container, {
                animation: 150,
                handle: '.block-drag-handle',
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                onEnd: function(evt) {
                    // Block reordered
                    showToast('Block moved');
                }
            });
        }

        // Initialize on load
        initSortable();

        // Make sidebar items draggable to canvas
        const sidebarBlocks = document.querySelectorAll('.sidebar-block-item');
        sidebarBlocks.forEach(block => {
            block.addEventListener('click', () => {
                const blockType = block.dataset.block;
                insertBlock(blockType);
            });
        });

        // Insert Block Function
        function insertBlock(type, content = '') {
            const container = document.getElementById('blocks-container');
            const emptyState = document.getElementById('empty-state');
            
            if (emptyState) {
                emptyState.style.display = 'none';
            }
            
            blockCounter++;
            
            const blockEl = document.createElement('div');
            blockEl.className = 'wp-block';
            blockEl.dataset.id = blockCounter;
            blockEl.dataset.type = type;
            
            // Block Toolbar (WordPress style)
            const toolbar = document.createElement('div');
            toolbar.className = 'block-toolbar';
            toolbar.innerHTML = `
                <div class="flex items-center px-2 border-r border-white/10 mr-1">
                    <span class="text-xs font-medium text-gray-400 capitalize">${type}</span>
                </div>
                <button class="toolbar-btn block-drag-handle" title="Drag">
                    <i data-lucide="grip-vertical" class="w-4 h-4"></i>
                </button>
                <button class="toolbar-btn" onclick="moveBlockUp(${blockCounter})" title="Move Up">
                    <i data-lucide="arrow-up" class="w-4 h-4"></i>
                </button>
                <button class="toolbar-btn" onclick="moveBlockDown(${blockCounter})" title="Move Down">
                    <i data-lucide="arrow-down" class="w-4 h-4"></i>
                </button>
                <button class="toolbar-btn" onclick="duplicateBlock(${blockCounter})" title="Duplicate">
                    <i data-lucide="copy" class="w-4 h-4"></i>
                </button>
                <div class="w-px h-4 bg-white/10 mx-1"></div>
                <button class="toolbar-btn text-red-400" onclick="deleteBlock(${blockCounter})" title="Delete">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            `;
            blockEl.appendChild(toolbar);
            
            // Block Inserter (appears on hover)
            const inserter = document.createElement('div');
            inserter.className = 'block-inserter';
            inserter.innerHTML = '<i data-lucide="plus" class="w-4 h-4"></i>';
            inserter.onclick = (e) => {
                e.stopPropagation();
                showBlockInserter(blockCounter);
            };
            blockEl.appendChild(inserter);
            
            // Block Content
            const contentDiv = document.createElement('div');
            contentDiv.className = 'block-content';
            contentDiv.innerHTML = generateBlockHTML(type, content);
            blockEl.appendChild(contentDiv);
            
            // Click to select
            blockEl.addEventListener('click', (e) => {
                if (!e.target.closest('.block-toolbar') && !e.target.closest('.block-inserter')) {
                    selectBlock(blockCounter);
                }
            });
            
            container.appendChild(blockEl);
            lucide.createIcons();
            
            // Auto-select new block
            selectBlock(blockCounter);
            
            // Scroll to block
            blockEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // Generate HTML for different block types
        function generateBlockHTML(type, customContent) {
            const contents = customContent || {};
            // Map common AI terms to our internal types
            if (type === 'text') type = 'paragraph';
            if (type === 'header') type = 'heading';
            
            switch(type) {
                case 'heading':
                    return `<h2 class="text-3xl font-bold text-gray-900" style="padding: 16px 24px;" contenteditable="true">${contents.text || 'Heading'}</h2>`;
                
                case 'paragraph':
                    return `<p class="text-gray-600 leading-relaxed" style="padding: 16px 24px;" contenteditable="true">${contents.text || 'Start typing your paragraph here...'}</p>`;
                
                case 'image':
                    return `
                        <div style="padding: 16px 24px;">
                            <div class="aspect-video bg-gray-200 rounded-lg flex items-center justify-center overflow-hidden relative group">
                                <img src="${contents.url || 'https://via.placeholder.com/800x450'}" alt="Image" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="hidden absolute inset-0 items-center justify-center bg-gray-100">
                                    <i data-lucide="image" class="w-12 h-12 text-gray-400"></i>
                                </div>
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <button class="bg-white text-black px-4 py-2 rounded-lg text-sm font-medium">Change Image</button>
                                </div>
                            </div>
                        </div>
                    `;
                
                case 'button':
                    return `
                        <div style="padding: 16px 24px;">
                            <a href="${contents.url || '#'}" class="inline-block bg-purple-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors" contenteditable="true">
                                ${contents.text || 'Click Me'}
                            </a>
                        </div>
                    `;
                
                case 'container':
                    return `<div class="bg-gray-50 min-h-[100px]" style="padding: 24px;" contenteditable="true">Container content...</div>`;
                
                case 'columns':
                    return `
                        <div style="padding: 16px 24px;">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-gray-50 p-4 rounded-lg min-h-[100px]" contenteditable="true">Column 1</div>
                                <div class="bg-gray-50 p-4 rounded-lg min-h-[100px]" contenteditable="true">Column 2</div>
                            </div>
                        </div>
                    `;
                
                case 'spacer':
                    return `<div style="height: 48px;"></div>`;
                
                case 'divider':
                    return `<div style="padding: 16px 24px;"><hr class="border-gray-200"></div>`;
                
                case 'hero':
                    return `
                        <div class="relative py-20 px-8 bg-gradient-to-br from-purple-600 to-blue-600 text-white">
                            <div class="max-w-4xl mx-auto text-center">
                                <img src="https://ui-avatars.com/api/?name=User&size=128&background=random" class="w-32 h-32 rounded-full mx-auto mb-6 border-4 border-white/20">
                                <h1 class="text-5xl font-bold mb-4" contenteditable="true">${contents.name || 'Your Name'}</h1>
                                <p class="text-xl opacity-90 mb-8" contenteditable="true">${contents.title || 'Professional Title'}</p>
                                <div class="flex justify-center gap-4">
                                    <a href="#" class="bg-white text-purple-600 px-6 py-3 rounded-lg font-medium hover:bg-gray-100 transition-colors">Contact Me</a>
                                    <a href="#" class="border-2 border-white/30 px-6 py-3 rounded-lg font-medium hover:bg-white/10 transition-colors">View Work</a>
                                </div>
                            </div>
                        </div>
                    `;
                
                case 'skills':
                    const skills = contents.skills || ['JavaScript', 'React', 'Node.js', 'Python', 'Design', 'Marketing'];
                    return `
                        <div class="py-16 px-8 bg-white">
                            <div class="max-w-4xl mx-auto">
                                <h3 class="text-3xl font-bold text-center mb-12 text-gray-900" contenteditable="true">Skills & Expertise</h3>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                    ${skills.map(skill => `
                                        <div class="bg-gray-50 p-4 rounded-xl text-center hover:shadow-md transition-shadow">
                                            <span class="font-semibold text-gray-900">${skill}</span>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        </div>
                    `;
                
                case 'experience':
                    const experiences = contents.experiences || [
                        { title: 'Senior Developer', company: 'Tech Corp', period: '2020 - Present', desc: 'Leading development team...' }
                    ];
                    return `
                        <div class="py-16 px-8 bg-gray-50">
                            <div class="max-w-4xl mx-auto">
                                <h3 class="text-3xl font-bold mb-12 text-gray-900" contenteditable="true">Work Experience</h3>
                                <div class="space-y-8">
                                    ${experiences.map(exp => `
                                        <div class="relative pl-8 border-l-2 border-purple-500">
                                            <div class="absolute -left-[9px] top-0 w-4 h-4 bg-purple-500 rounded-full"></div>
                                            <h4 class="text-xl font-bold text-gray-900" contenteditable="true">${exp.title}</h4>
                                            <p class="text-purple-600 font-medium" contenteditable="true">${exp.company} • ${exp.period}</p>
                                            <p class="text-gray-600 mt-2" contenteditable="true">${exp.desc}</p>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        </div>
                    `;
                
                case 'projects':
                    const projects = contents.projects || [
                        { title: 'Project One', desc: 'Description here...' },
                        { title: 'Project Two', desc: 'Description here...' }
                    ];
                    return `
                        <div class="py-16 px-8 bg-white">
                            <div class="max-w-6xl mx-auto">
                                <h3 class="text-3xl font-bold text-center mb-12 text-gray-900" contenteditable="true">Featured Projects</h3>
                                <div class="grid md:grid-cols-2 gap-8">
                                    ${projects.map(proj => `
                                        <div class="group bg-gray-50 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300">
                                            <div class="aspect-video bg-gray-200 relative overflow-hidden">
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                            </div>
                                            <div class="p-6">
                                                <h4 class="text-xl font-bold text-gray-900 mb-2" contenteditable="true">${proj.title}</h4>
                                                <p class="text-gray-600" contenteditable="true">${proj.desc}</p>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        </div>
                    `;
                
                case 'contact':
                    return `
                        <div class="py-16 px-8 bg-gray-900 text-white">
                            <div class="max-w-2xl mx-auto text-center">
                                <h3 class="text-3xl font-bold mb-4" contenteditable="true">Get In Touch</h3>
                                <p class="text-gray-400 mb-8" contenteditable="true">Have a project in mind? Let's talk.</p>
                                <form class="space-y-4 text-left">
                                    <div class="grid grid-cols-2 gap-4">
                                        <input type="text" placeholder="Name" class="w-full px-4 py-3 rounded-lg bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:border-purple-500">
                                        <input type="email" placeholder="Email" class="w-full px-4 py-3 rounded-lg bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:border-purple-500">
                                    </div>
                                    <textarea placeholder="Message" rows="4" class="w-full px-4 py-3 rounded-lg bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:border-purple-500"></textarea>
                                    <button type="button" class="w-full bg-purple-600 text-white py-3 rounded-lg font-medium hover:bg-purple-700 transition-colors">Send Message</button>
                                </form>
                            </div>
                        </div>
                    `;
                
                case 'social':
                    return `
                        <div class="py-8 px-8 bg-white">
                            <div class="flex justify-center space-x-4">
                                <a href="#" class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center hover:bg-purple-100 hover:text-purple-600 transition-colors">
                                    <i data-lucide="github" class="w-5 h-5"></i>
                                </a>
                                <a href="#" class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center hover:bg-blue-100 hover:text-blue-600 transition-colors">
                                    <i data-lucide="linkedin" class="w-5 h-5"></i>
                                </a>
                                <a href="#" class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center hover:bg-sky-100 hover:text-sky-600 transition-colors">
                                    <i data-lucide="twitter" class="w-5 h-5"></i>
                                </a>
                                <a href="#" class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center hover:bg-pink-100 hover:text-pink-600 transition-colors">
                                    <i data-lucide="instagram" class="w-5 h-5"></i>
                                </a>
                            </div>
                        </div>
                    `;
                
                default:
                    return `<div style="padding: 16px 24px;" contenteditable="true">Block content</div>`;
            }
        }

        // Block Selection
        function selectBlock(id) {
            // Deselect all
            document.querySelectorAll('.wp-block').forEach(b => b.classList.remove('is-selected'));
            
            // Select clicked
            const block = document.querySelector(`[data-id="${id}"]`);
            if (block) {
                block.classList.add('is-selected');
                selectedBlock = block;
                showProperties(block);
            }
        }

        // Show Properties
        function showProperties(block) {
            document.getElementById('no-selection').classList.add('hidden');
            document.getElementById('block-properties').classList.remove('hidden');
            
            const type = block.dataset.type;
            const contentEl = block.querySelector('[contenteditable="true"]');
            const targetEl = block.querySelector('.block-content > div') || block.querySelector('.block-content > *');
            const style = window.getComputedStyle(contentEl || targetEl);

            // Populate Text Content
            if (contentEl) {
                document.getElementById('prop-content').value = contentEl.innerText;
                document.getElementById('prop-content').parentElement.classList.remove('hidden');
            } else {
                document.getElementById('prop-content').parentElement.classList.add('hidden');
            }
            
            // Populate URL for images and buttons
            const urlWrapper = document.getElementById('prop-url-wrapper');
            const urlInput = document.getElementById('prop-url');
            if (type === 'image' || type === 'button') {
                urlWrapper.classList.remove('hidden');
                const img = block.querySelector('img');
                const link = block.querySelector('a');
                urlInput.value = img ? img.src : (link ? link.getAttribute('href') : '');
            } else {
                urlWrapper.classList.add('hidden');
            }

            // Populate Styles
            const rgbToHex = (rgb) => {
                if (!rgb || rgb === 'transparent' || rgb === 'rgba(0, 0, 0, 0)') return '#ffffff';
                const parts = rgb.match(/^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/);
                if (!parts) return '#ffffff';
                delete(parts[0]);
                for (let i = 1; i <= 3; ++i) {
                    parts[i] = parseInt(parts[i]).toString(16).padStart(2, '0');
                }
                return '#' + parts.join('');
            };

            document.getElementById('prop-bg-color').value = rgbToHex(style.backgroundColor);
            document.getElementById('prop-bg-color-text').value = rgbToHex(style.backgroundColor);
            document.getElementById('prop-text-color').value = rgbToHex(style.color);
            document.getElementById('prop-text-color-text').value = rgbToHex(style.color);
            
            const fontSize = parseInt(style.fontSize);
            document.getElementById('prop-font-size').value = fontSize;
            document.getElementById('font-size-display').textContent = `(${fontSize}px)`;
            document.getElementById('prop-font-weight').value = style.fontWeight;
            
            // Padding
            document.getElementById('prop-padding-top').value = parseInt(style.paddingTop) || 0;
            document.getElementById('prop-padding-bottom').value = parseInt(style.paddingBottom) || 0;
            document.getElementById('prop-padding-left').value = parseInt(style.paddingLeft) || 0;
            document.getElementById('prop-padding-right').value = parseInt(style.paddingRight) || 0;
            
            // Alignment
            setAlignmentState(style.textAlign);

            // Setup live updates
            setupPropertyListeners(block);
        }

        function setAlignmentState(align) {
            ['left', 'center', 'right'].forEach(a => {
                const btn = document.getElementById(`btn-align-${a}`);
                if (a === align || (a === 'left' && !align)) {
                    btn.classList.add('bg-white/20');
                } else {
                    btn.classList.remove('bg-white/20');
                }
            });
        }

        // Property Listeners
        function setupPropertyListeners(block) {
            const contentInput = document.getElementById('prop-content');
            contentInput.oninput = (e) => {
                const editable = block.querySelector('[contenteditable="true"]');
                if (editable) editable.innerText = e.target.value;
            };
            
            const fontSizeInput = document.getElementById('prop-font-size');
            fontSizeInput.oninput = (e) => {
                document.getElementById('font-size-display').textContent = `(${e.target.value}px)`;
                const editable = block.querySelector('[contenteditable="true"]');
                if (editable) editable.style.fontSize = e.target.value + 'px';
            };
            
            const bgColorInput = document.getElementById('prop-bg-color');
            const bgColorText = document.getElementById('prop-bg-color-text');
            bgColorInput.oninput = (e) => {
                bgColorText.value = e.target.value;
                const target = block.querySelector('.block-content > div') || block.querySelector('.block-content > *');
                if (target) target.style.backgroundColor = e.target.value;
            };
            bgColorText.oninput = (e) => {
                bgColorInput.value = e.target.value;
                const target = block.querySelector('.block-content > div') || block.querySelector('.block-content > *');
                if (target) target.style.backgroundColor = e.target.value;
            };
            
            const textColorInput = document.getElementById('prop-text-color');
            const textColorText = document.getElementById('prop-text-color-text');
            textColorInput.oninput = (e) => {
                textColorText.value = e.target.value;
                const editable = block.querySelector('[contenteditable="true"]');
                if (editable) editable.style.color = e.target.value;
            };
            textColorText.oninput = (e) => {
                textColorInput.value = e.target.value;
                const editable = block.querySelector('[contenteditable="true"]');
                if (editable) editable.style.color = e.target.value;
            };
            
            // Padding inputs
            ['top', 'bottom', 'left', 'right'].forEach(side => {
                const input = document.getElementById(`prop-padding-${side}`);
                input.oninput = (e) => {
                    const editable = block.querySelector('[contenteditable="true"]') || block.querySelector('.block-content > *');
                    if (editable) {
                        editable.style[`padding${side.charAt(0).toUpperCase() + side.slice(1)}`] = e.target.value + 'px';
                    }
                };
            });
        }

        function setAlignment(align) {
            if (selectedBlock) {
                const editable = selectedBlock.querySelector('[contenteditable="true"]');
                if (editable) {
                    editable.style.textAlign = align;
                    // Update button states
                    ['left', 'center', 'right'].forEach(a => {
                        const btn = document.getElementById(`btn-align-${a}`);
                        if (a === align) {
                            btn.classList.add('bg-white/20');
                        } else {
                            btn.classList.remove('bg-white/20');
                        }
                    });
                }
            }
        }

        // Block Actions
        function deleteBlock(id) {
            const block = document.querySelector(`[data-id="${id}"]`);
            if (block) {
                block.remove();
                deselectAll();
                
                const container = document.getElementById('blocks-container');
                if (container.children.length === 0) {
                    document.getElementById('empty-state').style.display = 'flex';
                }
                showToast('Block removed');
            }
        }

        function deleteSelectedBlock() {
            if (selectedBlock) {
                deleteBlock(selectedBlock.dataset.id);
            }
        }

        function duplicateBlock(id) {
            const block = document.querySelector(`[data-id="${id}"]`);
            if (block) {
                const clone = block.cloneNode(true);
                blockCounter++;
                clone.dataset.id = blockCounter;
                
                // Remove selected state from clone
                clone.classList.remove('is-selected');
                
                // Update toolbar IDs
                const toolbar = clone.querySelector('.block-toolbar');
                toolbar.innerHTML = toolbar.innerHTML.replace(/onclick="[^"]+"/g, (match) => {
                    return match.replace(/\d+/, blockCounter);
                });
                
                block.after(clone);
                lucide.createIcons();
                
                // Select the new block
                selectBlock(blockCounter);
                showToast('Block duplicated');
            }
        }

        function moveBlockUp(id) {
            const block = document.querySelector(`[data-id="${id}"]`);
            if (block && block.previousElementSibling) {
                block.parentNode.insertBefore(block, block.previousElementSibling);
                block.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        function moveBlockDown(id) {
            const block = document.querySelector(`[data-id="${id}"]`);
            if (block && block.nextElementSibling) {
                block.parentNode.insertBefore(block.nextElementSibling, block);
                block.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        function showBlockInserter(afterId) {
            // Show block picker modal or insert menu
            const types = ['heading', 'paragraph', 'image', 'button', 'spacer'];
            const type = types[Math.floor(Math.random() * types.length)]; // For demo, random or show picker
            insertBlock(type);
        }

        // Editor Mode Switching
        function setEditorMode(mode) {
            currentMode = mode;
            
            // Update tabs
            document.querySelectorAll('.editor-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(`tab-${mode}`).classList.add('active');
            
            // Hide all editors
            document.getElementById('visual-editor').classList.add('hidden');
            document.getElementById('code-editor').classList.add('hidden');
            document.getElementById('ai-panel').classList.add('hidden');
            document.getElementById('blocks-sidebar').classList.remove('hidden');
            document.getElementById('properties-sidebar').classList.remove('hidden');
            
            // Show selected
            switch(mode) {
                case 'visual':
                    document.getElementById('visual-editor').classList.remove('hidden');
                    break;
                case 'code':
                    document.getElementById('code-editor').classList.remove('hidden');
                    document.getElementById('blocks-sidebar').classList.add('hidden');
                    document.getElementById('properties-sidebar').classList.add('hidden');
                    updateCodeFromVisual();
                    break;
                case 'ai':
                    document.getElementById('ai-panel').classList.remove('hidden');
                    document.getElementById('blocks-sidebar').classList.add('hidden');
                    document.getElementById('properties-sidebar').classList.add('hidden');
                    break;
            }
        }

        // Code Editor Functions
        function updateCodeFromVisual() {
            const container = document.getElementById('blocks-container');
            const codeTextarea = document.getElementById('code-textarea');
            
            // Generate clean HTML from blocks
            let html = '<!-- PortfoliAI Template -->\n';
            html += '<div class="portfolio-template">\n';
            
            container.querySelectorAll('.wp-block').forEach(block => {
                const content = block.querySelector('.block-content');
                if (content) {
                    // Clone to remove editing attributes
                    const clone = content.cloneNode(true);
                    clone.querySelectorAll('[contenteditable]').forEach(el => {
                        el.removeAttribute('contenteditable');
                    });
                    html += '  ' + clone.innerHTML.trim() + '\n\n';
                }
            });
            
            html += '</div>';
            
            codeTextarea.value = html;
        }

        function applyCodeChanges() {
            const code = document.getElementById('code-textarea').value;
            const container = document.getElementById('blocks-container');
            
            // Parse HTML and create blocks (simplified)
            // In production, use a proper HTML parser
            container.innerHTML = '';
            document.getElementById('empty-state').style.display = 'none';
            
            // Create a single HTML block with the code
            blockCounter++;
            const blockEl = document.createElement('div');
            blockEl.className = 'wp-block is-selected';
            blockEl.dataset.id = blockCounter;
            blockEl.dataset.type = 'html';
            
            blockEl.innerHTML = `
                <div class="block-toolbar">
                    <span class="text-xs text-gray-400 px-2">HTML Block</span>
                    <button class="toolbar-btn text-red-400" onclick="deleteBlock(${blockCounter})">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
                <div class="block-content">
                    <div style="padding: 0;">${code}</div>
                </div>
            `;
            
            container.appendChild(blockEl);
            lucide.createIcons();
            
            setEditorMode('visual');
            showToast('Code applied to canvas');
        }

        function formatCode() {
            const textarea = document.getElementById('code-textarea');
            let code = textarea.value;
            
            // Simple formatting (in production, use a proper formatter)
            code = code.replace(/></g, '>\n<');
            code = code.replace(/^\s+/gm, '');
            
            textarea.value = code;
            showToast('Code formatted');
        }

        // AI Integration
        async function sendAIMessage() {
            const input = document.getElementById('ai-input');
            const message = input.value.trim();
            
            if (!message) return;
            
            // Add user message to chat
            addChatMessage(message, 'user');
            input.value = '';
            
            // Show typing indicator
            showTypingIndicator();
            
            try {
                const response = await callGeminiAPI(message);
                removeTypingIndicator();
                addChatMessage(response, 'ai');
                
                // Generate template from AI response
                generateTemplateFromAI(response);
                
            } catch (error) {
                removeTypingIndicator();
                addChatMessage(`Error: ${error.message}. Please check your API key in the settings.`, 'ai');
                console.error('AI Error:', error);
            }
        }

        async function callGeminiAPI(prompt) {
            try {
                const response = await fetch('ai_proxy.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ prompt: prompt })
                });
                
                const data = await response.json();
                
                if (data.error) {
                    let detailedMsg = data.error;
                    if (data.debug_info) {
                        console.error('Gemini Debug:', data.debug_info);
                        detailedMsg += ' (Check console for details)';
                    }
                    throw new Error(detailedMsg);
                }
                
                if (!data.candidates || !data.candidates[0]) {
                    throw new Error('AI returned no valid candidates');
                }
                return data.candidates[0].content.parts[0].text;
            } catch (err) {
                console.error('Call Error:', err);
                throw err;
            }
        }

        function addChatMessage(text, sender) {
            const container = document.getElementById('ai-chat-messages');
            const bubble = document.createElement('div');
            bubble.className = `ai-chat-bubble ai-chat-${sender}`;
            bubble.innerHTML = `<p>${text}</p>`;
            container.appendChild(bubble);
            container.scrollTop = container.scrollHeight;
        }

        function showTypingIndicator() {
            const container = document.getElementById('ai-chat-messages');
            const typing = document.createElement('div');
            typing.id = 'typing-indicator';
            typing.className = 'ai-typing';
            typing.innerHTML = '<span></span><span></span><span></span>';
            container.appendChild(typing);
            container.scrollTop = container.scrollHeight;
        }

        function removeTypingIndicator() {
            const indicator = document.getElementById('typing-indicator');
            if (indicator) indicator.remove();
        }

        function setAIPreset(preset) {
            const prompts = {
                developer: 'Create a modern developer portfolio with dark theme, hero section with code animation, skills grid with programming languages, project cards with GitHub links, and a contact form. Use purple and blue gradients.',
                designer: 'Create a creative designer portfolio with bold typography, full-screen hero image, animated skills section, project gallery with hover effects, and social media links. Use vibrant colors.',
                marketer: 'Create a professional marketer portfolio with clean layout, statistics section, client testimonials, case study cards, and lead generation form. Use corporate blue and white.'
            };
            
            document.getElementById('ai-input').value = prompts[preset];
        }

        function generateTemplateFromAI(aiResponse) {
            try {
                // Parse JSON from AI response (handle markdown code blocks)
                let jsonStr = aiResponse;
                if (aiResponse.includes('```json')) {
                    jsonStr = aiResponse.split('```json')[1].split('```')[0];
                } else if (aiResponse.includes('```')) {
                    jsonStr = aiResponse.split('```')[1].split('```')[0];
                }
                
                const template = JSON.parse(jsonStr);
                
                // Clear existing
                const container = document.getElementById('ai-preview-canvas');
                container.innerHTML = '';
                
                // Generate sections
                template.sections.forEach(section => {
                    const sectionEl = document.createElement('div');
                    sectionEl.innerHTML = generateBlockHTML(section.type, section.content);
                    container.appendChild(sectionEl);
                });
                
                // Also add to visual editor
                document.getElementById('blocks-container').innerHTML = '';
                document.getElementById('empty-state').style.display = 'none';
                
                template.sections.forEach(section => {
                    insertBlock(section.type, section.content);
                });
                
                showToast(`AI generated "${template.title}" template`);
                
            } catch (error) {
                console.error('Template generation error:', error);
                // Fallback: create basic template
                createFallbackTemplate();
            }
        }

        function createFallbackTemplate() {
            const blocks = ['hero', 'skills', 'projects', 'contact'];
            document.getElementById('blocks-container').innerHTML = '';
            document.getElementById('empty-state').style.display = 'none';
            
            blocks.forEach(type => insertBlock(type));
            showToast('Template generated with default sections');
        }

        // Template Loading
        function loadTemplate(templateName) {
            const templates = {
                minimal: ['heading', 'paragraph', 'image', 'contact'],
                creative: ['hero', 'skills', 'projects', 'social'],
                professional: ['hero', 'experience', 'skills', 'contact'],
                modern: ['hero', 'skills', 'experience', 'projects', 'contact', 'social']
            };
            
            const blocks = templates[templateName] || templates.modern;
            
            document.getElementById('blocks-container').innerHTML = '';
            document.getElementById('empty-state').style.display = 'none';
            
            blocks.forEach((type, index) => {
                setTimeout(() => insertBlock(type), index * 100);
            });
            
            showToast(`${templateName.charAt(0).toUpperCase() + templateName.slice(1)} template loaded`);
        }

        // Device Preview
        function setDevice(device) {
            currentDevice = device;
            const canvas = document.getElementById('editor-canvas');
            const aiCanvas = document.getElementById('ai-preview-canvas');
            
            // Update buttons
            ['desktop', 'tablet', 'mobile'].forEach(d => {
                const btn = document.getElementById(`device-${d}`);
                if (d === device) {
                    btn.classList.add('bg-white/10', 'text-white');
                    btn.classList.remove('text-gray-400');
                } else {
                    btn.classList.remove('bg-white/10', 'text-white');
                    btn.classList.add('text-gray-400');
                }
            });
            
            // Update canvas classes
            const baseClasses = 'device-frame rounded-lg overflow-hidden relative transition-all duration-300 bg-white';
            canvas.className = `${baseClasses} device-${device}`;
            aiCanvas.className = `${baseClasses} device-${device} min-h-[600px]`;
        }

        // Preview Mode
        function previewTemplate() {
            const modal = document.getElementById('preview-modal');
            const frame = document.getElementById('preview-frame');
            const container = document.getElementById('blocks-container');
            
            // Clone and clean content
            let html = '';
            container.querySelectorAll('.wp-block').forEach(block => {
                const content = block.querySelector('.block-content');
                if (content) {
                    const clone = content.cloneNode(true);
                    clone.querySelectorAll('[contenteditable]').forEach(el => {
                        el.removeAttribute('contenteditable');
                    });
                    html += clone.innerHTML;
                }
            });
            
            frame.innerHTML = html;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closePreview() {
            document.getElementById('preview-modal').classList.add('hidden');
            document.getElementById('preview-modal').classList.remove('flex');
        }

        function copyPreviewLink() {
            // Generate preview URL.
            
            const url = `${window.location.origin}/preview/template-${Date.now()}`;
            navigator.clipboard.writeText(url);
            showToast('Preview link copied to clipboard');
        }

        // Save Template to Database
        function saveTemplate() {
            const name = document.getElementById('template-name').value;
            if (!name) return alert("Please enter a template name!");
            
            // Get combined HTML from blocks
            const container = document.getElementById('blocks-container');
            let fullHTML = '';
            container.querySelectorAll('.wp-block').forEach(block => {
                const content = block.querySelector('.block-content');
                if (content) {
                    const clone = content.cloneNode(true);
                    clone.querySelectorAll('[contenteditable]').forEach(el => el.removeAttribute('contenteditable'));
                    fullHTML += clone.innerHTML;
                }
            });

            // Get preview image (first image found or default)
            const firstImg = container.querySelector('img');
            const previewImg = firstImg ? firstImg.src : 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=800';

            const formData = new FormData();
            formData.append('publish_template', '1');
            formData.append('template_name', name);
            formData.append('hero_html', fullHTML); // Storing the entire block-based HTML here for now
            formData.append('preview_image', previewImg);
            formData.append('css_content', '<style>.portfolio-template { font-family: sans-serif; }</style>'); 
            formData.append('nav_html', '');
            formData.append('services_html', '');
            formData.append('footer_html', '');

            fetch('admin_designer.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(`Template "${name}" saved to database!`);
                    setTimeout(() => window.location.href = 'admin_dashboard.php', 1500);
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(err => alert("Save failed: " + err));
        }

        // Toast Notification
        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-message').textContent = message;
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Keyboard Shortcuts
        document.addEventListener('keydown', (e) => {
            // Delete block
            if ((e.key === 'Delete' || e.key === 'Backspace') && selectedBlock && !e.target.matches('input, textarea, [contenteditable]')) {
                e.preventDefault();
                deleteSelectedBlock();
            }
            
            // Escape to deselect
            if (e.key === 'Escape') {
                deselectAll();
                closePreview();
            }
            
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                saveTemplate();
            }
            
            // Ctrl/Cmd + P to preview
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                previewTemplate();
            }
        });

        function deselectAll() {
            document.querySelectorAll('.wp-block').forEach(b => b.classList.remove('is-selected'));
            selectedBlock = null;
            document.getElementById('no-selection').classList.remove('hidden');
            document.getElementById('block-properties').classList.add('hidden');
        }

        // Initialize with empty state
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>