-- ============================================================================
-- Vishva Kannada Naadi - Phase 2 News App Database Schema
-- ============================================================================
-- Purpose: Add new tables for mobile app user tracking and personalization
-- Database: vishwa_kannada_naadi (existing CMS database)
-- Date: February 16, 2026
-- 
-- IMPORTANT: This script ONLY creates NEW tables and modifies existing ones
--            It does NOT recreate existing CMS tables
-- ============================================================================

USE vishwa_kannada_naadi;

-- ============================================================================
-- TABLE 1: browser_users
-- Purpose: Track guest users (without registration) using browser tokens
-- ============================================================================

CREATE TABLE IF NOT EXISTS browser_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    browser_token VARCHAR(100) NOT NULL UNIQUE COMMENT 'Format: VKN_USER_XXXXXX',
    device_type VARCHAR(50) COMMENT 'Android, iOS, Desktop, Tablet',
    os VARCHAR(50) COMMENT 'Android 12, iOS 15, Windows 11, etc.',
    platform ENUM('app', 'web') NOT NULL COMMENT 'Mobile app or website',
    ip_address VARCHAR(45) COMMENT 'IPv4 or IPv6 address',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_active TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_browser_token (browser_token),
    INDEX idx_created_at (created_at),
    INDEX idx_platform (platform)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Guest users tracked by browser/app tokens';

-- ============================================================================
-- TABLE 2: unique_users
-- Purpose: Registered app users (separate from CMS staff_users)
-- ============================================================================

CREATE TABLE IF NOT EXISTS unique_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL COMMENT 'Bcrypt hashed password',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    
    UNIQUE KEY unique_email (email),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Registered public app users (not CMS staff)';

-- ============================================================================
-- TABLE 3: user_category_preferences
-- Purpose: Store user category selections for personalized recommendations
-- ============================================================================

CREATE TABLE IF NOT EXISTS user_category_preferences (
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

-- ============================================================================
-- TABLE 4: user_log
-- Purpose: UNIFIED behavioral tracking for ALL user interactions
-- This is the CENTRAL logging system for guest and registered users
-- ============================================================================

CREATE TABLE IF NOT EXISTS user_log (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_type ENUM('guest', 'registered') NOT NULL,
    user_id INT NULL COMMENT 'References unique_users.id if registered',
    browser_token VARCHAR(100) NULL COMMENT 'References browser_users.browser_token if guest',
    
    action_type VARCHAR(50) NOT NULL COMMENT 'app_open, website_visit, category_select, article_view, article_scroll, search, session_start',
    
    -- Removed article_id and category_id as per State-Based Tracking refactor (2026-02-17)
    
    platform ENUM('app', 'web') NOT NULL,
    device_type VARCHAR(50),
    os VARCHAR(50),
    browser_info VARCHAR(255) NULL COMMENT 'User agent string for web users',
    ip_address VARCHAR(45),
    session_id VARCHAR(100) COMMENT 'Unique session identifier',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Performance indexes (CRITICAL for recommendation queries)
    INDEX idx_browser_token (browser_token),
    INDEX idx_user_id (user_id),
    INDEX idx_action_type (action_type),
    INDEX idx_created_at (created_at),
    INDEX idx_session_id (session_id),
    
    -- Composite indexes for complex queries
    INDEX idx_composite_user_action (user_type, user_id, browser_token, action_type)
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Central unified tracking for all user interactions';

-- ============================================================================
-- MODIFY EXISTING TABLE: article_likes
-- Purpose: Add user tracking to existing like system
-- ============================================================================

-- Check if columns already exist before adding
SET @dbname = DATABASE();
SET @tablename = 'article_likes';

-- Add user_type column if it doesn't exist
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = 'user_type');

SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE article_likes ADD COLUMN user_type ENUM(''guest'', ''registered'') NULL AFTER article_id',
    'SELECT ''Column user_type already exists'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add user_id column if it doesn't exist
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = 'user_id');

SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE article_likes ADD COLUMN user_id INT NULL AFTER user_type COMMENT ''References unique_users.id if registered''',
    'SELECT ''Column user_id already exists'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add browser_token column if it doesn't exist
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND COLUMN_NAME = 'browser_token');

SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE article_likes ADD COLUMN browser_token VARCHAR(100) NULL AFTER user_id COMMENT ''References browser_users.browser_token if guest''',
    'SELECT ''Column browser_token already exists'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add unique constraint to prevent duplicate likes
-- Drop existing constraint if it exists
SET @constraint_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = @dbname AND TABLE_NAME = @tablename AND INDEX_NAME = 'unique_like');

SET @sql = IF(@constraint_exists > 0, 
    'ALTER TABLE article_likes DROP INDEX unique_like',
    'SELECT ''Constraint unique_like does not exist'' AS message');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add the unique constraint
ALTER TABLE article_likes 
ADD UNIQUE KEY unique_like (user_type, user_id, browser_token, article_id);

-- Add indexes for performance
ALTER TABLE article_likes 
ADD INDEX IF NOT EXISTS idx_user_type (user_type),
ADD INDEX IF NOT EXISTS idx_user_id (user_id),
ADD INDEX IF NOT EXISTS idx_browser_token (browser_token),
ADD INDEX IF NOT EXISTS idx_article_id (article_id);

-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================

-- Show all tables in database
SELECT 'All tables in database:' AS info;
SHOW TABLES;

-- Show structure of new tables
SELECT '\n\nStructure of browser_users:' AS info;
DESCRIBE browser_users;

SELECT '\n\nStructure of unique_users:' AS info;
DESCRIBE unique_users;

SELECT '\n\nStructure of user_category_preferences:' AS info;
DESCRIBE user_category_preferences;

SELECT '\n\nStructure of user_log:' AS info;
DESCRIBE user_log;

SELECT '\n\nModified structure of article_likes:' AS info;
DESCRIBE article_likes;

-- Show indexes on user_log (most critical table)
SELECT '\n\nIndexes on user_log table:' AS info;
SHOW INDEX FROM user_log;

-- ============================================================================
-- SAMPLE DATA FOR TESTING (Optional - comment out for production)
-- ============================================================================

-- Sample guest user
INSERT INTO browser_users (browser_token, device_type, os, platform, ip_address) 
VALUES ('VKN_USER_TEST123', 'Android', 'Android 12', 'app', '192.168.1.100')
ON DUPLICATE KEY UPDATE browser_token = browser_token;

-- Sample registered user
INSERT INTO unique_users (name, email, password_hash, status) 
VALUES ('Test User', 'testuser@example.com', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890', 'active')
ON DUPLICATE KEY UPDATE email = email;

-- Sample category preference (assuming category id 1 exists)
INSERT INTO user_category_preferences (user_type, browser_token, category_id, is_initial_selection)
VALUES ('guest', 'VKN_USER_TEST123', 1, TRUE)
ON DUPLICATE KEY UPDATE category_id = category_id;

-- Sample user log entry
INSERT INTO user_log (user_type, browser_token, action_type, platform, device_type, os, session_id)
VALUES ('guest', 'VKN_USER_TEST123', 'app_open', 'app', 'Android', 'Android 12', 'SESSION_' || UUID())
ON DUPLICATE KEY UPDATE action_type = action_type;

SELECT '\n\nSample data inserted successfully!' AS info;

-- ============================================================================
-- COMPLETION MESSAGE
-- ============================================================================

SELECT '
============================================================================
Phase 2 Database Schema Setup Complete!
============================================================================

New Tables Created:
✅ browser_users - Guest user tracking
✅ unique_users - Registered app users
✅ user_category_preferences - Category selections
✅ user_log - Unified behavioral tracking

Modified Tables:
✅ article_likes - Added user tracking columns

Existing Tables (Reused):
✅ categories - For category selection
✅ articles - For article content (already has view_count, like_count)
✅ media_library - For article images/videos
✅ staff_users - CMS staff (not used in app)

Next Steps:
1. Create PHP REST APIs for mobile app
2. Implement React Native app structure
3. Test guest user flow
4. Test registered user flow
5. Verify unified tracking system

============================================================================
' AS completion_message;
