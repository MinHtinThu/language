<?php
header('Content-Type: application/json');

// Get POST data
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$role = isset($_POST['role']) ? $_POST['role'] : '';

// Validate input
if (empty($username) || empty($password) || empty($role)) {
    echo json_encode(['status' => false, 'message' => 'All fields are required']);
    exit;
}

if (!in_array($role, ['student', 'staff'])) {
    echo json_encode(['status' => false, 'message' => 'Invalid role selected']);
    exit;
}

// Read existing users
$usersFile = '../data/users.json';
$users = [];

if (file_exists($usersFile)) {
    $users = json_decode(file_get_contents($usersFile), true);
}

// Check if username already exists
foreach ($users as $user) {
    if ($user['username'] === $username) {
        echo json_encode(['status' => false, 'message' => 'Username already exists']);
        exit;
    }
}

// Add new user
$newUser = [
    'username' => $username,
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'role' => $role
];

$users[] = $newUser;

// Save to file
if (file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT))) {
    echo json_encode(['status' => true, 'message' => 'Registration successful']);
} else {
    echo json_encode(['status' => false, 'message' => 'Failed to register user']);
}