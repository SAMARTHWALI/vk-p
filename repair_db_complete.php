<?php
/**
 * Comprehensive Database Repair and Initialization Script
 * Recreates all tables for the Vishva Kannada Naadi Project (Phase 1 & 2)
 */

$host = '127.0.0.1';
$dbname = 'vkn_new';
$username = 'root';
$password = '';

try {
    // 1. Connection
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connection to MySQL successful.\n";

    // 2. Recreate Database (Clean Start)
    echo "Recreating database '$dbname'...\n";
    $pdo->exec("DROP DATABASE IF EXISTS $dbname");
    $pdo->exec("CREATE DATABASE $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE $dbname");
    echo "Database created and selected.\n";

    // 3. Create Core Tables (Phase 1)
    echo "Creating Core Tables...\n";

    // Categories
    $pdo->exec("
        CREATE TABLE categories (
            id INT PRIMARY KEY AUTO_INCREMENT,
            category_name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL UNIQUE,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Staff Users
    $pdo->exec("
        CREATE TABLE staff_users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'editor', 'author') DEFAULT 'author',
            status TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Articles
    $pdo->exec("
        CREATE TABLE articles (
            id INT PRIMARY KEY AUTO_INCREMENT,
            category_id INT,
            author_id INT,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL UNIQUE,
            content TEXT,
            excerpt TEXT,
            featured_image VARCHAR(255),
            video_url VARCHAR(255),
            video_type ENUM('youtube', 'upload', 'none') DEFAULT 'none',
            status ENUM('draft', 'published', 'scheduled') DEFAULT 'draft',
            view_count INT DEFAULT 0,
            like_count INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
            FOREIGN KEY (author_id) REFERENCES staff_users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Article Likes (existing structure modified later for Phase 2)
    $pdo->exec("
        CREATE TABLE article_likes (
            id INT PRIMARY KEY AUTO_INCREMENT,
            article_id INT NOT NULL,
            user_type ENUM('guest', 'registered') NULL,
            user_id INT NULL,
            browser_token VARCHAR(100) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
            UNIQUE KEY unique_like (user_type, user_id, browser_token, article_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Article Views (for Phase 2 uniqueness)
    $pdo->exec("
        CREATE TABLE article_views (
            id INT PRIMARY KEY AUTO_INCREMENT,
            article_id INT NOT NULL,
            user_type ENUM('guest', 'registered') NULL,
            user_id INT NULL,
            browser_token VARCHAR(100) NULL,
            platform ENUM('app', 'web'),
            device_type VARCHAR(50),
            os VARCHAR(50),
            ip_address VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
            UNIQUE KEY unique_view (user_type, user_id, browser_token, article_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    echo "Core Tables created.\n";

    // 4. Create Phase 2 Tables
    echo "Creating Phase 2 Tables...\n";

    // browser_users
    $pdo->exec("
        CREATE TABLE browser_users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            browser_token VARCHAR(100) NOT NULL UNIQUE,
            device_type VARCHAR(50),
            os VARCHAR(50),
            platform ENUM('app', 'web') NOT NULL,
            ip_address VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_active TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // unique_users
    $pdo->exec("
        CREATE TABLE unique_users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            status ENUM('active', 'inactive') DEFAULT 'active'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // user_category_preferences
    $pdo->exec("
        CREATE TABLE user_category_preferences (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_type ENUM('guest', 'registered') NOT NULL,
            user_id INT NULL,
            browser_token VARCHAR(100) NULL,
            category_id INT NOT NULL,
            is_initial_selection BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES unique_users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // user_log
    $pdo->exec("
        CREATE TABLE user_log (
            id BIGINT PRIMARY KEY AUTO_INCREMENT,
            user_type ENUM('guest', 'registered') NOT NULL,
            user_id INT NULL,
            browser_token VARCHAR(100) NULL,
            action_type VARCHAR(50) NOT NULL,
            article_id INT NULL,
            category_id INT NULL,
            search_query VARCHAR(255) NULL,
            stay_duration INT NULL, -- in seconds
            viewed_articles JSON NULL,
            viewed_categories JSON NULL,
            liked_articles JSON NULL,
            platform ENUM('app', 'web') NOT NULL,
            device_type VARCHAR(50),
            os VARCHAR(50),
            browser_info VARCHAR(255),
            ip_address VARCHAR(45),
            session_id VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    echo "Phase 2 Tables created.\n";

    // 5. Seed Data
    echo "Seeding Data...\n";

    // Default Admin
    $adminPass = password_hash('password', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO staff_users (name, username, email, password, role, status) VALUES ('System Admin', 'admin', 'admin@vishwakkannada.com', '$adminPass', 'admin', 1)");
    $adminId = $pdo->lastInsertId();
    echo "Seed: Created admin user (admin@vishwakkannada.com / password).\n";

    // Categories
    $categories = [
        ['Politics', 'politics', 'Current political news and analysis.'],
        ['Sports', 'sports', 'Live scores, matches and sports updates.'],
        ['Entertainment', 'entertainment', 'Cinema, celebrities and lifestyle.'],
        ['Technology', 'technology', 'Latest gadgets, software and innovations.'],
        ['Health', 'health', 'Wellness, fitness and medical news.'],
        ['Business', 'business', 'Economy, stock market and finance.'],
        ['Karnataka', 'karnataka', 'Regional news from across Karnataka.'],
        ['India', 'india', 'National headlines and stories.'],
        ['World', 'world', 'International news and events.']
    ];

    $catStmt = $pdo->prepare("INSERT INTO categories (category_name, slug, description) VALUES (?, ?, ?)");
    foreach ($categories as $cat) {
        $catStmt->execute($cat);
    }
    echo "Seed: Created 9 categories.\n";

    // Articles (some samples)
    $allCats = $pdo->query("SELECT id, category_name FROM categories")->fetchAll();
    $articleStmt = $pdo->prepare("INSERT INTO articles (category_id, author_id, title, slug, content, status, created_at) VALUES (?, ?, ?, ?, ?, 'published', NOW())");

    foreach ($allCats as $cat) {
        for ($i = 1; $i <= 2; $i++) {
            $title = "Sample News in {$cat['category_name']} Part $i";
            $slug = strtolower(str_replace(' ', '-', $title)) . '-' . rand(1000, 9999);
            $content = "<p>This is a high-quality sample article for the <strong>{$cat['category_name']}</strong> section.</p>";
            $articleStmt->execute([$cat['id'], $adminId, $title, $slug, $content]);
        }
    }
    echo "Seed: Created sample articles for all categories.\n";

    echo "\nDATABASE REPAIR SUCCESSFUL!\n";

} catch (Exception $e) {
    die("ERROR: " . $e->getMessage() . "\n");
}
?>
