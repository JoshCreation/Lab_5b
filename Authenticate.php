<?php
// Start session at the very beginning
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// AUTHENTICATION FUNCTIONS
function isLoggedIn() {
    return isset($_SESSION['user']);
}

function requireAuth() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

// LOGIN PROCESSING
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['matric']) && isset($_POST['password'])) {
    require_once 'User.php';
    
    $user = new User();
    $user->matric = trim($_POST['matric']);
    $user->password = $_POST['password'];
    
    $user_data = $user->login();
    
    if ($user_data) {
        $_SESSION['user'] = [
            'matric' => $user_data['matric'],
            'name' => $user_data['name'],
            'role' => $user_data['role']
        ];
        $_SESSION['success'] = "Login successful! Welcome, " . $user_data['name'] . "!";
        header("Location: read.php");
        exit();
    } else {
        $_SESSION['error'] = "Invalid matric number or password!";
        header("Location: login.php");
        exit();
    }
}
?>