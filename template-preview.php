<?php
require_once 'db_connect.php';

// Get template name from URL
$templateName = isset($_GET['template']) ? $_GET['template'] : 'Minimalist';

// Fetch template info from database
$stmt = $pdo->prepare("SELECT * FROM templates WHERE name = ?");
$stmt->execute([$templateName]);
$template = $stmt->fetch();

if (!$template) {
    header("Location: templates.php");
    exit();
}

// Convert template name to filename
$filename = strtolower(str_replace([' ', '-'], '_', $templateName)) . '.html';
$templatePath = __DIR__ . '/templates/' . $filename;

// Read template content
$templateContent = '';
if (file_exists($templatePath)) {
    $templateContent = file_get_contents($templatePath);
} else {
    $templateContent = '<div style="padding: 2rem; text-align: center;">Template file not found</div>';
}

// Sample data for preview
$sampleData = [
    'name' => 'Alex Johnson',
    'bio' => 'Creative developer with 8+ years of experience building beautiful, functional web experiences. I specialize in frontend development and UI/UX design.',
    'email' => 'hello@alexjohnson.dev',
    'role' => 'Full Stack Developer',
    'headline' => 'Building digital experiences that matter',
    'about_text' => 'I\'m a passionate developer who loves crafting beautiful, user-centric applications. With expertise in modern web technologies, I bring ideas to life.',
    'about_text_2' => 'When I\'m not coding, you\'ll find me exploring new technologies, contributing to open source, or enjoying a good cup of coffee.',
    'profile_image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=400',
    'primary_color' => '#6366f1',
    'linkedin' => '#',
    'website' => '#',
    'phone' => '+1 (555) 123-4567',
    'contact_text' => 'Have a project in mind? Let\'s collaborate and create something amazing together.',
    'projects' => '
        <div class="project-card card">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=800" alt="Project" style="width:100%; height:200px; object-fit:cover; border-radius:16px; margin-bottom:16px;">
            <h3>E-Commerce Platform</h3>
            <p style="color: #666;">A full-featured online store with modern payment integration and real-time inventory management.</p>
        </div>
        <div class="project-card card">
            <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&q=80&w=800" alt="Project" style="width:100%; height:200px; object-fit:cover; border-radius:16px; margin-bottom:16px;">
            <h3>Mobile Banking App</h3>
            <p style="color: #666;">Secure, intuitive mobile banking experience with biometric authentication.</p>
        </div>
        <div class="project-card card">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800" alt="Project" style="width:100%; height:200px; object-fit:cover; border-radius:16px; margin-bottom:16px;">
            <h3>AI Analytics Dashboard</h3>
            <p style="color: #666;">Real-time analytics dashboard with machine learning insights and predictive modeling.</p>
        </div>
    ',
    'skills' => '<span class="skill-tag skill-pill">React</span><span class="skill-tag skill-pill">TypeScript</span><span class="skill-tag skill-pill">Node.js</span><span class="skill-tag skill-pill">Python</span><span class="skill-tag skill-pill">UI/UX</span><span class="skill-tag skill-pill">Figma</span>'
];

// Replace template placeholders with sample data
foreach ($sampleData as $key => $value) {
    $templateContent = str_replace('{{' . $key . '}}', $value, $templateContent);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview: <?php echo htmlspecialchars($templateName); ?> - PortfoliAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        .preview-frame {
            box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.4);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .device-desktop { width: 100%; max-width: 100%; border-radius: 0 !important; }
        .device-tablet { width: 768px; margin: 0 auto; }
        .device-mobile { width: 375px; margin: 0 auto; }
        .device-btn.active { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; }
        body.fullscreen-mode { padding: 0 !important; }
        body.fullscreen-mode main { padding: 0 !important; padding-top: 72px !important; }
        body.fullscreen-mode .preview-frame.device-desktop { height: calc(100vh - 72px); max-height: none; }
    </style>
</head>
<body class="antialiased dark-mode bg-[#0a0a0f] min-h-screen">
    
    <!-- Top Bar -->
    <header class="fixed top-0 left-0 right-0 z-50 glass border-b border-white/10 backdrop-blur-2xl">
        <div class="max-w-screen-2xl mx-auto px-6 py-4 flex items-center justify-between">
            <!-- Left: Back & Template Info -->
            <div class="flex items-center gap-6">
                <a href="templates.php" class="flex items-center gap-2 text-gray-400 hover:text-white transition group">
                    <i data-lucide="arrow-left" class="w-5 h-5 group-hover:-translate-x-1 transition-transform"></i>
                    <span class="font-medium">Back</span>
                </a>
                <div class="h-6 w-px bg-white/10"></div>
                <div>
                    <h1 class="text-white font-bold"><?php echo htmlspecialchars($templateName); ?></h1>
                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($template['category']); ?> template</p>
                </div>
            </div>

            <!-- Center: Device Toggle -->
            <div class="flex items-center gap-2 bg-white/5 p-1.5 rounded-2xl border border-white/5">
                <button onclick="setDevice('desktop')" class="device-btn active px-4 py-2 rounded-xl flex items-center gap-2 text-sm font-medium transition" data-device="desktop">
                    <i data-lucide="monitor" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Desktop</span>
                </button>
                <button onclick="setDevice('tablet')" class="device-btn px-4 py-2 rounded-xl flex items-center gap-2 text-sm font-medium text-gray-400 hover:text-white transition" data-device="tablet">
                    <i data-lucide="tablet" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Tablet</span>
                </button>
                <button onclick="setDevice('mobile')" class="device-btn px-4 py-2 rounded-xl flex items-center gap-2 text-sm font-medium text-gray-400 hover:text-white transition" data-device="mobile">
                    <i data-lucide="smartphone" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Mobile</span>
                </button>
            </div>

            <!-- Right: Actions -->
            <div class="flex items-center gap-3">
                <a href="editor.php?template=<?php echo urlencode($templateName); ?>" class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-2.5 rounded-xl font-bold hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
                    <i data-lucide="wand-2" class="w-4 h-4"></i>
                    Use Template
                </a>
            </div>
        </div>
    </header>

    <!-- Preview Container -->
    <main class="pt-[72px] pb-0 px-0 flex justify-center items-start min-h-screen">
        <div id="previewContainer" class="preview-frame device-desktop bg-white overflow-hidden transition-all duration-500" style="height: calc(100vh - 72px);">
            <!-- Template Frame -->
            <div class="w-full h-full overflow-auto">
                <?php echo $templateContent; ?>
            </div>
        </div>
    </main>

    <!-- Template Info Panel (Fixed Bottom) - Hidden on desktop -->
    <div id="bottomPanel" class="fixed bottom-0 left-0 right-0 glass border-t border-white/10 backdrop-blur-2xl py-4 px-6 hidden">
        <div class="max-w-screen-2xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-blue-600 flex items-center justify-center">
                        <i data-lucide="palette" class="w-5 h-5 text-white"></i>
                    </div>
                    <div>
                        <p class="text-white font-bold"><?php echo htmlspecialchars($templateName); ?></p>
                        <p class="text-xs text-gray-500"><?php echo $template['price'] == 'Free' ? 'Free Template' : 'Pro Template'; ?></p>
                    </div>
                </div>
                
                <div class="h-8 w-px bg-white/10"></div>
                
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2 text-yellow-500">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <span class="text-sm font-bold">4.9</span>
                        <span class="text-xs text-gray-500">(2.3k reviews)</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-400">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span class="text-sm"><?php echo (1200 + ($template['id']*150)); ?>+ uses</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <?php if ($template['badge']): ?>
                    <span class="px-3 py-1 bg-purple-500/20 text-purple-400 text-xs font-bold rounded-full uppercase tracking-wider">
                        <?php echo htmlspecialchars($template['badge']); ?>
                    </span>
                <?php endif; ?>
                <span class="px-3 py-1 bg-white/5 text-gray-400 text-xs font-bold rounded-full uppercase tracking-wider">
                    <?php echo htmlspecialchars($template['category']); ?>
                </span>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        
        function setDevice(device) {
            const container = document.getElementById('previewContainer');
            const btns = document.querySelectorAll('.device-btn');
            const bottomPanel = document.getElementById('bottomPanel');
            const main = document.querySelector('main');
            
            // Remove all device classes
            container.classList.remove('device-desktop', 'device-tablet', 'device-mobile');
            
            // Add selected device class
            container.classList.add('device-' + device);
            
            // Toggle bottom panel and adjust layout for desktop
            if (device === 'desktop') {
                bottomPanel.classList.add('hidden');
                container.style.height = 'calc(100vh - 72px)';
                container.style.borderRadius = '0';
                main.style.padding = '72px 0 0 0';
            } else {
                bottomPanel.classList.remove('hidden');
                container.style.height = 'calc(100vh - 180px)';
                container.style.borderRadius = '24px';
                main.style.padding = '96px 24px 100px 24px';
            }
            
            // Update button states
            btns.forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.device === device) {
                    btn.classList.add('active');
                }
            });
        }
    </script>
</body>
</html>
