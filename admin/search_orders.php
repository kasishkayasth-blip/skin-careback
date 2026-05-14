<?php
require_once __DIR__ . '/../connect.php';

if (isset($_GET['name'])) {

    $name = "%" . $_GET['name'] . "%";

    $stmt = $conn->prepare("
        SELECT o.id, o.full_name, o.email, o.phone, 
               o.total_amount, o.status, o.created_at,
               (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS items_count
        FROM orders o
        WHERE o.full_name LIKE ?
        ORDER BY o.created_at DESC
    ");

    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($r = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . intval($r['id']) . "</td>";
            echo "<td>" . htmlspecialchars($r['full_name']) . "</td>";
            echo "<td class='small'>" . htmlspecialchars($r['email']) . "<br>" . htmlspecialchars($r['phone']) . "</td>";
            echo "<td>" . intval($r['items_count']) . "</td>";
            echo "<td>" . number_format($r['total_amount'],2) . "</td>";
            echo "<td>" . htmlspecialchars($r['status']) . "</td>";
            echo "<td class='small'>" . htmlspecialchars($r['created_at']) . "</td>";
            echo "<td><a class='btn view' href='view_order.php?id=" . intval($r['id']) . "'>View</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8' style='text-align:center;'>No orders found</td></tr>";
    }

    $stmt->close();
}
?>