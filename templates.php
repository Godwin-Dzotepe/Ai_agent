<?php
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if we need to seed the database with all 20 templates
$stmt = $pdo->query("SELECT COUNT(*) FROM templates");
if ($stmt->fetchColumn() < 40) {
    // Clear existing templates to avoid duplicates and refresh with the full set
    $pdo->exec("DELETE FROM templates");
    
    $templates_to_seed = [
        ['Minimalist', 'minimal', 'Clean', 'Free', 'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&q=80&w=800'],
        ['Modern Dark', 'modern', 'Popular', 'Free', 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&q=80&w=800'],
        ['Creative', 'creative', 'Bold', 'Free', 'https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&q=80&w=800'],
        ['Professional', 'corporate', 'Corporate', 'Free', 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&q=80&w=800'],
        ['Tech Terminal', 'modern', 'Geeky', 'Free', 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&q=80&w=800'],
        ['Bold Typography', 'creative', 'Trendy', 'Pro', 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&q=80&w=800'],
        ['Glassmorphism', 'modern', 'Fancy', 'Free', 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=800'],
        ['Editorial', 'minimal', 'Classic', 'Pro', 'https://images.unsplash.com/photo-1544640808-32ca72ac7f37?auto=format&fit=crop&q=80&w=800'],
        ['Neo Brutalism', 'creative', 'Artistic', 'Free', 'https://images.unsplash.com/photo-1541701421199-39139291f09c?auto=format&fit=crop&q=80&w=800'],
        ['Luxury', 'minimal', 'Elegant', 'Pro', 'https://images.unsplash.com/photo-1495121605193-b116b5b9c5fe?auto=format&fit=crop&q=80&w=800'],
        ['Swiss', 'minimal', 'Structured', 'Free', 'https://images.unsplash.com/photo-1550684848-fac1c5b4e853?auto=format&fit=crop&q=80&w=800'],
        ['Cyberpunk', 'modern', 'Futuristic', 'Pro', 'https://images.unsplash.com/photo-1605810230434-7631ac76ec81?auto=format&fit=crop&q=80&w=800'],
        ['Neumorphism', 'modern', 'Soft', 'Free', 'https://images.unsplash.com/photo-1614850523296-d8c1af93d400?auto=format&fit=crop&q=80&w=800'],
        ['Vibrant Split', 'creative', 'Dynamic', 'Free', 'https://images.unsplash.com/photo-1550684376-efcbd6e3f031?auto=format&fit=crop&q=80&w=800'],
        ['Vertical', 'minimal', 'Side-nav', 'Free', 'https://images.unsplash.com/photo-1434494878577-86c23bcb06b9?auto=format&fit=crop&q=80&w=800'],
        ['Bauhaus', 'creative', 'Retro', 'Pro', 'https://images.unsplash.com/photo-1552083375-1447ce886485?auto=format&fit=crop&q=80&w=800'],
        ['Organic', 'minimal', 'Natural', 'Free', 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=800'],
        ['Newspaper', 'minimal', 'Vintage', 'Free', 'https://images.unsplash.com/photo-1504711432819-08479a55c814?auto=format&fit=crop&q=80&w=800'],
        ['Bento', 'modern', 'Grid', 'Pro', 'https://images.unsplash.com/photo-1614027164847-1b2809eb7b9c?auto=format&fit=crop&q=80&w=800'],
        ['Parallax', 'modern', 'Smooth', 'Pro', 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&q=80&w=800'],
        ['Studio Pro', 'minimal', 'Bold', 'Pro', 'https://i.pinimg.com/736x/60/0c/c0/600cc0d68d84f6acd311e05ce03264dd.jpg'],
        ['Gallery Grid', 'creative', 'Masonry', 'Free', 'https://i.pinimg.com/1200x/6c/0b/cc/6c0bcc9de7407653c752c012c59980d8.jpg'],
        ['Arch Minimal', 'minimal', 'Elegant', 'Free', 'https://i.pinimg.com/736x/34/1b/e9/341be954d1a8b3c00832950c73430635.jpg'],
        ['Vogue Editorial', 'minimal', 'Classic', 'Pro', 'https://i.pinimg.com/736x/57/71/5a/57715a25f7f6ac864bf81d04d8a19e0e.jpg'],
        ['Product Showcase', 'modern', 'App Style', 'Free', 'https://i.pinimg.com/736x/ae/f3/30/aef330e6920f3534270dc486a6ad77a8.jpg'],
        ['Graphic Abstract', 'creative', 'Artistic', 'Pro', 'https://i.pinimg.com/736x/af/50/6a/af506a998f61c5b8f6723b82e9a08881.jpg'],
        ['Executive Suite', 'corporate', 'Premium', 'Pro', 'https://i.pinimg.com/736x/70/74/a2/7074a2d8f15f5ac8e62b9c2ac9dd5322.jpg'],
        ['Bento Box', 'modern', 'Modular', 'Free', 'https://i.pinimg.com/1200x/c7/95/92/c79592e3f535e37802ff10fbad15d493.jpg'],
        ['Ultra Bold', 'creative', 'Trendy', 'Pro', 'https://i.pinimg.com/736x/dd/10/19/dd1019d685939d9a8aa14c23d17d8cdf.jpg'],
        ['Gradient Mesh', 'modern', 'Soft', 'Free', 'https://images.unsplash.com/photo-1633513190013-43a99245df27?auto=format&fit=crop&q=80&w=800'],
        ['Dark Noir', 'modern', 'Moody', 'Pro', 'https://images.unsplash.com/photo-1614850523459-c2f4c699c52e?auto=format&fit=crop&q=80&w=800'],
        ['Retro Futuristic', 'creative', '80s', 'Free', 'https://images.unsplash.com/photo-1614850523296-d8c1af93d400?auto=format&fit=crop&q=80&w=800'],
        ['Minimalist Scandi', 'minimal', 'Warm', 'Free', 'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&q=80&w=800'],
        ['Brutalist Industrial', 'creative', 'Raw', 'Pro', 'https://images.unsplash.com/photo-1541701421199-39139291f09c?auto=format&fit=crop&q=80&w=800'],
        ['Glass Depth', 'modern', '3D', 'Pro', 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=800'],
        ['Monochrome Pro', 'minimal', 'B&W', 'Free', 'https://images.unsplash.com/photo-1550684848-fac1c5b4e853?auto=format&fit=crop&q=80&w=800'],
        ['Nature Flow', 'minimal', 'Eco', 'Free', 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=800'],
        ['Geometric Pop', 'creative', 'Fun', 'Free', 'https://images.unsplash.com/photo-1550684376-efcbd6e3f031?auto=format&fit=crop&q=80&w=800'],
        ['Dynamic Type', 'creative', 'Bold', 'Pro', 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&q=80&w=800'],
        ['Modern Vibe', 'modern', 'New', 'Free', 'https://images.unsplash.com/photo-1517245318771-9c51a7836d41?auto=format&fit=crop&q=80&w=800']
    ];

    $stmt = $pdo->prepare("INSERT INTO templates (name, category, badge, price, preview_class) VALUES (?, ?, ?, ?, ?)");
    foreach ($templates_to_seed as $t) {
        $stmt->execute($t);
    }
}

// Fetch all templates
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
if ($category != 'all') {
    $stmt = $pdo->prepare("SELECT * FROM templates WHERE category = ?");
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query("SELECT * FROM templates");
}
$templates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose a Template - PortfoliAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        .template-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .template-card:hover {
            transform: translateY(-12px);
        }
        .template-overlay {
            opacity: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
            transition: opacity 0.3s ease;
        }
        .template-card:hover .template-overlay {
            opacity: 1;
        }
        .category-pill {
            transition: all 0.3s ease;
        }
        .category-pill.active {
            background: #6366f1;
            color: white;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>
<body class="antialiased selection:bg-purple-500 selection:text-white dark-mode">

    <div class="flex h-screen bg-[#0a0a0f] grid-bg relative overflow-hidden">
        <!-- Sidebar (Simplified for template selection) -->
        <aside class="w-20 lg:w-72 flex-shrink-0 border-r border-white/10 glass z-20 m-4 rounded-3xl transition-all">
            <div class="flex flex-col h-full p-4 lg:p-6">
                <!-- Logo -->
                <div class="flex items-center space-x-3 mb-10 lg:px-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-blue-600 rounded-xl flex items-center justify-center shrink-0 shadow-lg shadow-purple-500/20">
                        <i data-lucide="sparkles" class="w-6 h-6 text-white"></i>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent font-display hidden lg:block">PortfoliAI</span>
                </div>
                
                <nav class="flex-1 space-y-2">
                    <a href="user_dashboard.php" class="flex items-center p-3 rounded-xl text-gray-400 hover:bg-white/5 transition-all group">
                        <i data-lucide="layout-dashboard" class="w-6 h-6 lg:mr-3 group-hover:text-white"></i>
                        <span class="font-medium hidden lg:block group-hover:text-white">Dashboard</span>
                    </a>
                    <a href="templates.php" class="flex items-center p-3 rounded-xl bg-gradient-to-r from-purple-600 to-blue-600 text-white shadow-lg shadow-purple-500/20">
                        <i data-lucide="palette" class="w-6 h-6 lg:mr-3"></i>
                        <span class="font-medium hidden lg:block">Templates</span>
                    </a>
                </nav>

                <div class="pt-6 border-t border-white/10">
                    <a href="logout.php" class="flex items-center p-3 rounded-xl text-red-400 hover:bg-red-400/5 transition-all group">
                        <i data-lucide="log-out" class="w-6 h-6 lg:mr-3"></i>
                        <span class="font-medium hidden lg:block">Sign Out</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto custom-scrollbar">
            <div class="p-8 max-w-7xl mx-auto">
                <!-- Header -->
                <header class="mb-12">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div>
                            <h1 class="text-4xl font-bold text-white font-display mb-2">Choose Your <span class="gradient-text">Design</span></h1>
                            <p class="text-gray-400 font-medium">Select a professional template to start building your portfolio.</p>
                        </div>
                        <div class="flex p-1 bg-white/5 rounded-2xl backdrop-blur-xl border border-white/5">
                            <a href="templates.php?category=all" class="category-pill px-6 py-2 rounded-xl text-sm font-bold <?php echo $category == 'all' ? 'active' : 'text-gray-400 hover:text-white'; ?>">All</a>
                            <a href="templates.php?category=modern" class="category-pill px-6 py-2 rounded-xl text-sm font-bold <?php echo $category == 'modern' ? 'active' : 'text-gray-400 hover:text-white'; ?>">Modern</a>
                            <a href="templates.php?category=creative" class="category-pill px-6 py-2 rounded-xl text-sm font-bold <?php echo $category == 'creative' ? 'active' : 'text-gray-400 hover:text-white'; ?>">Creative</a>
                            <a href="templates.php?category=minimal" class="category-pill px-6 py-2 rounded-xl text-sm font-bold <?php echo $category == 'minimal' ? 'active' : 'text-gray-400 hover:text-white'; ?>">Minimal</a>
                        </div>
                    </div>
                </header>

                <!-- Templates Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php foreach ($templates as $template): ?>
                        <div class="template-card group relative bg-white/5 rounded-[2.5rem] p-4 border border-white/5 hover:border-purple-500/30 overflow-hidden">
                            <!-- Template Preview -->
                            <div class="aspect-[4/3] rounded-[2rem] overflow-hidden bg-gray-900 relative">
                                <!-- Background Image from DB -->
                                <div class="absolute inset-0 bg-cover bg-center group-hover:scale-110 transition-transform duration-700" 
                                     style="background-image: url('<?php echo $template['preview_class']; ?>')">
                                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition-all duration-300"></div>
                                </div>
                                
                                <!-- Content Overlay -->
                                <div class="template-overlay absolute inset-0 flex flex-col items-center justify-center p-6 gap-4 z-10">
                                    <a href="editor.php?template=<?php echo urlencode($template['name']); ?>" class="w-full bg-white text-black py-4 rounded-2xl font-bold text-center hover:scale-[1.02] active:scale-[0.98] transition-all">
                                        Use This Template
                                    </a>
                                    <a href="template-preview.php?template=<?php echo urlencode($template['name']); ?>" class="w-full bg-white/10 backdrop-blur-md text-white border border-white/20 py-4 rounded-2xl font-bold hover:bg-white/20 transition-all text-center">
                                        Live Preview
                                    </a>
                                </div>

                                <!-- Badges -->
                                <div class="absolute top-4 left-4 flex gap-2 z-10">
                                    <?php if ($template['badge']): ?>
                                        <span class="px-3 py-1 bg-purple-500 text-white text-[10px] font-bold rounded-full uppercase tracking-wider shadow-lg shadow-purple-500/30">
                                            <?php echo $template['badge']; ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="px-3 py-1 bg-black/40 backdrop-blur-md text-white text-[10px] font-bold rounded-full uppercase tracking-wider border border-white/10">
                                        <?php echo $template['price']; ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Template Info -->
                            <div class="mt-6 px-4 pb-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-bold text-white"><?php echo htmlspecialchars($template['name']); ?></h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i data-lucide="star" class="w-3 h-3 fill-current"></i>
                                        <span class="text-[10px] font-bold ml-1">4.9</span>
                                    </div>
                                </div>
                                <p class="text-gray-500 text-sm mb-4">
                                    <?php 
                                        $desc = "Professional layout for modern portfolios.";
                                        if($template['name'] == 'Studio') $desc = "Perfect for agencies and creative studios.";
                                        if($template['name'] == 'DevStack') $desc = "The ultimate choice for software engineers.";
                                        if($template['name'] == 'Vogue') $desc = "Clean, high-fashion aesthetic for influencers.";
                                        if($template['name'] == 'Blueprint') $desc = "Solid, corporate layout for consultants.";
                                        if($template['name'] == 'Luxe') $desc = "Premium, high-end design for top executives.";
                                        if($template['name'] == 'Mono') $desc = "Minimalist, monochromatic tech-focused design.";
                                        echo $desc;
                                    ?>
                                </p>
                                <div class="flex items-center gap-3">
                                    <div class="flex -space-x-2">
                                        <img class="w-6 h-6 rounded-full border-2 border-[#0a0a0f]" src="https://i.pravatar.cc/100?u=<?php echo $template['id']; ?>1" alt="">
                                        <img class="w-6 h-6 rounded-full border-2 border-[#0a0a0f]" src="https://i.pravatar.cc/100?u=<?php echo $template['id']; ?>2" alt="">
                                        <img class="w-6 h-6 rounded-full border-2 border-[#0a0a0f]" src="https://i.pravatar.cc/100?u=<?php echo $template['id']; ?>3" alt="">
                                    </div>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Used by <?php echo (1200 + ($template['id']*150)); ?>+ people</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Custom Request Banner -->
                <div class="mt-16 glass rounded-[3rem] p-10 relative overflow-hidden border border-white/5">
                    <div class="absolute top-0 right-0 p-12 opacity-5 pointer-events-none">
                        <i data-lucide="sparkles" class="w-64 h-64 text-white"></i>
                    </div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="text-center md:text-left">
                            <h2 class="text-3xl font-bold text-white font-display mb-2">Need something unique?</h2>
                            <p class="text-gray-400 font-medium">Our AI can generate a custom layout based on your specific industry and needs.</p>
                        </div>
                        <button class="bg-white text-black px-10 py-5 rounded-[2rem] font-bold hover:scale-105 active:scale-95 transition-all flex items-center gap-3 shrink-0">
                            <i data-lucide="wand-2" class="w-5 h-5"></i>
                            Generate Custom Template
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
