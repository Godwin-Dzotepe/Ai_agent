<?php
/**
 * Public Portfolio Viewer
 * Share URL: /portfolio.php?u=username OR /portfolio.php?id=123 OR /portfolio.php?slug=my-portfolio
 * 
 * This renders the complete portfolio for public viewing
 */

require_once 'db_connect.php';
require_once 'services/template_renderer.php';

$portfolio = null;
$error = null;

// Find portfolio by different methods
if (isset($_GET['id'])) {
    // By ID
    $stmt = $pdo->prepare("SELECT p.*, u.full_name as owner_name FROM portfolios p JOIN users u ON p.user_id = u.id WHERE p.id = ? AND p.status = 'published'");
    $stmt->execute([$_GET['id']]);
    $portfolio = $stmt->fetch();
    
} elseif (isset($_GET['slug'])) {
    // By slug (if available)
    $stmt = $pdo->prepare("SELECT p.*, u.full_name as owner_name FROM portfolios p JOIN users u ON p.user_id = u.id WHERE p.slug = ? AND p.status = 'published'");
    $stmt->execute([$_GET['slug']]);
    $portfolio = $stmt->fetch();
    
} elseif (isset($_GET['u'])) {
    // By username - get their latest published portfolio
    $stmt = $pdo->prepare("SELECT p.*, u.full_name as owner_name FROM portfolios p JOIN users u ON p.user_id = u.id WHERE u.email LIKE ? AND p.status = 'published' ORDER BY p.updated_at DESC LIMIT 1");
    $stmt->execute([$_GET['u'] . '%']);
    $portfolio = $stmt->fetch();
}

// Handle not found or unpublished
if (!$portfolio) {
    $error = "Portfolio not found or not published yet.";
}

// If found, render it
if ($portfolio && !$error) {
    $renderer = new TemplateRenderer();
    $renderer->loadPortfolio($portfolio);
    $html = $renderer->renderFullPage($portfolio['template_name']);
    
    // Output the complete portfolio HTML
    echo $html;
    exit;
}

// Error page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Not Found</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center">
    <div class="text-center px-6">
        <div class="w-24 h-24 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-2xl shadow-indigo-500/30">
            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M12 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h1 class="text-4xl font-bold text-white mb-4">Portfolio Not Found</h1>
        <p class="text-slate-400 text-lg mb-8 max-w-md mx-auto"><?php echo htmlspecialchars($error); ?></p>
        <a href="index.php" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            Create Your Portfolio
        </a>
    </div>
</body>
</html>
