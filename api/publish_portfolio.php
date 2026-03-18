<?php
/**
 * Publish Portfolio API
 * POST /api/publish_portfolio.php
 * 
 * Publishes a portfolio and generates a shareable URL
 */

session_start();
require_once __DIR__ . '/../db_connect.php';

header('Content-Type: application/json');

// Check authentication
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

// Get portfolio ID from POST or GET
$portfolio_id = $_POST['portfolio_id'] ?? $_GET['portfolio_id'] ?? null;

if (!$portfolio_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Portfolio ID required']);
    exit;
}

// Verify ownership
$stmt = $pdo->prepare("SELECT * FROM portfolios WHERE id = ? AND user_id = ?");
$stmt->execute([$portfolio_id, $_SESSION['user_id']]);
$portfolio = $stmt->fetch();

if (!$portfolio) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'Portfolio not found or access denied']);
    exit;
}

// Generate slug if not exists
$slug = $portfolio['slug'];
if (empty($slug)) {
    // Create slug from title or generate random
    $base_slug = !empty($portfolio['title']) 
        ? strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $portfolio['title'])) 
        : 'portfolio';
    $base_slug = trim($base_slug, '-');
    
    // Add random suffix to ensure uniqueness
    $slug = $base_slug . '-' . substr(uniqid(), -6);
    
    // Make sure it's unique
    $check = $pdo->prepare("SELECT id FROM portfolios WHERE slug = ?");
    $check->execute([$slug]);
    while ($check->fetch()) {
        $slug = $base_slug . '-' . substr(uniqid(), -6);
        $check->execute([$slug]);
    }
}

// Update portfolio status to published and set slug
$update = $pdo->prepare("UPDATE portfolios SET status = 'published', slug = ? WHERE id = ?");
$update->execute([$slug, $portfolio_id]);

// Generate shareable URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$base_url = $protocol . '://' . $host . dirname($_SERVER['REQUEST_URI'], 2);

$share_urls = [
    'by_slug' => $base_url . '/portfolio.php?slug=' . $slug,
    'by_id' => $base_url . '/portfolio.php?id=' . $portfolio_id,
    'short' => $base_url . '/p/' . $slug, // If you set up URL rewriting
];

echo json_encode([
    'success' => true,
    'message' => 'Portfolio published successfully!',
    'portfolio_id' => $portfolio_id,
    'slug' => $slug,
    'urls' => $share_urls,
    'primary_url' => $share_urls['by_slug']
]);
