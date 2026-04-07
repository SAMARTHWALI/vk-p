-- Quick fix: Ensure user_category_preferences table has correct structure
-- Run this in phpMyAdmin SQL tab

USE vishwa_kannada_naadi;

-- Drop and recreate the table with correct structure
DROP TABLE IF EXISTS user_category_preferences;

CREATE TABLE user_category_preferences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_type ENUM('guest', 'registered') NOT NULL,
    user_id INT NULL COMMENT 'References unique_users.id if registered',
    browser_token VARCHAR(100) NULL COMMENT 'References browser_users.browser_token if guest',
    category_id INT NOT NULL COMMENT 'References categories.id',
    is_initial_selection BOOLEAN DEFAULT FALSE COMMENT 'TRUE if selected during first-time setup',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_browser_token (browser_token),
    INDEX idx_category_id (category_id),
    INDEX idx_user_type (user_type),
    INDEX idx_composite_user (user_type, user_id, browser_token),
    
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES unique_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='User category preferences for personalization';

-- Verify structure
DESCRIBE user_category_preferences;
