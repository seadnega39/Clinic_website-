<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Pharmacy Inventory System</h2>
<a href="add.php">Add New Medicine</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Expiry</th>
        <th>Supplier</th>
        <th>Action</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM medicines");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['category']}</td>
        <td>{$row['quantity']}</td>
        <td>{$row['price']}</td>
        <td>{$row['expiry_date']}</td>
        <td>{$row['supplier']}</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}'>Delete</a>
        </td>
    </tr>";
}
?>

</table>

</body>
</html>
