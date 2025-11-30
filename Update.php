<?php
session_start();
require_once 'authenticate.php';
require_once 'User.php';
requireAuth();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = new User();
    
    $original_matric = $_POST['original_matric'];
    $user->matric = trim($_POST['matric']);
    $user->name = trim($_POST['name']);
    $user->role = $_POST['role'];
    
    // Check if matric changed and exists
    if($original_matric != $user->matric) {
        $existing_user = new User();
        $existing_user->matric = $user->matric;
        if($existing_user->matricExists()) {
            $_SESSION['error'] = "Matric number already exists!";
            header("Location: update_form.php?matric=" . $original_matric);
            exit();
        }
    }
    
    if($user->update()) {
        $_SESSION['success'] = "User updated successfully!";
    } else {
        $_SESSION['error'] = "Failed to update user.";
    }
    
    header("Location: read.php");
} else {
    header("Location: read.php");
}
?>