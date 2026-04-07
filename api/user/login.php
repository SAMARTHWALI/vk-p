<?php
/**
 * User Login API
 * POST /api/user/login.php
 * 
 * Authenticate user and return JWT token
 */

require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../utils/response.php';
require_once '../utils/auth.php';
require_once '../utils/migration.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Method not allowed', 405);
}

// Get JSON input
$data = getJsonInput();

// Validate required fields
validateRequired($data, ['email', 'password']);

// Sanitize inputs
$email = filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL);
$password = $data['password'];

// Validate email
if (!$email) {
    sendError('Invalid email format', 400);
}

try {
    // Find user by email
    $stmt = $pdo->prepare("
        SELECT id, name, email, password_hash, status 
        FROM unique_users 
        WHERE email = ?
    ");
    
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        sendError('Invalid email or password', 401);
    }
    
    // Check if user is active
    if ($user['status'] !== 'active') {
        sendError('Account is inactive. Please contact support.', 403);
    }
    
    // Verify password
    if (!password_verify($password, $user['password_hash'])) {
        sendError('Invalid email or password', 401);
    }
    
    // Update last_login
    $updateStmt = $pdo->prepare("
        UPDATE unique_users 
        SET last_login = CURRENT_TIMESTAMP 
        WHERE id = ?
    ");
    $updateStmt->execute([$user['id']]);
    
    // Generate JWT token
    $token = generateJWT($user['id'], $user['email']);
    
    // If browser_token provided, migrate guest data to registered user
    if (isset($data['browser_token']) && !empty($data['browser_token'])) {
        migrateGuestData($pdo, $user['id'], $data['browser_token']);
    }
    
    sendSuccess([
        'user_id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'token' => $token
    ], 'Login successful');
    
} catch (PDOException $e) {
    sendError('Database error: ' . $e->getMessage(), 500);
}
