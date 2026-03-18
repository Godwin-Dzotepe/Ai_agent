<?php
/**
 * Database Migration for Enhanced Portfolio Content
 * Run this once to update the database schema
 */

require_once 'db_connect.php';

echo "<h1>Database Migration - Enhanced Portfolio Support</h1>\n";
echo "<pre>\n";

try {
    // 1. Add content_json column if not exists
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'content_json'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN content_json LONGTEXT NULL AFTER linkedin");
        echo "✓ Added content_json column\n";
    } else {
        echo "→ content_json column already exists\n";
    }
    
    // 2. Add about_text column if not exists
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'about_text'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN about_text TEXT NULL AFTER description");
        echo "✓ Added about_text column\n";
    } else {
        echo "→ about_text column already exists\n";
    }
    
    // 3. Add created_at column if not exists
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'created_at'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "✓ Added created_at column\n";
    } else {
        echo "→ created_at column already exists\n";
    }
    
    // 4. Add hero_image column
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'hero_image'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN hero_image VARCHAR(500) NULL AFTER content_json");
        echo "✓ Added hero_image column\n";
    } else {
        echo "→ hero_image column already exists\n";
    }
    
    // 5. Add profile_image column
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'profile_image'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN profile_image VARCHAR(500) NULL AFTER hero_image");
        echo "✓ Added profile_image column\n";
    } else {
        echo "→ profile_image column already exists\n";
    }
    
    // 6. Add slug column for shareable URLs
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'slug'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN slug VARCHAR(100) UNIQUE NULL AFTER id");
        echo "✓ Added slug column\n";
    } else {
        echo "→ slug column already exists\n";
    }
    
    // 7. Add views counter
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'views'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN views INT DEFAULT 0 AFTER status");
        echo "✓ Added views column\n";
    } else {
        echo "→ views column already exists\n";
    }
    
    // 7b. Add shares counter
    $stmt = $pdo->query("SHOW COLUMNS FROM portfolios LIKE 'shares'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE portfolios ADD COLUMN shares INT DEFAULT 0 AFTER views");
        echo "✓ Added shares column\n";
    } else {
        echo "→ shares column already exists\n";
    }
    
    // 8. Create generated_images table for tracking AI images
    $pdo->exec("CREATE TABLE IF NOT EXISTS generated_images (
        id INT AUTO_INCREMENT PRIMARY KEY,
        portfolio_id INT NOT NULL,
        image_type VARCHAR(50) NOT NULL,
        image_url VARCHAR(500) NOT NULL,
        prompt TEXT,
        generation_method VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (portfolio_id) REFERENCES portfolios(id) ON DELETE CASCADE
    )");
    echo "✓ Created/verified generated_images table\n";
    
    // 9. Create portfolio_sections table for structured content
    $pdo->exec("CREATE TABLE IF NOT EXISTS portfolio_sections (
        id INT AUTO_INCREMENT PRIMARY KEY,
        portfolio_id INT NOT NULL,
        section_type VARCHAR(50) NOT NULL,
        section_order INT DEFAULT 0,
        title VARCHAR(255),
        content TEXT,
        settings JSON,
        is_visible BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (portfolio_id) REFERENCES portfolios(id) ON DELETE CASCADE
    )");
    echo "✓ Created/verified portfolio_sections table\n";
    
    // 10. Ensure settings table exists with required keys
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "✓ Created/verified settings table\n";
    
    // 11. Add default API key entries if not exist
    $keys = ['gemini_api_key', 'stability_api_key', 'unsplash_api_key'];
    foreach ($keys as $key) {
        $stmt = $pdo->prepare("SELECT id FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        if ($stmt->rowCount() == 0) {
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, '')");
            $stmt->execute([$key]);
            echo "✓ Added setting: $key\n";
        }
    }
    
    echo "\n✅ Database migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "</pre>\n";
echo "<p><a href='user_dashboard.php'>← Back to Dashboard</a></p>";
