<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $order_id = $_GET['delete'];
    $customer_id = $_GET['delete'];
    $item_id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->execute([$order_id]);

    $stmt2 = $pdo->prepare("DELETE FROM customers WHERE customer_id = ?");
    $stmt2->execute(params: [$customer_id]);

    $stmt3 = $pdo->prepare("DELETE FROM menuitems WHERE item_id = ?");
    $stmt3->execute(params: [$item_id]);
    
}
?>