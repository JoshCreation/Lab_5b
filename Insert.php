<?php
session_start();
require_once 'User.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = new User();
    
    $user->matric = trim($_POST['matric']);
    $user->name = trim($_POST['name']);
    $user->password = $_POST['password'];
    $user->role = $_POST['role'];
    
    // Validation
    if(empty($user->matric) || empty($user->name) || empty($user->password) || empty($user->role)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: register_form.php");
        exit();
    }
    
    // Check if matric exists
    if($user->matricExists()) {
        $_SESSION['error'] = "Matric number already exists!";
        header("Location: register_form.php");
        exit();
    }
    
    // Create user
    if($user->create()) {
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: login.php");
    } else {
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: register_form.php");
    }
} else {
    header("Location: register_form.php");
}
?>