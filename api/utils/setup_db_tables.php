<?php
require_once __DIR__ . '/../config/database.php';

try {
    echo "Creating missing tables...\n";
    
    // 1. browser_users
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS browser_users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            browser_token VARCHAR(100) NOT NULL UNIQUE COMMENT 'Format: VKN_USER_XXXXXX',
            device_type VARCHAR(50),
            os VARCHAR(50),
            platform ENUM('app', 'web') NOT NULL,
            ip_address VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_active TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_browser_token (browser_token),
            INDEX idx_created_at (created_at),
            INDEX idx_platform (platform)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "Table 'browser_users' check/create done.\n";
    
    // 2. unique_users
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS unique_users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            UNIQUE KEY unique_email (email),
            INDEX idx_status (status),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "Table 'unique_users' check/create done.\n";
    
    // 3. user_category_preferences
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS user_category_preferences (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_type ENUM('guest', 'registered') NOT NULL,
            user_id INT NULL,
            browser_token VARCHAR(100) NULL,
            category_id INT NOT NULL,
            is_initial_selection BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user_id (user_id),
            INDEX idx_browser_token (browser_token),
            INDEX idx_category_id (category_id),
            INDEX idx_user_type (user_type),
            INDEX idx_composite_user (user_type, user_id, browser_token),
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "Table 'user_category_preferences' check/create done.\n";
    
    // 4. user_log
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS user_log (
            id BIGINT PRIMARY KEY AUTO_INCREMENT,
            user_type ENUM('guest', 'registered') NOT NULL,
            user_id INT NULL,
            browser_token VARCHAR(100) NULL,
            action_type VARCHAR(50) NOT NULL,
            article_id INT NULL,
            category_id INT NULL,
            platform ENUM('app', 'web') NOT NULL,
            device_type VARCHAR(50),
            os VARCHAR(50),
            browser_info VARCHAR(255) NULL,
            ip_address VARCHAR(45),
            session_id VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_browser_token (browser_token),
            INDEX idx_user_id (user_id),
            INDEX idx_action_type (action_type),
            INDEX idx_created_at (created_at),
            INDEX idx_article_id (article_id),
            INDEX idx_category_id (category_id),
            INDEX idx_session_id (session_id),
            INDEX idx_composite_user_action (user_type, user_id, browser_token, action_type),
            INDEX idx_user_article (user_type, user_id, browser_token, article_id),
            INDEX idx_user_category (user_type, user_id, browser_token, category_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "Table 'user_log' check/create done.\n";
    
    echo "All tables created successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
