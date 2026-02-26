<?php
include 'db.php';

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry = $_POST['expiry'];
    $supplier = $_POST['supplier'];

    $conn->query("INSERT INTO medicines
        (name, category, quantity, price, expiry_date, supplier)
        VALUES ('$name','$category','$quantity','$price','$expiry','$supplier')");

    header("Location: index.php");
}
?>

<h2>Add Medicine</h2>
<form method="POST">
    <input name="name" placeholder="Name"><br><br>
    <input name="category" placeholder="Category"><br><br>
    <input name="quantity" placeholder="Quantity"><br><br>
    <input name="price" placeholder="Price"><br><br>
    <input name="expiry" type="date"><br><br>
    <input name="supplier" placeholder="Supplier"><br><br>
    <button name="add">Save</button>
</form>
