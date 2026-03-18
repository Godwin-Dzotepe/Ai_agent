<?php
/**
 * Record Share API
 * POST /api/record_share.php
 * 
 * Records when a user shares their portfolio
 */

session_start();
require_once __DIR__ . '/../db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$portfolio_id = $_POST['portfolio_id'] ?? $_GET['portfolio_id'] ?? null;

if (!$portfolio_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Portfolio ID required']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM portfolios WHERE id = ? AND user_id = ?");
$stmt->execute([$portfolio_id, $_SESSION['user_id']]);
$portfolio = $stmt->fetch();

if (!$portfolio) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'Portfolio not found or access denied']);
    exit;
}

$update = $pdo->prepare("UPDATE portfolios SET shares = shares + 1 WHERE id = ?");
$update->execute([$portfolio_id]);

echo json_encode([
    'success' => true,
    'message' => 'Share recorded',
    'portfolio_id' => $portfolio_id
]);
