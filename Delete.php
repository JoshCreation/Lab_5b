<?php
session_start();
require_once 'authenticate.php';
require_once 'User.php';
requireAuth();

if(isset($_GET['matric'])) {
    $user = new User();
    $user->matric = $_GET['matric'];
    
    if($user->delete()) {
        $_SESSION['success'] = "User deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete user.";
    }
}

header("Location: read.php");
?>