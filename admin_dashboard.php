<?php
require_once 'db_connect.php';

// Strict Admin Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user || $user['is_admin'] != 1) {
    header("Location: user_dashboard.php"); // Not an admin
    exit();
}

// Stats for Overview
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_portfolios = $pdo->query("SELECT COUNT(*) FROM portfolios")->fetchColumn();
$total_templates = $pdo->query("SELECT COUNT(*) FROM templates")->fetchColumn();
$recent_users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Handle Template Creation via AJAX/Post
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_template'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $badge = $_POST['badge'];
    $price = $_POST['price'];
    $preview = $_POST['preview'];
    
    $stmt = $pdo->prepare("INSERT INTO templates (name, category, badge, price, preview_class) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $badge, $price, $preview]);
    header("Location: admin_dashboard.php?tab=templates&success=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Hub - PortfoliAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #020617; color: #f8fafc; overflow: hidden; height: 100vh; display: flex; }
        .sidebar { width: 280px; border-right: 1px solid rgba(255,255,255,0.05); background: #0a0a0f; }
        .main-content { flex: 1; overflow-y: auto; padding: 40px; }
        .glass-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); backdrop-filter: blur(20px); border-radius: 24px; padding: 30px; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-radius: 16px; color: #94a3b8; font-weight: 600; transition: all 0.3s; margin-bottom: 4px; }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: #fff; }
        .nav-link.active { background: #6366f1; color: #fff; box-shadow: 0 10px 20px -10px #6366f1; }
        .stat-card { background: linear-gradient(135deg, rgba(99,102,241,0.1) 0%, rgba(139,92,246,0.1) 100%); border: 1px solid rgba(99,102,241,0.2); }
        .table-row { border-bottom: 1px solid rgba(255,255,255,0.03); transition: background 0.3s; }
        .table-row:hover { background: rgba(255,255,255,0.02); }
        .badge { font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 100px; text-transform: uppercase; letter-spacing: 0.05em; }
        .input-admin { background: #111827; border: 1px solid #374151; border-radius: 12px; padding: 12px; color: #fff; width: 100%; margin-top: 8px; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar flex flex-col p-6">
        <div class="flex items-center gap-3 mb-12 px-2">
            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center">
                <i data-lucide="shield-check" class="w-6 h-6 text-white"></i>
            </div>
            <span class="font-extrabold text-xl tracking-tight">Super Admin</span>
        </div>

        <nav class="flex-1">
            <button onclick="switchTab('overview')" id="nav-overview" class="nav-link active w-full"><i data-lucide="layout-grid" class="w-5 h-5"></i> Dashboard</button>
            <button onclick="window.location.href='admin_designer.php'" class="nav-link w-full"><i data-lucide="brush" class="w-5 h-5"></i> Template Designer</button>
            <button onclick="switchTab('users')" id="nav-users" class="nav-link w-full"><i data-lucide="users" class="w-5 h-5"></i> Manage Users</button>
            <button onclick="switchTab('templates')" id="nav-templates" class="nav-link w-full"><i data-lucide="palette" class="w-5 h-5"></i> Template Control</button>
            <button onclick="switchTab('messages')" id="nav-messages" class="nav-link w-full"><i data-lucide="mail" class="w-5 h-5"></i> System Messages</button>
            <button onclick="switchTab('settings')" id="nav-settings" class="nav-link w-full"><i data-lucide="settings" class="w-5 h-5"></i> General Settings</button>
        </nav>

        <a href="logout.php" class="nav-link text-red-400 hover:bg-red-500/10 hover:text-red-300 mt-auto"><i data-lucide="log-out" class="w-5 h-5"></i> Exit Hub</a>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Overview Tab -->
        <div id="tab-overview" class="tab-pane">
            <div class="flex items-center justify-between mb-10">
                <h1 class="text-4xl font-extrabold">System <span class="text-indigo-500">Overview</span></h1>
                <span class="text-slate-500 font-bold">FEBRUARY 28, 2026</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="glass-card stat-card">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-indigo-500/20 rounded-xl text-indigo-400"><i data-lucide="users" class="w-6 h-6"></i></div>
                        <span class="text-xs font-bold text-indigo-400 uppercase">+12% THIS WEEK</span>
                    </div>
                    <div class="text-4xl font-extrabold mb-1"><?php echo $total_users; ?></div>
                    <div class="text-slate-400 font-semibold uppercase text-[10px] tracking-widest">Total Registered Users</div>
                </div>
                <div class="glass-card stat-card" style="border-color: rgba(139,92,246,0.2);">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-purple-500/20 rounded-xl text-purple-400"><i data-lucide="folder" class="w-6 h-6"></i></div>
                        <span class="text-xs font-bold text-purple-400 uppercase">Live Portfolios</span>
                    </div>
                    <div class="text-4xl font-extrabold mb-1"><?php echo $total_portfolios; ?></div>
                    <div class="text-slate-400 font-semibold uppercase text-[10px] tracking-widest">Active Projects Hosted</div>
                </div>
                <div class="glass-card stat-card" style="border-color: rgba(236,72,153,0.2);">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-3 bg-pink-500/20 rounded-xl text-pink-400"><i data-lucide="layout" class="w-6 h-6"></i></div>
                        <span class="text-xs font-bold text-pink-400 uppercase"><?php echo $total_templates; ?> Designs</span>
                    </div>
                    <div class="text-4xl font-extrabold mb-1">98%</div>
                    <div class="text-slate-400 font-semibold uppercase text-[10px] tracking-widest">Template Satisfaction</div>
                </div>
            </div>

            <div class="glass-card">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-bold">Recent Registrations</h3>
                    <button class="text-indigo-400 hover:text-indigo-300 font-bold text-sm">View All Users</button>
                </div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-slate-500 uppercase text-[10px] tracking-widest font-extrabold border-b border-white/5 pb-4">
                            <th class="pb-4">User</th>
                            <th class="pb-4">Email Address</th>
                            <th class="pb-4">Created On</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_users as $ru): ?>
                        <tr class="table-row">
                            <td class="py-5 font-bold"><?php echo htmlspecialchars($ru['full_name']); ?></td>
                            <td class="py-5 text-slate-400"><?php echo htmlspecialchars($ru['email']); ?></td>
                            <td class="py-5 text-slate-500 text-sm"><?php echo date('M d, Y', strtotime($ru['created_at'])); ?></td>
                            <td class="py-5"><span class="badge bg-emerald-500/10 text-emerald-500">Active</span></td>
                            <td class="py-5"><button class="p-2 hover:bg-white/10 rounded-lg text-slate-400"><i data-lucide="more-horizontal" class="w-5 h-5"></i></button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Users Tab -->
        <div id="tab-users" class="tab-pane hidden">
            <h1 class="text-4xl font-extrabold mb-10">User <span class="text-indigo-500">Management</span></h1>
            <div class="glass-card mb-8">
                <div class="flex gap-4 items-center">
                    <div class="flex-1 bg-white/5 border border-white/10 rounded-2xl p-4 flex items-center gap-3">
                        <i data-lucide="search" class="w-5 h-5 text-slate-500"></i>
                        <input type="text" placeholder="Search by name, email, or ID..." class="bg-transparent border-none outline-none text-white flex-1 font-medium">
                    </div>
                    <button class="bg-indigo-600 px-8 py-4 rounded-2xl font-bold hover:scale-105 active:scale-95 transition-all">Export Users</button>
                </div>
            </div>
            <div class="glass-card">
                <p class="text-slate-400">Total users in database: <?php echo $total_users; ?></p>
            </div>
        </div>

        <!-- Templates Tab -->
        <div id="tab-templates" class="tab-pane hidden">
            <div class="flex items-center justify-between mb-10">
                <h1 class="text-4xl font-extrabold">Template <span class="text-indigo-500">Control</span></h1>
                <button onclick="toggleModal('addTemplateModal')" class="bg-indigo-600 px-8 py-4 rounded-2xl font-bold flex items-center gap-2 hover:scale-105 active:scale-95 transition-all">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i> Create New Template
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php 
                $tmpls = $pdo->query("SELECT * FROM templates")->fetchAll();
                foreach($tmpls as $t): ?>
                <div class="glass-card relative overflow-hidden group">
                    <div class="aspect-video bg-indigo-900/20 rounded-xl mb-4 overflow-hidden">
                        <img src="<?php echo $t['preview_class']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="">
                    </div>
                    <div class="flex justify-between items-center">
                        <h4 class="font-bold"><?php echo htmlspecialchars($t['name']); ?></h4>
                        <span class="badge <?php echo $t['price'] == 'Free' ? 'bg-emerald-500/10 text-emerald-500' : 'bg-amber-500/10 text-amber-500'; ?>"><?php echo $t['price']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Messages Tab -->
        <div id="tab-messages" class="tab-pane hidden">
            <h1 class="text-4xl font-extrabold mb-10">System <span class="text-indigo-500">Messaging</span></h1>
            <div class="glass-card max-w-2xl">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center">
                        <i data-lucide="megaphone" class="w-6 h-6 text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold">Broadcast a Message</h3>
                </div>
                <div class="space-y-6">
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Select Audience</label>
                        <select class="input-admin">
                            <option>All Users</option>
                            <option>Free Users Only</option>
                            <option>Pro Users Only</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Message Body</label>
                        <textarea rows="6" placeholder="Enter your system announcement here..." class="input-admin"></textarea>
                    </div>
                    <button class="w-full bg-indigo-600 py-4 rounded-2xl font-bold shadow-xl shadow-indigo-500/20 active:scale-95 transition-all">Send Message Now</button>
                </div>
            </div>
        </div>

        <!-- Settings Tab -->
        <div id="tab-settings" class="tab-pane hidden">
            <h1 class="text-4xl font-extrabold mb-10">General <span class="text-indigo-500">Settings</span></h1>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="glass-card">
                    <h3 class="text-xl font-bold mb-6">Site Configuration</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Platform Name</label>
                            <input type="text" value="PortfoliAI" class="input-admin">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Contact Email</label>
                            <input type="email" value="admin@portfoliai.com" class="input-admin">
                        </div>
                        <div class="flex items-center justify-between p-4 bg-white/5 rounded-xl border border-white/5 mt-6">
                            <div>
                                <h4 class="font-bold">Maintenance Mode</h4>
                                <p class="text-xs text-slate-500">Disable platform access for non-admins</p>
                            </div>
                            <div class="w-12 h-6 bg-slate-700 rounded-full relative cursor-pointer"><div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal for New Template -->
    <div id="addTemplateModal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-md z-[100] flex items-center justify-center p-4">
        <div class="glass-card max-w-xl w-full">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-extrabold">New Template Design</h3>
                <button onclick="toggleModal('addTemplateModal')" class="text-slate-500 hover:text-white"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="add_template" value="1">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Template Name</label>
                        <input type="text" name="name" required class="input-admin">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Category</label>
                        <select name="category" class="input-admin">
                            <option value="modern">Modern</option>
                            <option value="minimal">Minimal</option>
                            <option value="creative">Creative</option>
                            <option value="corporate">Corporate</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Preview Image URL</label>
                    <input type="text" name="preview" required class="input-admin" placeholder="https://unsplash.com/...">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Badge</label>
                        <input type="text" name="badge" class="input-admin" placeholder="New, Popular, etc.">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest">Pricing</label>
                        <select name="price" class="input-admin">
                            <option value="Free">Free</option>
                            <option value="Pro">Pro</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full bg-indigo-600 py-4 rounded-2xl font-bold mt-4">Publish to System</button>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function switchTab(tab) {
            // Update Navigation
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            document.getElementById(`nav-${tab}`).classList.add('active');

            // Update Content
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.add('hidden');
            });
            document.getElementById(`tab-${tab}`).classList.remove('hidden');
            
            lucide.createIcons();
        }

        function toggleModal(id) {
            const modal = document.getElementById(id);
            modal.classList.toggle('hidden');
        }
    </script>
</body>
</html>
