<?php
require 'config.php';

// Grab dishes for dropdown
$dishes = $pdo->query("SELECT * FROM menuitems")->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if (isset($_POST['update'])) {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $phone = $_POST['phone_number'];
    $item  = $_POST['MenuItems'];
    $quant = $_POST['quantity'];

    // Update customer info
    $stmt = $pdo->prepare("
        UPDATE customers SET first_name = ?, last_name = ?, phone_number = ?
        WHERE customer_id = (SELECT customer_id FROM orders WHERE order_id = ?)
    ");
    $stmt->execute([$fname, $lname, $phone, $_POST['order_id']]);

    // Update order info
    $stmt2 = $pdo->prepare("
        UPDATE orders SET item_id = ?, quantity = ? WHERE order_id = ?
    ");
    $stmt2->execute([$item, $quant, $_POST['order_id']]);

    header("Location: orders.php");
    exit;
}

// Load existing order data
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("
        SELECT o.order_id, o.quantity, o.item_id,
               c.first_name, c.last_name, c.phone_number
        FROM orders o
        JOIN customers c ON o.customer_id = c.customer_id
        WHERE o.order_id = ?
    ");
    $stmt->execute([$_GET['id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        echo "Order not found.";
        exit;
    }
}
?>

<a href="landing.php">Add Order</a> |
<a href="orders.php">View Orders</a> |
<a href="adddish.php">Add Dish</a>

<h2>Edit Order #<?= htmlspecialchars($order['order_id']) ?></h2>

<form method="POST">
  <!-- Hidden field to carry the order ID through the form -->
  <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">

  <label>First Name:</label>
  <input type="text" name="first_name" value="<?= htmlspecialchars($order['first_name']) ?>"><br><br>

  <label>Last Name:</label>
  <input type="text" name="last_name" value="<?= htmlspecialchars($order['last_name']) ?>"><br><br>

  <label>Phone:</label>
  <input type="text" name="phone_number" value="<?= htmlspecialchars($order['phone_number']) ?>"><br><br>

  <h3>Menu Item</h3>
  <select name="MenuItems">
    <?php foreach ($dishes as $d): ?>
      <!-- Pre-selects the dish that was originally ordered -->
      <option value="<?= $d['item_id'] ?>" <?= $d['item_id'] == $order['item_id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($d['dish_name']) ?> - $<?= $d['price'] ?> - <?= htmlspecialchars($d['category']) ?>
      </option>
    <?php endforeach; ?>
  </select><br><br>

  <label>Quantity:</label>
  <input type="number" name="quantity" value="<?= htmlspecialchars($order['quantity']) ?>"><br><br>

  <button type="submit" name="update">Update Order</button>
  <a href="orders.php">Cancel</a>
</form>