<?php
include 'db.php';

$id = $_GET['id'];
$row = $conn->query("SELECT * FROM medicines WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry = $_POST['expiry'];
    $supplier = $_POST['supplier'];

    $conn->query("UPDATE medicines SET
        name='$name',
        category='$category',
        quantity='$quantity',
        price='$price',
        expiry_date='$expiry',
        supplier='$supplier'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<h2>Edit Medicine</h2>
<form method="POST">
    <input name="name" value="<?= $row['name'] ?>"><br><br>
    <input name="category" value="<?= $row['category'] ?>"><br><br>
    <input name="quantity" value="<?= $row['quantity'] ?>"><br><br>
    <input name="price" value="<?= $row['price'] ?>"><br><br>
    <input name="expiry" type="date" value="<?= $row['expiry_date'] ?>"><br><br>
    <input name="supplier" value="<?= $row['supplier'] ?>"><br><br>
    <button name="update">Update</button>
</form>
