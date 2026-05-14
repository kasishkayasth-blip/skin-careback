<?php
session_start();
include("../connect.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin1.php");
    exit();
}

// Delete message
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id='$delete_id'");
    header("Message Deleted Successfully");
    exit();
}

// Fetch all contact messages
$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Messages | Admin Panel</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
    body {
        background-color: #f5f6fa;
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 20px;
    }

    h2 {
        color: #333;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    th {
        background-color: #333;
        color: #fff;
    }

    tr:hover {
        background-color: #f7f7f7;
    }

    .delete-btn {
        background-color: #ff4d4d;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
    }

    .delete-btn:hover {
        background-color: #d93636;
    }

    .msg {
        background: #d4edda;
        color: #155724;
        padding: 10px 15px;
        border-radius: 5px;
        margin-bottom: 15px;
        border: 1px solid #c3e6cb;
        display: inline-block;
    }
</style>
</head>
<body>

<div class="nav" style="background:#333; padding:15px; border-radius:8px; margin-bottom:20px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <a href="add_products.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Products</a>
        <a href="admin_orders.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Orders</a>
        <a href="admin_users.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Customers</a>
        <a href="messages1.php" style="color:#fff; text-decoration:none; margin-right:20px; font-weight:500;">Messages</a>
    </div>
    <a href="add_products.php?logout=true" style="color:#ff4d4d; text-decoration:none; font-weight:500;">Logout</a>
</div>

<h2>Contact Messages</h2>

<?php if (isset($_GET['msg'])) { ?>
    <div class="msg"><?php echo $_GET['msg']; ?></div>
<?php } ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo htmlspecialchars($row['message']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <button class="delete-btn" data-id="<?php echo $row['id']; ?>">Delete</button>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="7" style="text-align:center;">No messages found.</td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<script>
$(document).ready(function(){
    $(".delete-btn").click(function(){
        let id = $(this).data("id");
        if(confirm("Are you sure you want to delete this message?")){
            window.location.href = "messages.php?delete_id=" + id;
        }
    });
});
</script>

</body>
</html>
