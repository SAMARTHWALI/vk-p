<?php
/**
 * Personalized Article Feed API
 * GET /api/articles/feed.php
 * 
 * Returns personalized article recommendations based on:
 * - Initial category selections
 * - Past article views
 * - Liked articles
 * - Category interaction history
 */

require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../utils/response.php';
require_once '../utils/token.php';

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError('Method not allowed', 405);
}

// Get user identifier from query parameters
$browserToken = $_GET['browser_token'] ?? null;
$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = isset($_GET['limit']) ? min(50, max(1, (int)$_GET['limit'])) : 20;
$offset = ($page - 1) * $limit;
$feedType = $_GET['type'] ?? 'recommended';

// Determine user type
if ($userId) {
    $userType = 'registered';
    $userIdentifier = ['type' => 'registered', 'user_id' => $userId, 'browser_token' => null];
} elseif ($browserToken) {
    $userType = 'guest';
    $userIdentifier = ['type' => 'guest', 'user_id' => null, 'browser_token' => $browserToken];
} else {
    sendError('Either browser_token or user_id is required', 400);
}

try {
    if ($feedType === 'latest' || $feedType === 'trending') {
        $orderBy = $feedType === 'trending' ? 'a.view_count DESC, a.like_count DESC' : 'a.created_at DESC';
        
        $articlesStmt = $pdo->prepare("
            SELECT 
                a.id,
                a.title,
                a.slug,
                a.content,
                a.featured_image,
                a.video_url,
                a.category_id,
                c.category_name as category_name,
                a.view_count,
                a.like_count,
                a.created_at,
                a.updated_at
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE a.status = 'published'
            ORDER BY $orderBy
            LIMIT ? OFFSET ?
        ");
        
        $articlesStmt->bindValue(1, $limit, PDO::PARAM_INT);
        $articlesStmt->bindValue(2, $offset, PDO::PARAM_INT);
        $articlesStmt->execute();
        $articles = $articlesStmt->fetchAll();
        $recommendationType = $feedType;
    } else {
        // STEP 1: Get user's category preferences
        $categoryStmt = $pdo->prepare("
            SELECT category_id 
            FROM user_category_preferences 
            WHERE user_type = ? 
            AND " . ($userType === 'guest' ? 'browser_token' : 'user_id') . " = ?
        ");
        
        $categoryStmt->execute([
            $userType,
            $userType === 'guest' ? $browserToken : $userId
        ]);
        
        $preferredCategories = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);
        
        // If no preferences, return latest articles from all categories
    if (empty($preferredCategories)) {
        $articlesStmt = $pdo->prepare("
            SELECT 
                a.id,
                a.title,
                a.slug,
                a.content,
                a.featured_image,
                a.video_url,
                a.category_id,
                c.category_name as category_name,
                a.view_count,
                a.like_count,
                a.created_at,
                a.updated_at
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE a.status = 'published'
            ORDER BY a.created_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $articlesStmt->execute([$limit, $offset]);
        $articles = $articlesStmt->fetchAll();
        
        $recommendationType = 'latest_all';
    } else {
        // STEP 2: Analyze user behavior from article_views and article_likes tables
        
        // Get viewed articles and their categories
        $viewedArticlesStmt = $pdo->prepare("
            SELECT av.article_id, a.category_id 
            FROM article_views av
            JOIN articles a ON av.article_id = a.id
            WHERE av.user_type = ? 
            AND " . ($userType === 'guest' ? 'av.browser_token' : 'av.user_id') . " = ?
        ");
        $viewedArticlesStmt->execute([
            $userType,
            $userType === 'guest' ? $browserToken : $userId
        ]);
        $viewedData = $viewedArticlesStmt->fetchAll(PDO::FETCH_ASSOC);
        
        $viewedArticleIds = array_column($viewedData, 'article_id');
        $viewedCategoryIds = array_column($viewedData, 'category_id');
        
        // Get liked articles and their categories
        $likedArticlesStmt = $pdo->prepare("
            SELECT al.article_id, a.category_id 
            FROM article_likes al
            JOIN articles a ON al.article_id = a.id
            WHERE al.user_type = ? 
            AND " . ($userType === 'guest' ? 'al.browser_token' : 'al.user_id') . " = ?
        ");
        $likedArticlesStmt->execute([
            $userType,
            $userType === 'guest' ? $browserToken : $userId
        ]);
        $likedData = $likedArticlesStmt->fetchAll(PDO::FETCH_ASSOC);
        
        $likedArticleIds = array_column($likedData, 'article_id');
        $likedCategoryIds = array_column($likedData, 'category_id');
        
        // STEP 3: Calculate category scores
        // Initial preferences: 10 points, Viewed categories: +1 point, Liked categories: +5 points
        $categoryScores = [];
        
        // Add initial category preferences (base score: 10)
        foreach ($preferredCategories as $catId) {
            $categoryScores[$catId] = 10;
        }
        
        // Add points for viewed categories (+1 per view)
        foreach ($viewedCategoryIds as $catId) {
            if (!isset($categoryScores[$catId])) $categoryScores[$catId] = 0;
            $categoryScores[$catId] += 1;
        }
        
        // Add points for liked categories (+5 per like)
        foreach ($likedCategoryIds as $catId) {
            if (!isset($categoryScores[$catId])) $categoryScores[$catId] = 0;
            $categoryScores[$catId] += 5;
        }
        
        arsort($categoryScores); // Sort by score (highest first)
        
        // STEP 4: Build personalized feed query
        $categoryIds = !empty($categoryScores) ? array_keys($categoryScores) : $preferredCategories;
        
        // Safety check: ensure we have categories to query
        if (empty($categoryIds)) {
            // No preferences and no behavior - return empty feed
            sendSuccess([
                'articles' => [],
                'page' => $page,
                'limit' => $limit,
                'total' => 0,
                'has_more' => false
            ], 'No category preferences set');
        }
        
        // Build exclusion clause for viewed articles
        $excludeClause = "";
        $queryParams = $categoryIds;
        
        if (!empty($viewedArticleIds)) {
            // Limit exclusion to last 100 viewed articles to prevent query bloat
            $recentViewed = array_slice($viewedArticleIds, -100);
            $excludePlaceholders = str_repeat('?,', count($recentViewed) - 1) . '?';
            $excludeClause = "AND a.id NOT IN ($excludePlaceholders)";
            $queryParams = array_merge($queryParams, $recentViewed);
        }
        
        // Add limit and offset to params
        $queryParams[] = $limit;
        $queryParams[] = $offset;
        
        // Build category IN clause
        $categoryPlaceholders = str_repeat('?,', count($categoryIds) - 1) . '?';
        
        // Get articles from scored categories, excluding viewed ones
        $articlesSql = "
            SELECT 
                a.id,
                a.title,
                a.slug,
                a.content,
                a.featured_image,
                a.video_url,
                a.category_id,
                c.category_name as category_name,
                a.view_count,
                a.like_count,
                a.created_at,
                a.updated_at
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE a.status = 'published'
            AND a.category_id IN ($categoryPlaceholders)
            $excludeClause
            ORDER BY 
                CASE 
                    WHEN a.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1
                    ELSE 2
                END,
                a.created_at DESC
            LIMIT ? OFFSET ?
        ";
        
        $articlesStmt = $pdo->prepare($articlesSql);
        $articlesStmt->execute($queryParams);
        $articles = $articlesStmt->fetchAll();
        $recommendationType = 'personalized';
        
        // FALLBACK: If personalized query returned no articles, fallback to latest global
        if (empty($articles)) {
            $fallbackStmt = $pdo->prepare("
                SELECT 
                    a.id,
                    a.title,
                    a.slug,
                    a.content,
                    a.featured_image,
                    a.video_url,
                    a.category_id,
                    c.category_name as category_name,
                    a.view_count,
                    a.like_count,
                    a.created_at,
                    a.updated_at
                FROM articles a
                LEFT JOIN categories c ON a.category_id = c.id
                WHERE a.status = 'published'
                ORDER BY a.created_at DESC
                LIMIT ? OFFSET ?
            ");
            $fallbackStmt->bindValue(1, $limit, PDO::PARAM_INT);
            $fallbackStmt->bindValue(2, $offset, PDO::PARAM_INT);
            $fallbackStmt->execute();
            $articles = $fallbackStmt->fetchAll();
            $recommendationType = 'fallback_latest';
        }
        }
    }
    
    // STEP 5: Check which articles user has liked and enrich data
    if (!empty($articles)) {
        $articleIds = array_column($articles, 'id');
        $likePlaceholders = str_repeat('?,', count($articleIds) - 1) . '?';
        
        $likedStmt = $pdo->prepare("
            SELECT article_id 
            FROM article_likes 
            WHERE user_type = ? 
            AND " . ($userType === 'guest' ? 'browser_token' : 'user_id') . " = ?
            AND article_id IN ($likePlaceholders)
        ");
        
        $likedStmt->execute(array_merge(
            [$userType, $userType === 'guest' ? $browserToken : $userId],
            $articleIds
        ));
        
        $dbLikedArticleIds = $likedStmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Helper to get base URL
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
        // Safe access to HTTP_HOST with fallback for tests/CLI
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        
        // Determine script path (assuming API is in /api/articles, we need root)
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '/api/articles/feed.php');
        $basePath = str_replace('/api/articles', '', $scriptDir);
        $baseUrl = "$protocol://$host" . rtrim($basePath, '/') . "/";

        // Add is_liked flag and enrich each article
        foreach ($articles as &$article) {
            $article['is_liked'] = in_array($article['id'], $dbLikedArticleIds);
            
            // Truncate content for preview (first 200 characters)
            if (isset($article['content'])) {
                $article['content_preview'] = mb_substr(strip_tags($article['content']), 0, 200) . '...';
                unset($article['content']); // Remove full content from feed
            }
        }
    }
    
    sendSuccess([
        'articles' => $articles,
        'page' => $page,
        'limit' => $limit,
        'total' => count($articles),
        'has_more' => count($articles) >= $limit,
        'recommendation_type' => $recommendationType
    ], 'Articles retrieved successfully');
    
} catch (PDOException $e) {
    sendError('Database error: ' . $e->getMessage(), 500);
}

