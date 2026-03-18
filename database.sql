CREATE DATABASE IF NOT EXISTS portfoliai_db;
USE portfoliai_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS portfolios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    template_name VARCHAR(50) NOT NULL,
    title VARCHAR(255),
    description TEXT,
    cta_text VARCHAR(100),
    p1_title VARCHAR(255),
    p1_desc TEXT,
    p2_title VARCHAR(255),
    p2_desc TEXT,
    primary_color VARCHAR(20) DEFAULT '#6366f1',
    status ENUM('draft', 'published') DEFAULT 'draft',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    category VARCHAR(50),
    badge VARCHAR(20),
    price VARCHAR(20) DEFAULT 'Free',
    preview_class VARCHAR(50)
);

-- Insert some default templates
INSERT INTO templates (name, category, badge, price, preview_class) VALUES
('Minimal', 'minimal', 'Popular', 'Free', 'preview-minimal'),
('Creative', 'creative', 'New', 'Free', 'preview-creative'),
('Corporate', 'corporate', NULL, 'Pro', 'preview-corporate'),
('Modern', 'modern', 'Pro', 'Pro', 'preview-modern'),
('Elegant', 'minimal', NULL, 'Free', 'preview-elegant'),
('Bold', 'creative', NULL, 'Pro', 'preview-bold');
