<?php
require_once 'authenticate.php';
require_once 'User.php';
requireAuth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Lab 5b</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .header { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; display: flex; justify-content: between; align-items: center; }
        h2 { color: #333; }
        .user-info { color: #666; }
        .logout-btn { background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .logout-btn:hover { background: #c82333; }
        .message { padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; }
        .success { background: #efe; color: #363; border: 1px solid #cfc; }
        .error { background: #fee; color: #c33; border: 1px solid #fcc; }
        table { width: 100%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        tr:hover { background: #f8f9fa; }
        .action-btn { padding: 8px 15px; text-decoration: none; border-radius: 5px; margin-right: 5px; display: inline-block; }
        .edit-btn { background: #28a745; color: white; }
        .edit-btn:hover { background: #218838; }
        .delete-btn { background: #dc3545; color: white; }
        .delete-btn:hover { background: #c82333; }
        .add-btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }
        .add-btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h2>👥 User Management Dashboard</h2>
            <div class="user-info">
                Welcome, <?php echo $_SESSION['user']['name']; ?>! 
                (<?php echo $_SESSION['user']['role']; ?>)
            </div>
        </div>
        <a href="logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <?php
    if(isset($_SESSION['success'])) {
        echo '<div class="message success">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }
    if(isset($_SESSION['error'])) {
        echo '<div class="message error">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
    ?>

    <a href="register_form.php" class="add-btn">➕ Add New User</a>

    <table>
        <thead>
            <tr>
                <th>🎓 Matric Number</th>
                <th>👤 Name</th>
                <th>🎯 Role</th>
                <th>⚡ Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $user = new User();
            $result = $user->readAll();
            
            if($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['matric']}</td>
                            <td>{$row['name']}</td>
                            <td><span style='padding: 5px 10px; border-radius: 15px; background: #e9ecef;'> {$row['role']}</span></td>
                            <td>
                                <a href='update_form.php?matric={$row['matric']}' class='action-btn edit-btn'>✏️ Edit</a>
                                <a href='delete.php?matric={$row['matric']}' class='action-btn delete-btn' onclick='return confirm(\"Are you sure you want to delete this user?\")'>🗑️ Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align: center;'>No users found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>