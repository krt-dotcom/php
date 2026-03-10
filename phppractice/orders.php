<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->execute([$_GET['delete']]);
}

if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE customers SET first_name=?, last_name=?, phone_number=? WHERE customer_id=(SELECT customer_id FROM orders WHERE order_id=?)");
    $stmt->execute([$_POST['first_name'], $_POST['last_name'], $_POST['phone_number'], $_POST['order_id']]);

    $stmt2 = $pdo->prepare("UPDATE orders SET item_id=?, quantity=? WHERE order_id=?");
    $stmt2->execute([$_POST['item_id'], $_POST['quantity'], $_POST['order_id']]);

    header("Location: orders.php");
    exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT o.order_id, o.quantity, o.item_id, c.first_name, c.last_name, c.phone_number FROM orders o JOIN customers c ON o.customer_id = c.customer_id WHERE o.order_id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$dishes = $pdo->query("SELECT * FROM menuitems")->fetchAll(PDO::FETCH_ASSOC);

$orders = $pdo->query("
    SELECT o.order_id, o.quantity, o.order_date,
           c.first_name, c.last_name,
           m.dish_name, m.price
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    JOIN menuitems m ON o.item_id = m.item_id
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Orders</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; background: #f5f5f5; color: #333; }
    h2 { margin-bottom: 10px; }
    nav { margin-bottom: 20px; }
    nav a { margin-right: 10px; color: #333; text-decoration: none; font-weight: bold; }
    nav a:hover { text-decoration: underline; }

    /* Edit form */
    .edit-box { background: white; padding: 20px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 20px; max-width: 500px; }
    .edit-box label { display: block; margin-top: 10px; margin-bottom: 3px; font-weight: bold; }
    .edit-box input, .edit-box select { width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
    .edit-box button { margin-top: 12px; padding: 7px 18px; background: #333; color: white; border: none; border-radius: 4px; cursor: pointer; }
    .edit-box button:hover { background: #555; }
    .edit-box a { margin-left: 10px; color: #666; }

    /* Table */
    table { width: 100%; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden; }
    th { background: #333; color: white; padding: 10px 12px; text-align: left; font-size: 13px; }
    td { padding: 10px 12px; border-bottom: 1px solid #eee; font-size: 14px; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #fafafa; }
    .btn-edit { color: #2a6ebb; text-decoration: none; margin-right: 6px; }
    .btn-delete { color: #cc3333; text-decoration: none; }
    .btn-edit:hover, .btn-delete:hover { text-decoration: underline; }
  </style>
</head>
<body>

<nav>
  <a href="landing.php">Add Order</a>
  <a href="orders.php">View Orders</a>
  <a href="adddish.php">Add Dish</a>
</nav>

<h2>Orders</h2>

<?php if ($edit): ?>
  <div class="edit-box">
    <h3>Editing Order #<?= $edit['order_id'] ?></h3>
    <form method="POST">
      <input type="hidden" name="order_id" value="<?= $edit['order_id'] ?>">

      <label>First Name</label>
      <input type="text" name="first_name" value="<?= htmlspecialchars($edit['first_name']) ?>">

      <label>Last Name</label>
      <input type="text" name="last_name" value="<?= htmlspecialchars($edit['last_name']) ?>">

      <label>Phone</label>
      <input type="text" name="phone_number" value="<?= htmlspecialchars($edit['phone_number']) ?>">

      <label>Dish</label>
      <select name="item_id">
        <?php foreach ($dishes as $d): ?>
          <option value="<?= $d['item_id'] ?>" <?= $d['item_id'] == $edit['item_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($d['dish_name']) ?> - $<?= $d['price'] ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Quantity</label>
      <input type="number" name="quantity" value="<?= $edit['quantity'] ?>">

      <button type="submit" name="update">Save</button>
      <a href="orders.php">Cancel</a>
    </form>
  </div>
<?php endif; ?>

<table>
  <tr>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Dish</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Date</th>
    <th>Actions</th>
  </tr>
  <?php foreach ($orders as $row): ?>
    <tr>
      <td>#<?= $row['order_id'] ?></td>
      <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
      <td><?= htmlspecialchars($row['dish_name']) ?></td>
      <td>$<?= $row['price'] ?></td>
      <td><?= $row['quantity'] ?></td>
      <td><?= $row['order_date'] ?></td>
      <td>
        <a class="btn-edit" href="?edit=<?= $row['order_id'] ?>">Edit</a>
        <a class="btn-delete" href="?delete=<?= $row['order_id'] ?>" onclick="return confirm('Delete this order?')">Delete</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

</body>
</html>