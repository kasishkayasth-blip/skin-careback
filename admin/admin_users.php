<?php
session_start();
include("../connect.php");

// Redirect if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin1.php");
    exit();
}

// ✅ Handle Delete Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $uid = intval($_POST['user_id']);
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $uid");
    $orders_q = mysqli_query($conn, "SELECT id FROM orders WHERE user_id = $uid");
    while($or = mysqli_fetch_assoc($orders_q)) {
        $oid = $or['id'];
        mysqli_query($conn, "DELETE FROM order_items WHERE order_id = $oid");
        mysqli_query($conn, "DELETE FROM orders WHERE id = $oid");
    }
    mysqli_query($conn, "DELETE FROM users WHERE id = $uid");
    header("Location: admin_users.php?msg=User Deleted Successfully");
    exit();
}

// ✅ Handle Toggle Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_admin') {
    $uid = intval($_POST['user_id']);
    $new_status = intval($_POST['new_status']);
    mysqli_query($conn, "UPDATE users SET is_admin = $new_status WHERE id = $uid");
    header("Location: admin_users.php?msg=Status Updated");
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Admin</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; padding: 20px; }
        .nav { background: #333; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .nav a { color: #fff; text-decoration: none; margin-right: 20px; font-weight: 500; }
        .nav a:hover { color: #00B140; }
        .container { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #f8f8f8; }
        .btn { padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer; color: #fff; }
        .btn-del { background: #ff4d4d; }
        .btn-admin { background: #007bff; }
    </style>
</head>
<body>

<div class="nav">
    <a href="add_products.php">Products</a>
    <a href="admin_orders.php">Orders</a>
    <a href="admin_users.php">Users</a>
    <a href="messages1.php">Messages</a>
    <a href="logout.php" style="float:right; color:#ff4d4d;">Logout</a>
</div>

<div class="container">
    <h2>Manage Customers</h2>
    <?php if(isset($_GET['msg'])) echo "<p style='color:green;'>".$_GET['msg']."</p>"; ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($user = mysqli_fetch_assoc($users)) { ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['fullname']; ?></td>
                <td><?php echo $user['email']; ?></td>
                <td><?php echo ($user['is_admin']) ? "Admin" : "User"; ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        <input type="hidden" name="action" value="toggle_admin">
                        <input type="hidden" name="new_status" value="<?php echo $user['is_admin'] ? '0' : '1'; ?>">
                        <button type="submit" class="btn btn-admin"><?php echo $user['is_admin'] ? 'Revoke' : 'Make Admin'; ?></button>
                    </form>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete user?');">
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        <input type="hidden" name="action" value="delete_user">
                        <button type="submit" class="btn btn-del">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
