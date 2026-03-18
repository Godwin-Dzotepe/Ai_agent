<?php
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Creative';

// Fetch User's Portfolios
$stmt = $pdo->prepare("SELECT * FROM portfolios WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$portfolios = $stmt->fetchAll();

// Calculate total shares
$total_shares = 0;
foreach ($portfolios as $p) {
    $total_shares += (int)($p['shares'] ?? 0);
}

// Fetch Template Previews for the cards
$templates_stmt = $pdo->query("SELECT name, preview_class FROM templates");
$templates_data = $templates_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PortfoliAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #050505;
            color: #e2e8f0;
            overflow-x: hidden;
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            transform: translateX(4px);
        }

        .sidebar-link.active {
            background: #6366f1;
            color: #fff;
            box-shadow: 0 10px 20px -10px #6366f1;
        }

        .portfolio-card {
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .portfolio-card:hover {
            transform: translateY(-8px);
            border-color: rgba(99, 102, 241, 0.4);
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.03) 0%, rgba(255,255,255,0.01) 100%);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }

        .gradient-text {
            background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="antialiased flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-72 glass border-r border-white/5 flex flex-col p-6 z-50">
        <div class="flex items-center gap-3 mb-12 px-2">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                <i data-lucide="sparkles" class="w-6 h-6 text-white"></i>
            </div>
            <span class="font-extrabold text-xl tracking-tight text-white">PortfoliAI</span>
        </div>

        <nav class="flex-1 space-y-2">
            <a href="user_dashboard.php" class="sidebar-link active flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm">
                <i data-lucide="layout-grid" class="w-5 h-5"></i> Dashboard
            </a>
            <a href="templates.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-slate-400">
                <i data-lucide="palette" class="w-5 h-5"></i> Templates
            </a>
            <a href="#" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-slate-400">
                <i data-lucide="bar-chart-3" class="w-5 h-5"></i> Analytics
            </a>
            <a href="#" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-slate-400">
                <i data-lucide="settings" class="w-5 h-5"></i> Settings
            </a>
        </nav>

        <div class="mt-auto pt-6 border-t border-white/5">
            <div class="flex items-center gap-4 px-2 mb-6">
                <div class="w-10 h-10 rounded-full bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user_name); ?>&background=6366f1&color=fff" alt="Avatar">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-white truncate"><?php echo htmlspecialchars($user_name); ?></p>
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Free Plan</p>
                </div>
            </div>
            <a href="logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-red-400 hover:bg-red-500/10 transition-all">
                <i data-lucide="log-out" class="w-5 h-5"></i> Sign Out
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto bg-[#050505] relative">
        <!-- Background Decor -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-600/5 rounded-full blur-[120px] -z-10"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-600/5 rounded-full blur-[120px] -z-10"></div>

        <div class="p-10 max-w-7xl mx-auto">
            <!-- Header -->
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
                <div>
                    <h1 class="text-4xl font-extrabold text-white mb-2 tracking-tight">Welcome back, <span class="gradient-text"><?php echo htmlspecialchars(explode(' ', $user_name)[0]); ?>!</span></h1>
                    <p class="text-slate-400 font-medium">Manage your digital presence and build new experiences.</p>
                </div>
                <a href="create_portfolio.php" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white hover:opacity-90 px-8 py-4 rounded-2xl font-bold transition-all transform hover:scale-105 active:scale-95 shadow-xl shadow-indigo-500/20 flex items-center justify-center gap-2">
                    <i data-lucide="wand-2" class="w-5 h-5"></i>
                    <span>AI Create Portfolio</span>
                </a>
            </header>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <div class="glass rounded-3xl p-6 stat-card border border-white/5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-indigo-500/10 rounded-2xl flex items-center justify-center">
                            <i data-lucide="eye" class="w-6 h-6 text-indigo-400"></i>
                        </div>
                        <span class="text-[10px] font-black text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded-lg uppercase tracking-wider">+12%</span>
                    </div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Total Views</p>
                    <h3 class="text-3xl font-bold text-white">1,284</h3>
                </div>
                <div class="glass rounded-3xl p-6 stat-card border border-white/5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-500/10 rounded-2xl flex items-center justify-center">
                            <i data-lucide="mouse-pointer-2" class="w-6 h-6 text-purple-400"></i>
                        </div>
                        <span class="text-[10px] font-black text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded-lg uppercase tracking-wider">+5%</span>
                    </div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Clicks</p>
                    <h3 class="text-3xl font-bold text-white">452</h3>
                </div>
                <div class="glass rounded-3xl p-6 stat-card border border-white/5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-pink-500/10 rounded-2xl flex items-center justify-center">
                            <i data-lucide="share-2" class="w-6 h-6 text-pink-400"></i>
                        </div>
                    </div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Shares</p>
                    <h3 class="text-3xl font-bold text-white shares-count"><?php echo $total_shares; ?></h3>
                </div>
                <div class="glass rounded-3xl p-6 stat-card border border-white/5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-500/10 rounded-2xl flex items-center justify-center">
                            <i data-lucide="zap" class="w-6 h-6 text-amber-400"></i>
                        </div>
                    </div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">Portfolios</p>
                    <h3 class="text-3xl font-bold text-white"><?php echo count($portfolios); ?></h3>
                </div>
            </div>

            <!-- Portfolios Grid -->
            <div class="mb-12">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-bold text-white">My Portfolios</h2>
                    <a href="#" class="text-sm font-bold text-indigo-400 hover:text-indigo-300 transition-colors">View all collections</a>
                </div>

                <?php if (empty($portfolios)): ?>
                <div class="glass rounded-[40px] p-20 text-center border border-dashed border-white/10">
                    <div class="w-24 h-24 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-8">
                        <i data-lucide="folder-plus" class="w-10 h-10 text-slate-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">No active portfolios yet</h3>
                    <p class="text-slate-400 mb-10 max-w-sm mx-auto">Your journey starts here. Choose a professional template and build your legacy.</p>
                    <a href="templates.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-4 rounded-2xl font-bold transition-all inline-flex items-center gap-3">
                        <span>Get Started</span>
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                </div>
                <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach($portfolios as $p): ?>
                    <div class="glass rounded-[32px] overflow-hidden border border-white/5 portfolio-card flex flex-col">
                        <div class="aspect-[16/10] relative group overflow-hidden">
                            <img src="<?php echo $templates_data[$p['template_name']] ?? 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=800'; ?>" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="Preview">
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center gap-3 backdrop-blur-sm">
                                <a href="preview.php?id=<?php echo $p['id']; ?>" class="p-3 bg-white text-black rounded-xl hover:scale-110 transition-transform" title="Preview"><i data-lucide="eye" class="w-5 h-5"></i></a>
                                <a href="editor.php?id=<?php echo $p['id']; ?>" class="p-3 bg-indigo-600 text-white rounded-xl hover:scale-110 transition-transform" title="Edit"><i data-lucide="edit-3" class="w-5 h-5"></i></a>
                                <button onclick="sharePortfolio(<?php echo $p['id']; ?>, '<?php echo htmlspecialchars($p['slug'] ?? ''); ?>', '<?php echo $p['status']; ?>')" class="p-3 <?php echo $p['status'] === 'published' ? 'bg-green-600' : 'bg-amber-500'; ?> text-white rounded-xl hover:scale-110 transition-transform" title="<?php echo $p['status'] === 'published' ? 'Share' : 'Publish & Share'; ?>">
                                    <i data-lucide="<?php echo $p['status'] === 'published' ? 'share-2' : 'globe'; ?>" class="w-5 h-5"></i>
                                </button>
                            </div>
                            <?php if ($p['status'] === 'published'): ?>
                            <div class="absolute top-3 right-3 bg-green-500 text-white text-[10px] font-bold px-2 py-1 rounded-lg uppercase">Published</div>
                            <?php endif; ?>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-bold text-lg text-white truncate pr-4"><?php echo htmlspecialchars($p['title']); ?></h4>
                                <span class="text-[10px] font-black text-indigo-400 bg-indigo-500/10 px-2 py-1 rounded-lg uppercase tracking-tighter"><?php echo htmlspecialchars($p['template_name']); ?></span>
                            </div>
                            <p class="text-sm text-slate-500 line-clamp-2 mb-6 leading-relaxed"><?php echo htmlspecialchars($p['description']); ?></p>
                            <div class="flex items-center justify-between pt-4 border-t border-white/5 mt-auto">
                                <div class="flex items-center gap-2 text-slate-500">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                    <span class="text-[11px] font-bold uppercase tracking-widest"><?php echo date('M d, Y', strtotime($p['created_at'])); ?></span>
                                </div>
                                <button class="text-slate-400 hover:text-white"><i data-lucide="more-horizontal" class="w-5 h-5"></i></button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Pro Banner -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-700 rounded-[40px] p-10 relative overflow-hidden shadow-2xl shadow-indigo-500/20">
                <div class="absolute top-0 right-0 p-10 opacity-10">
                    <i data-lucide="rocket" class="w-48 h-48 text-white rotate-12"></i>
                </div>
                <div class="relative z-10 max-w-xl">
                    <h2 class="text-3xl font-bold text-white mb-4">Unlock Premium Power 🚀</h2>
                    <p class="text-indigo-100 mb-8 leading-relaxed">Get access to custom domains, unlimited portfolios, AI generation, and priority support with our Pro Plan.</p>
                    <button class="bg-white text-indigo-600 px-8 py-4 rounded-2xl font-bold hover:shadow-xl hover:scale-105 active:scale-95 transition-all">Upgrade to Pro</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Share Modal -->
    <div id="share-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/80 backdrop-blur-sm">
        <div class="glass rounded-[32px] p-8 w-full max-w-lg mx-4 border border-white/10">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white">Share Your Portfolio</h3>
                <button onclick="closeShareModal()" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            
            <div id="share-loading" class="text-center py-8 hidden">
                <div class="w-12 h-12 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
                <p class="text-slate-400">Publishing your portfolio...</p>
            </div>
            
            <div id="share-content">
                <p class="text-slate-400 mb-6">Share this link with anyone to show them your portfolio:</p>
                
                <div class="bg-black/50 rounded-2xl p-4 mb-4">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 block">Public URL</label>
                    <div class="flex items-center gap-2">
                        <input type="text" id="share-url" readonly class="flex-1 bg-transparent text-white font-mono text-sm outline-none" value="">
                        <button onclick="copyShareUrl()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl font-bold text-sm transition-colors">
                            <i data-lucide="copy" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center gap-3 mb-6">
                    <a id="share-open" href="#" target="_blank" class="flex-1 bg-white/5 hover:bg-white/10 text-white py-3 rounded-xl font-bold text-sm transition-colors text-center flex items-center justify-center gap-2">
                        <i data-lucide="external-link" class="w-4 h-4"></i>
                        Open in New Tab
                    </a>
                    <button onclick="shareToSocial('twitter')" class="p-3 bg-[#1DA1F2]/10 hover:bg-[#1DA1F2]/20 text-[#1DA1F2] rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </button>
                    <button onclick="shareToSocial('linkedin')" class="p-3 bg-[#0A66C2]/10 hover:bg-[#0A66C2]/20 text-[#0A66C2] rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </button>
                </div>
                
                <div class="text-center text-sm text-slate-500">
                    <i data-lucide="check-circle" class="w-4 h-4 inline text-green-500"></i>
                    Your portfolio is <span class="text-green-400 font-bold">live</span> and anyone with the link can view it
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        
        let currentShareUrl = '';
        
        function sharePortfolio(id, slug, status) {
            const modal = document.getElementById('share-modal');
            const loading = document.getElementById('share-loading');
            const content = document.getElementById('share-content');
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            if (status === 'published' && slug) {
                // Already published, just show the URL
                const baseUrl = window.location.origin + window.location.pathname.replace('user_dashboard.php', '');
                currentShareUrl = baseUrl + 'portfolio.php?slug=' + slug;
                showShareUrl();
                // Record the share
                recordShare(id);
            } else {
                // Need to publish first
                loading.classList.remove('hidden');
                content.classList.add('hidden');
                
                fetch('api/publish_portfolio.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'portfolio_id=' + id
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        currentShareUrl = data.primary_url;
                        showShareUrl();
                        // Record the share
                        recordShare(id);
                        // Reload to show updated status
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        alert('Error: ' + data.error);
                        closeShareModal();
                    }
                })
                .catch(err => {
                    alert('Error publishing portfolio');
                    closeShareModal();
                });
            }
        }
        
        function recordShare(portfolioId) {
            fetch('api/record_share.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'portfolio_id=' + portfolioId
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update share count display
                    const shareEl = document.querySelector('.shares-count');
                    if (shareEl) {
                        let current = parseInt(shareEl.textContent) || 0;
                        shareEl.textContent = current + 1;
                    }
                }
            })
            .catch(err => console.log('Share recording failed:', err));
        }
        
        function showShareUrl() {
            document.getElementById('share-loading').classList.add('hidden');
            document.getElementById('share-content').classList.remove('hidden');
            document.getElementById('share-url').value = currentShareUrl;
            document.getElementById('share-open').href = currentShareUrl;
            lucide.createIcons();
        }
        
        function closeShareModal() {
            document.getElementById('share-modal').classList.add('hidden');
            document.getElementById('share-modal').classList.remove('flex');
        }
        
        function copyShareUrl() {
            const input = document.getElementById('share-url');
            input.select();
            document.execCommand('copy');
            
            // Show feedback
            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i data-lucide="check" class="w-4 h-4"></i>';
            btn.classList.add('bg-green-600');
            lucide.createIcons();
            
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.remove('bg-green-600');
                lucide.createIcons();
            }, 2000);
        }
        
        function shareToSocial(platform) {
            const text = encodeURIComponent('Check out my portfolio!');
            const url = encodeURIComponent(currentShareUrl);
            
            let shareUrl = '';
            if (platform === 'twitter') {
                shareUrl = `https://twitter.com/intent/tweet?text=${text}&url=${url}`;
            } else if (platform === 'linkedin') {
                shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
            }
            
            window.open(shareUrl, '_blank', 'width=600,height=400');
        }
        
        // Close modal on escape or background click
        document.getElementById('share-modal').addEventListener('click', function(e) {
            if (e.target === this) closeShareModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeShareModal();
        });
    </script>
</body>
</html>