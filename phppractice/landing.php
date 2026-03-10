<?php
require 'config.php';

$dishes = $pdo->query("SELECT * FROM menuitems")->fetchAll(PDO::FETCH_ASSOC);
$success = false;
$success_name = '';

if (isset($_POST['add'])) {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $phone = $_POST['phone_number'];
    $menu  = $_POST['MenuItems'];
    $quant = $_POST['quantity'];

    $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
    $stmt->execute([$fname, $lname, $phone]);
    $customer_id = $pdo->lastInsertId();

    $stmt2 = $pdo->prepare("INSERT INTO orders (customer_id, item_id, quantity, order_date) VALUES (?, ?, ?, NOW())");
    $stmt2->execute([$customer_id, $menu, $quant]);

    $success = true;
    $success_name = htmlspecialchars($fname . ' ' . $lname);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Order</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; background: #f5f5f5; color: #333; }
    h2 { margin-bottom: 10px; }
    nav { margin-bottom: 20px; }
    nav a { margin-right: 10px; color: #333; text-decoration: none; font-weight: bold; }
    nav a:hover { text-decoration: underline; }

    .form-box { background: white; padding: 20px; border: 1px solid #ccc; border-radius: 6px; max-width: 450px; }
    .form-box label { display: block; margin-top: 12px; margin-bottom: 3px; font-weight: bold; }
    .form-box input, .form-box select { width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
    .form-box button { margin-top: 16px; padding: 8px 20px; background: #333; color: white; border: none; border-radius: 4px; cursor: pointer; }
    .form-box button:hover { background: #555; }

    .success { background: #dff0d8; border: 1px solid #b2dba1; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; color: #2d6a2d; max-width: 450px; }
  </style>
</head>
<body>

<nav>
  <a href="landing.php">Add Order</a>
  <a href="orders.php">View Orders</a>
  <a href="adddish.php">Add Dish</a>
</nav>

<h2>Add New Order</h2>

<?php if ($success): ?>
  <div class="success">Order placed for <?= $success_name ?>!</div>
<?php endif; ?>

<div class="form-box">
  <form method="POST">

    <label>First Name</label>
    <input type="text" name="first_name">

    <label>Last Name</label>
    <input type="text" name="last_name">

    <label>Phone</label>
    <input type="text" name="phone_number">

    <label>Dish</label>
    <select name="MenuItems">
      <?php foreach ($dishes as $d): ?>
        <option value="<?= $d['item_id'] ?>">
          <?= htmlspecialchars($d['dish_name']) ?> - $<?= $d['price'] ?> - <?= htmlspecialchars($d['category']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Quantity</label>
    <input type="number" name="quantity" min="1" value="1">

    <button type="submit" name="add">Place Order</button>

  </form>
</div>

</body>
</html>