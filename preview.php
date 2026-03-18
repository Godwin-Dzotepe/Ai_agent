<?php
require_once 'db_connect.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
$name = isset($_GET['name']) ? $_GET['name'] : 'Default';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM portfolios WHERE id = ?");
    $stmt->execute([$id]);
    $portfolio = $stmt->fetch();
    if ($portfolio) {
        $name = $portfolio['template_name'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview - <?php echo htmlspecialchars($name); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { margin: 0; padding: 0; background-color: #0f172a; height: 100vh; display: flex; flex-direction: column; overflow: hidden; font-family: 'Inter', sans-serif; }
        
        .preview-container { 
            flex-grow: 1; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            padding: 20px; 
            background-color: #020617; 
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); 
            overflow: auto;
        }

        #preview-frame { 
            background: white; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); 
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); 
            border: none;
        }

        .desktop-view { width: 100%; height: 100%; border-radius: 0; }
        .tablet-view { width: 768px; height: 1024px; border: 12px solid #1e293b; border-radius: 32px; max-height: 90%; }
        .mobile-view { width: 375px; height: 667px; border: 12px solid #1e293b; border-radius: 32px; max-height: 90%; }
        
        /* If user is on a real small screen, override the frame */
        @media (max-width: 640px) {
            .tablet-view, .mobile-view { 
                width: 100% !important; 
                height: 100% !important; 
                border: none !important; 
                border-radius: 0 !important; 
                max-height: 100% !important;
            }
            .preview-container { padding: 0; }
        }

        .view-btn.active { background-color: #6366f1; color: white; }
        
        .glass-nav {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>
    <!-- Responsive Header -->
    <div class="h-16 glass-nav flex items-center justify-between px-4 sm:px-6 z-50 flex-shrink-0">
        <div class="flex items-center space-x-2 sm:space-x-4">
            <button onclick="history.back()" class="p-2 text-slate-400 hover:text-white transition-colors bg-slate-800/50 rounded-lg">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </button>
            <div class="hidden sm:block h-6 w-px bg-slate-700"></div>
            <div class="flex flex-col">
                <h1 class="text-white font-bold text-sm sm:text-base leading-none"><?php echo htmlspecialchars($name); ?></h1>
                <span class="text-[10px] text-slate-500 uppercase tracking-widest font-bold mt-1">Live Preview</span>
            </div>
        </div>

        <!-- View Toggles (Hide on real mobile) -->
        <div class="hidden md:flex items-center bg-slate-900/50 border border-white/5 rounded-xl p-1">
            <button onclick="setView('desktop')" id="btn-desktop" class="view-btn active px-4 py-2 rounded-lg text-slate-400 hover:text-white flex items-center space-x-2 transition-all">
                <i data-lucide="monitor" class="w-4 h-4"></i>
                <span class="text-xs font-bold">Desktop</span>
            </button>
            <button onclick="setView('tablet')" id="btn-tablet" class="view-btn px-4 py-2 rounded-lg text-slate-400 hover:text-white flex items-center space-x-2 transition-all">
                <i data-lucide="tablet" class="w-4 h-4"></i>
                <span class="text-xs font-bold">Tablet</span>
            </button>
            <button onclick="setView('mobile')" id="btn-mobile" class="view-btn px-4 py-2 rounded-lg text-slate-400 hover:text-white flex items-center space-x-2 transition-all">
                <i data-lucide="smartphone" class="w-4 h-4"></i>
                <span class="text-xs font-bold">Mobile</span>
            </button>
        </div>

        <div class="flex items-center space-x-2 sm:space-x-4">
            <?php if ($id): ?>
                <a href="editor.php?id=<?php echo $id; ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 sm:px-6 py-2 rounded-xl font-bold text-xs sm:text-sm shadow-lg shadow-indigo-500/20 transition-all active:scale-95">Edit</a>
            <?php else: ?>
                <a href="editor.php?template=<?php echo urlencode($name); ?>" class="bg-white text-black px-4 sm:px-6 py-2 rounded-xl font-bold text-xs sm:text-sm transition-all active:scale-95">Use This</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Preview Area -->
    <div class="preview-container">
        <iframe id="preview-frame" src="template-demo.php<?php echo $id ? '?id='.$id : '?template='.urlencode($name); ?>" class="desktop-view"></iframe>
    </div>

    <script>
        lucide.createIcons();
        
        // Detection for initial view
        if (window.innerWidth < 640) {
            document.getElementById('preview-frame').className = 'mobile-view';
        }

        function setView(mode) {
            const frame = document.getElementById('preview-frame');
            const btns = {
                desktop: document.getElementById('btn-desktop'),
                tablet: document.getElementById('btn-tablet'),
                mobile: document.getElementById('btn-mobile')
            };
            
            // Reset all
            frame.className = mode + '-view';
            Object.values(btns).forEach(btn => btn.classList.remove('active'));
            
            // Set active
            btns[mode].classList.add('active');
            
            // Re-render icons just in case
            lucide.createIcons();
        }
    </script>
</body>
</html>