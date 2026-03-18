<?php
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$portfolio_id = isset($_GET['id']) ? $_GET['id'] : null;
$template_name = isset($_GET['template']) ? $_GET['template'] : 'Minimalist';

$portfolio = [
    'title' => 'Creative Developer & UI Designer.',
    'description' => 'I build high-performance digital experiences that blend aesthetic beauty with functional excellence.',
    'cta_text' => 'View My Work',
    'p1_title' => 'Fintech Dashboard',
    'p1_desc' => 'UX Research & Interface Design',
    'p2_title' => 'E-commerce App',
    'p2_desc' => 'Mobile Development',
    'primary_color' => '#6366f1',
    'template_name' => $template_name
];

if ($portfolio_id) {
    $stmt = $pdo->prepare("SELECT * FROM portfolios WHERE id = ? AND user_id = ?");
    $stmt->execute([$portfolio_id, $user_id]);
    $db_portfolio = $stmt->fetch();
    if ($db_portfolio) {
        $portfolio = $db_portfolio;
        $template_name = $portfolio['template_name'];
    }
}

// Save logic (could be AJAX)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax_save'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $cta_text = $_POST['cta_text'];
    $p1_title = $_POST['p1_title'];
    $p1_desc = $_POST['p1_desc'];
    $p2_title = $_POST['p2_title'];
    $p2_desc = $_POST['p2_desc'];
    $primary_color = $_POST['primary_color'];
    $template_name = $_POST['template_name'];

    if ($portfolio_id) {
        $stmt = $pdo->prepare("UPDATE portfolios SET title=?, description=?, cta_text=?, p1_title=?, p1_desc=?, p2_title=?, p2_desc=?, primary_color=? WHERE id=? AND user_id=?");
        $stmt->execute([$title, $description, $cta_text, $p1_title, $p1_desc, $p2_title, $p2_desc, $primary_color, $portfolio_id, $user_id]);
        echo json_encode(['status' => 'success', 'id' => $portfolio_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO portfolios (user_id, template_name, title, description, cta_text, p1_title, p1_desc, p2_title, p2_desc, primary_color) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $template_name, $title, $description, $cta_text, $p1_title, $p1_desc, $p2_title, $p2_desc, $primary_color]);
        echo json_encode(['status' => 'success', 'id' => $pdo->lastInsertId()]);
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor - PortfoliAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; overflow: hidden; height: 100vh; background: #f8fafc; }
        
        .editor-sidebar {
            width: 400px;
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid #e2e8f0;
            background: #ffffff;
            z-index: 40;
            transition: transform 0.3s ease;
        }

        .preview-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .preview-container {
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: #0f172a;
            overflow: auto;
        }

        #preview-frame {
            background: white;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
        }

        .desktop-view { width: 100%; height: 100%; border-radius: 0; }
        .tablet-view { width: 768px; height: 1024px; border: 12px solid #1e293b; border-radius: 32px; max-height: 95%; }
        .mobile-view { width: 375px; height: 667px; border: 12px solid #1e293b; border-radius: 32px; max-height: 95%; }

        @media (max-width: 1024px) {
            .editor-sidebar {
                position: absolute;
                left: 0;
                transform: translateX(-100%);
            }
            .editor-sidebar.open {
                transform: translateX(0);
                width: 100%;
                max-width: 400px;
            }
            .mobile-toggle { display: flex !important; }
        }

        .tab-btn.active { color: #6366f1; border-bottom: 2px solid #6366f1; }
        .input-group { margin-bottom: 1.5rem; }
        .input-label { display: block; font-size: 0.7rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem; }
        .editor-input { width: 100%; padding: 0.8rem; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 0.9rem; transition: all 0.2s; background: #fcfcfc; }
        .editor-input:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); background: #fff; }
        
        .view-btn.active { background: #6366f1; color: white; }
    </style>
</head>
<body class="flex">

    <!-- Sidebar -->
    <aside id="sidebar" class="editor-sidebar flex flex-col shadow-2xl">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-white sticky top-0 z-10">
            <div class="flex items-center space-x-3">
                <a href="user_dashboard.php" class="p-2 hover:bg-slate-50 rounded-xl transition-colors text-slate-400 hover:text-slate-600">
                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                </a>
                <span class="font-extrabold text-xl tracking-tight">Editor</span>
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden p-2 text-slate-400">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <div class="flex border-b border-slate-100 bg-white sticky top-[81px] z-10">
            <button onclick="switchTab('content')" id="tab-content" class="flex-1 py-4 text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-indigo-600 transition-colors tab-btn active">Content</button>
            <button onclick="switchTab('style')" id="tab-style" class="flex-1 py-4 text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-indigo-600 transition-colors tab-btn">Design</button>
        </div>

        <div class="flex-1 p-6 overflow-y-auto bg-slate-50/30">
            <div id="section-content">
                <div class="mb-10">
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
                            <i data-lucide="user" class="w-4 h-4 text-indigo-500"></i>
                        </div>
                        <h3 class="font-bold text-slate-800">Introduction</h3>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Headline</label>
                        <input type="text" id="input-title" oninput="debouncedUpdate()" class="editor-input" value="<?php echo htmlspecialchars($portfolio['title']); ?>">
                    </div>
                    <div class="input-group">
                        <label class="input-label">Bio / About</label>
                        <textarea id="input-description" oninput="debouncedUpdate()" rows="4" class="editor-input"><?php echo htmlspecialchars($portfolio['description']); ?></textarea>
                    </div>
                </div>

                <div class="mb-10">
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center">
                            <i data-lucide="folder" class="w-4 h-4 text-purple-500"></i>
                        </div>
                        <h3 class="font-bold text-slate-800">Projects</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-sm">
                            <label class="input-label">Project 1</label>
                            <input type="text" id="input-p1-title" oninput="debouncedUpdate()" placeholder="Project Title" class="editor-input mb-3" value="<?php echo htmlspecialchars($portfolio['p1_title']); ?>">
                            <input type="text" id="input-p1-desc" oninput="debouncedUpdate()" placeholder="Description" class="editor-input" value="<?php echo htmlspecialchars($portfolio['p1_desc']); ?>">
                        </div>
                        <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-sm">
                            <label class="input-label">Project 2</label>
                            <input type="text" id="input-p2-title" oninput="debouncedUpdate()" placeholder="Project Title" class="editor-input mb-3" value="<?php echo htmlspecialchars($portfolio['p2_title']); ?>">
                            <input type="text" id="input-p2-desc" oninput="debouncedUpdate()" placeholder="Description" class="editor-input" value="<?php echo htmlspecialchars($portfolio['p2_desc']); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div id="section-style" class="hidden">
                <div class="mb-10">
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="w-8 h-8 rounded-lg bg-pink-50 flex items-center justify-center">
                            <i data-lucide="palette" class="w-4 h-4 text-pink-500"></i>
                        </div>
                        <h3 class="font-bold text-slate-800">Visuals</h3>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Theme Color</label>
                        <div class="flex items-center space-x-4 p-3 bg-white border border-slate-200 rounded-xl">
                            <input type="color" id="input-color" oninput="debouncedUpdate()" class="w-12 h-12 rounded-lg cursor-pointer border-none bg-transparent" value="<?php echo htmlspecialchars($portfolio['primary_color']); ?>">
                            <span id="color-code" class="text-sm font-mono font-bold text-slate-500"><?php echo htmlspecialchars($portfolio['primary_color']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 bg-white border-t border-slate-100 flex items-center space-x-3 sticky bottom-0">
            <button onclick="savePortfolio()" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-bold text-sm shadow-xl shadow-indigo-500/30 hover:bg-indigo-700 transition-all active:scale-95 flex items-center justify-center">
                <i data-lucide="sparkles" class="w-4 h-4 mr-2"></i>
                Save Portfolio
            </button>
        </div>
    </aside>

    <!-- Main Area -->
    <main class="preview-area">
        <!-- Preview Controls -->
        <div class="h-20 bg-white border-b border-slate-100 flex items-center justify-between px-6 sm:px-10 z-10">
            <div class="flex items-center space-x-6">
                <button onclick="toggleSidebar()" class="lg:hidden p-3 bg-slate-100 rounded-xl text-slate-600">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="hidden sm:flex items-center bg-slate-100 rounded-xl p-1">
                    <button onclick="setView('desktop')" id="btn-desktop" class="view-btn active p-2.5 rounded-lg transition-all">
                        <i data-lucide="monitor" class="w-5 h-5"></i>
                    </button>
                    <button onclick="setView('tablet')" id="btn-tablet" class="view-btn p-2.5 rounded-lg transition-all">
                        <i data-lucide="tablet" class="w-5 h-5"></i>
                    </button>
                    <button onclick="setView('mobile')" id="btn-mobile" class="view-btn p-2.5 rounded-lg transition-all">
                        <i data-lucide="smartphone" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest flex items-center">
                    <span id="save-status" class="flex items-center"><i data-lucide="check" class="w-3 h-3 mr-1"></i> Changes auto-saved</span>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <a href="preview.php?template=<?php echo urlencode($template_name); ?><?php echo $portfolio_id ? '&id='.$portfolio_id : ''; ?>" class="text-slate-500 hover:text-indigo-600 font-bold text-sm px-4">Preview</a>
                <button class="bg-black text-white px-8 py-3 rounded-xl font-bold text-sm shadow-xl shadow-black/10 transition-all hover:scale-105 active:scale-95">Publish</button>
            </div>
        </div>

        <!-- Real Frame Area -->
        <div class="preview-container">
            <iframe id="preview-frame" 
                    src="template-demo.php?template=<?php echo urlencode($template_name); ?><?php echo $portfolio_id ? '&id='.$portfolio_id : ''; ?>&v=<?php echo time(); ?>" 
                    class="desktop-view"
                    onload="checkIframe(this)"></iframe>
        </div>
    </main>

    <script>
        function checkIframe(frame) {
            try {
                const doc = frame.contentDocument || frame.contentWindow.document;
                if (!doc || doc.body.innerHTML.trim() === "") {
                    console.error("Iframe is empty or blocked");
                }
            } catch (e) {
                console.error("Cannot access iframe content:", e);
            }
        }
        lucide.createIcons();
        let portfolioId = <?php echo $portfolio_id ?: 'null'; ?>;
        const templateName = '<?php echo $template_name; ?>';

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        function switchTab(tab) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById(`tab-${tab}`).classList.add('active');
            
            document.getElementById('section-content').classList.add('hidden');
            document.getElementById('section-style').classList.add('hidden');
            document.getElementById(`section-${tab}`).classList.remove('hidden');
        }

        function setView(mode) {
            const frame = document.getElementById('preview-frame');
            const btns = {
                desktop: document.getElementById('btn-desktop'),
                tablet: document.getElementById('btn-tablet'),
                mobile: document.getElementById('btn-mobile')
            };
            
            frame.className = mode + '-view';
            Object.values(btns).forEach(btn => btn.classList.remove('active'));
            btns[mode].classList.add('active');
        }

        let updateTimeout;
        function debouncedUpdate() {
            clearTimeout(updateTimeout);
            updateTimeout = setTimeout(updatePreview, 300);
        }

        function updatePreview() {
            const colorCode = document.getElementById('color-code');
            const newColor = document.getElementById('input-color').value;
            colorCode.textContent = newColor.toUpperCase();

            const frame = document.getElementById('preview-frame');
            const doc = frame.contentDocument || frame.contentWindow.document;
            if (!doc) return;

            // Simple replacement logic for live preview
            // Note: In a real app, this would be more sophisticated
            const data = {
                name: document.getElementById('input-title').value,
                bio: document.getElementById('input-description').value,
                p1_title: document.getElementById('input-p1-title').value,
                p1_desc: document.getElementById('input-p1-desc').value,
                p2_title: document.getElementById('input-p2-title').value,
                p2_desc: document.getElementById('input-p2-desc').value,
            };

            // Update DOM elements inside iframe
            const h1 = doc.querySelector('h1');
            if (h1) h1.innerText = data.name;
            
            const bio = doc.querySelector('.tmpl-studio .hero-meta p, .tmpl-arch .content p, .tmpl-vogue .hero-text p, .tmpl-product .hero p, .tmpl-abstract .bio-section p, .tmpl-executive .hero-content p, .tmpl-bento .bio-card p, .tmpl-ultra .bio-section');
            if (bio) bio.innerText = data.bio;
        }

        function savePortfolio() {
            const status = document.getElementById('save-status');
            status.innerHTML = '<i data-lucide="loader" class="w-3 h-3 mr-1 animate-spin"></i> Saving...';
            lucide.createIcons();

            const formData = new FormData();
            formData.append('ajax_save', '1');
            formData.append('title', document.getElementById('input-title').value);
            formData.append('description', document.getElementById('input-description').value);
            formData.append('cta_text', 'View Work');
            formData.append('p1_title', document.getElementById('input-p1-title').value);
            formData.append('p1_desc', document.getElementById('input-p1-desc').value);
            formData.append('p2_title', document.getElementById('input-p2-title').value);
            formData.append('p2_desc', document.getElementById('input-p2-desc').value);
            formData.append('primary_color', document.getElementById('input-color').value);
            formData.append('template_name', templateName);

            fetch('editor.php' + (portfolioId ? '?id=' + portfolioId : ''), {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    portfolioId = data.id;
                    status.innerHTML = '<i data-lucide="check" class="w-3 h-3 mr-1"></i> All changes saved';
                    lucide.createIcons();
                }
            });
        }
    </script>
</body>
</html>