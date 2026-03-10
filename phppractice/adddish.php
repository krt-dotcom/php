<?php
require 'config.php'; // connect to database

if (isset($_POST['add'])) {

    $dname = $_POST['dish_name']; // gets dish name
    $price = $_POST['price'];     // gets price
    $cat   = $_POST['category'];  // gets category

    // saves to menuitems table
    $stmt = $pdo->prepare("INSERT INTO menuitems (dish_name, price, category) VALUES (?, ?, ?)");
    $stmt->execute([$dname, $price, $cat]);

    echo "Dish added!<br>";
    echo "DISH: " . $dname . "<br>";
    echo "PRICE: " . $price . "<br>";
    echo "CATEGORY: " . $cat . "<br>";
}
?>
<a href="landing.php">Add Order</a> |
<a href="orders.php">View Orders</a> |
<a href="adddish.php">Add Dish</a>
<form method="POST">

  <label>Dish Name:</label>
  <input type="text" name="dish_name"><br><br>

  <label>Price:</label>
  <input type="number" name="price"><br><br>

  <label>Category:</label>
  <input type="text" name="category"><br><br>

  <button type="submit" name="add">Add Dish</button> <!-- submit button always last -->

</form>