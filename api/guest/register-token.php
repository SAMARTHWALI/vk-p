<?php
/**
 * Guest User Token Registration API
 * POST /api/guest/register-token.php
 * 
 * Generates unique browser token for guest users
 * Creates entry in browser_users table
 * Logs app_open or website_visit action
 */

require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../utils/response.php';
require_once '../utils/token.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Method not allowed', 405);
}

// Get JSON input
$data = getJsonInput();

// Validate required fields
validateRequired($data, ['device_type', 'platform']);

// Sanitize inputs
$deviceType = sanitizeInput($data['device_type']);
$os = sanitizeInput($data['os'] ?? 'Unknown');
$platform = sanitizeInput($data['platform']);
$ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;

// Validate platform
if (!in_array($platform, ['app', 'web'])) {
    sendError('Invalid platform. Must be "app" or "web"', 400);
}

try {
    // Generate unique browser token
    $maxAttempts = 5;
    $browserToken = null;
    
    for ($i = 0; $i < $maxAttempts; $i++) {
        $token = generateBrowserToken();
        if (!browserTokenExists($pdo, $token)) {
            $browserToken = $token;
            break;
        }
    }
    
    if (!$browserToken) {
        sendError('Failed to generate unique token. Please try again.', 500);
    }
    
    // Insert into browser_users table
    $stmt = $pdo->prepare("
        INSERT INTO browser_users (browser_token, device_type, os, platform, ip_address)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([$browserToken, $deviceType, $os, $platform, $ipAddress]);
    
    // Log initial action (app_open or website_visit)
    $actionType = $platform === 'app' ? 'app_open' : 'website_visit';
    $sessionId = 'SESSION_' . bin2hex(random_bytes(16));
    
    $logStmt = $pdo->prepare("
        INSERT INTO user_log 
        (user_type, browser_token, action_type, platform, device_type, os, ip_address, session_id)
        VALUES ('guest', ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $logStmt->execute([
        $browserToken,
        $actionType,
        $platform,
        $deviceType,
        $os,
        $ipAddress,
        $sessionId
    ]);
    
    // Return success with browser token
    sendSuccess([
        'browser_token' => $browserToken,
        'session_id' => $sessionId,
        'message' => 'Guest user registered successfully'
    ], 'Token generated successfully', 201);
    
} catch (PDOException $e) {
    sendError('Database error: ' . $e->getMessage(), 500);
}
