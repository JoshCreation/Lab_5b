<?php
require_once 'authenticate.php';
require_once 'User.php';
requireAuth();

if(!isset($_GET['matric'])) {
    header("Location: read.php");
    exit();
}

$user = new User();
$user->matric = $_GET['matric'];
$user_data = $user->readOne();

if(!$user_data) {
    header("Location: read.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Lab 5b</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h2 { text-align: center; margin-bottom: 30px; color: #333; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
        input, select { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 6px; font-size: 16px; transition: border-color 0.3s; }
        input:focus, select:focus { outline: none; border-color: #4facfe; }
        .btn-group { display: flex; gap: 10px; }
        button, .cancel-btn { flex: 1; padding: 12px; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; transition: transform 0.2s; text-align: center; text-decoration: none; }
        .update-btn { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
        .cancel-btn { background: #6c757d; color: white; }
        button:hover, .cancel-btn:hover { transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏️ Edit User</h2>
        
        <form method="POST" action="update.php">
            <input type="hidden" name="original_matric" value="<?php echo $user_data['matric']; ?>">
            
            <div class="form-group">
                <label for="matric">🎓 Matric Number:</label>
                <input type="text" id="matric" name="matric" value="<?php echo $user_data['matric']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="name">👤 Full Name:</label>
                <input type="text" id="name" name="name" value="<?php echo $user_data['name']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="role">🎯 Role:</label>
                <select id="role" name="role" required>
                    <option value="student" <?php echo $user_data['role'] == 'student' ? 'selected' : ''; ?>>Student</option>
                    <option value="lecturer" <?php echo $user_data['role'] == 'lecturer' ? 'selected' : ''; ?>>Lecturer</option>
                    <option value="admin" <?php echo $user_data['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="update-btn">✅ Update User</button>
                <a href="read.php" class="cancel-btn">❌ Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>