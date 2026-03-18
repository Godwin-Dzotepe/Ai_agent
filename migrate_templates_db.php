<?php
/**
 * Database Migration: Create templates table
 * Run this script to set up the templates table for template selection
 */

require_once __DIR__ . '/db_connect.php';

// Create templates table
$sql = "CREATE TABLE IF NOT EXISTS templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(100) NOT NULL UNIQUE,
    folder_name VARCHAR(100) NOT NULL,
    display_name VARCHAR(150) NOT NULL,
    preview_image VARCHAR(255),
    description TEXT,
    category VARCHAR(50) DEFAULT 'general',
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

try {
    $pdo->exec($sql);
    echo "Templates table created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage() . "\n";
}

// Populate templates table with available templates
$templates = [
    ['ai_modern', 'AI Modern', 'Modern AI-inspired design with clean aesthetics', 'creative'],
    ['arch_minimal', 'Architectural Minimal', 'Clean architectural-inspired minimalist design', 'minimal'],
    ['bauhaus', 'Bauhaus', 'Geometric Bauhaus-inspired design', 'creative'],
    ['bento', 'Bento Grid', 'Japanese bento box inspired grid layout', 'modern'],
    ['bento_box', 'Bento Box', 'Compact bento-style card layout', 'modern'],
    ['bold_typography', 'Bold Typography', 'Typography-focused design with bold fonts', 'typography'],
    ['creative', 'Creative', 'Vibrant and creative portfolio design', 'creative'],
    ['cyberpunk', 'Cyberpunk', 'Futuristic neon cyberpunk aesthetic', 'creative'],
    ['editorial', 'Editorial', 'Magazine-style editorial layout', 'editorial'],
    ['executive_suite', 'Executive Suite', 'Professional executive style design', 'professional'],
    ['gallery_grid', 'Gallery Grid', 'Photography-focused gallery layout', 'gallery'],
    ['glassmorphism', 'Glassmorphism', 'Modern glass-effect UI design', 'modern'],
    ['graphic_abstract', 'Graphic Abstract', 'Abstract graphic design style', 'creative'],
    ['luxury', 'Luxury', 'High-end luxury portfolio design', 'professional'],
    ['minimalist', 'Minimalist', 'Clean and simple minimalist design', 'minimal'],
    ['modern_dark', 'Modern Dark', 'Sleek dark mode modern design', 'modern'],
    ['neo_brutalism', 'Neo Brutalism', 'Bold neo-brutalist design style', 'creative'],
    ['neumorphism', 'Neumorphism', 'Soft UI neumorphic design', 'modern'],
    ['newspaper', 'Newspaper', 'Classic newspaper-inspired layout', 'editorial'],
    ['organic', 'Organic', 'Natural organic design elements', 'creative'],
    ['parallax', 'Parallax', 'Smooth parallax scrolling effects', 'modern'],
    ['product_showcase', 'Product Showcase', 'Product-focused showcase design', 'professional'],
    ['professional', 'Professional', 'Classic professional portfolio', 'professional'],
    ['studio_pro', 'Studio Pro', 'Professional studio design', 'professional'],
    ['swiss', 'Swiss Design', 'Clean Swiss/International style', 'minimal'],
    ['tech_terminal', 'Tech Terminal', 'Developer-focused terminal style', 'creative'],
    ['ultra_bold', 'Ultra Bold', 'Extra bold and impactful design', 'typography'],
    ['vertical', 'Vertical', 'Vertical navigation layout', 'modern'],
    ['vibrant_split', 'Vibrant Split', 'Colorful split-screen layout', 'creative'],
    ['vogue_editorial', 'Vogue Editorial', 'Fashion magazine editorial style', 'editorial'],
];

$insert = $pdo->prepare("INSERT IGNORE INTO templates (template_name, folder_name, display_name, description, category, sort_order) VALUES (?, ?, ?, ?, ?, ?)");

foreach ($templates as $index => $template) {
    $insert->execute([
        $template[0],
        $template[0],
        $template[1],
        $template[2],
        $template[3],
        $index
    ]);
}

echo "Inserted " . count($templates) . " templates into database.\n";

// Add template_id column to users table if not exists
try {
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS selected_template_id INT DEFAULT NULL");
    echo "Added selected_template_id column to users table.\n";
} catch (PDOException $e) {
    // Column might already exist or different error
    echo "Note: " . $e->getMessage() . "\n";
}

echo "\nMigration complete!\n";
