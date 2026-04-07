<?php
/**
 * User Registration API
 * POST /api/user/register.php
 * 
 * Register new app user account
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
validateRequired($data, ['name', 'email', 'password']);

// Sanitize inputs
$name = sanitizeInput($data['name']);
$email = filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL);
$password = $data['password'];

// Validate email
if (!$email) {
    sendError('Invalid email format', 400);
}

// Validate password strength (minimum 6 characters)
if (strlen($password) < 6) {
    sendError('Password must be at least 6 characters long', 400);
}

try {
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM unique_users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        sendError('Email already registered', 409);
    }
    
    // Hash password
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    
    // Insert new user
    $insertStmt = $pdo->prepare("
        INSERT INTO unique_users (name, email, password_hash, status)
        VALUES (?, ?, ?, 'active')
    ");
    
    $insertStmt->execute([$name, $email, $passwordHash]);
    $userId = $pdo->lastInsertId();
    
    // Generate JWT token
    $token = generateJWT($userId, $email);
    
    // If browser_token provided, migrate guest data to registered user
    if (isset($data['browser_token']) && !empty($data['browser_token'])) {
        migrateGuestData($pdo, $userId, $data['browser_token']);
    }
    
    sendSuccess([
        'user_id' => $userId,
        'name' => $name,
        'email' => $email,
        'token' => $token
    ], 'User registered successfully', 201);
    
} catch (PDOException $e) {
    sendError('Database error: ' . $e->getMessage(), 500);
}
