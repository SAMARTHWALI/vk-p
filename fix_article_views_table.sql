-- Fix: Create article_views table with proper schema
-- This table tracks unique article views per user

USE vishwa_kannada_naadi;

-- Drop if exists to recreate with correct structure
DROP TABLE IF EXISTS article_views;

CREATE TABLE article_views (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_type ENUM('guest', 'registered') NOT NULL,
    user_id INT NULL COMMENT 'References unique_users.id if registered',
    browser_token VARCHAR(100) NULL COMMENT 'References browser_users.browser_token if guest',
    article_id INT NOT NULL COMMENT 'References articles.id',
    platform ENUM('app', 'web') DEFAULT 'app',
    device_type VARCHAR(50),
    os VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Indexes for performance
    INDEX idx_user_type (user_type),
    INDEX idx_user_id (user_id),
    INDEX idx_browser_token (browser_token),
    INDEX idx_article_id (article_id),
    INDEX idx_created_at (created_at),
    
    -- Unique constraint: one view per user per article
    UNIQUE KEY unique_view (user_type, user_id, browser_token, article_id),
    
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Tracks unique article views per user';

-- Verify
DESCRIBE article_views;
