<?php
require_once 'db.php';

$errors  = [];
$success = false;

// Fetch existing medicine
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = :id");
$stmt->execute(['id' => $id]);
$medicine = $stmt->fetch();

if (!$medicine) {
    header('Location: index.php');
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $category    = trim($_POST['category'] ?? '');
    $quantity    = $_POST['quantity'] ?? '';
    $price       = $_POST['price'] ?? '';
    $expiry_date = $_POST['expiry_date'] ?? '';

    if ($name === '') {
        $errors[] = 'Medicine name is required.';
    }
    if ($quantity === '' || !ctype_digit((string)$quantity) || (int)$quantity < 0) {
        $errors[] = 'Quantity must be a non-negative integer.';
    }
    if ($price === '' || !is_numeric($price) || (float)$price < 0) {
        $errors[] = 'Price must be a non-negative number.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE medicines
             SET name = :name, category = :category, quantity = :quantity,
                 price = :price, expiry_date = :expiry_date
             WHERE id = :id"
        );
        $stmt->execute([
            'name'        => $name,
            'category'    => $category !== '' ? $category : null,
            'quantity'    => (int)$quantity,
            'price'       => (float)$price,
            'expiry_date' => $expiry_date !== '' ? $expiry_date : null,
            'id'          => $id,
        ]);

        // Refresh data
        $stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $medicine = $stmt->fetch();
        $success  = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Medicine - Ethiopharma</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <nav class="navbar">
    <h1>Ethiopharma</h1>
    <div>
      <a href="index.php">Dashboard</a>
      <a href="add.php">Add Medicine</a>
      <a href="../index.html">Logout</a>
    </div>
  </nav>

  <div class="container">
    <h2 class="page-title">Edit Medicine</h2>

    <?php if ($success): ?>
      <div class="alert alert-success">Medicine updated successfully!
        <a href="index.php">Back to dashboard</a>
      </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <ul style="margin-left:1.25rem;">
          <?php foreach ($errors as $err): ?>
            <li><?php echo htmlspecialchars($err); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="form-card">
      <form method="post" action="edit.php">
        <input type="hidden" name="id" value="<?php echo $medicine['id']; ?>" />

        <div class="form-group">
          <label for="name">Medicine Name *</label>
          <input type="text" id="name" name="name"
                 value="<?php echo htmlspecialchars($_POST['name'] ?? $medicine['name']); ?>" required />
        </div>

        <div class="form-group">
          <label for="category">Category</label>
          <input type="text" id="category" name="category"
                 value="<?php echo htmlspecialchars($_POST['category'] ?? $medicine['category'] ?? ''); ?>"
                 placeholder="e.g. Antibiotic, Painkiller" />
        </div>

        <div class="form-group">
          <label for="quantity">Quantity *</label>
          <input type="number" id="quantity" name="quantity" min="0"
                 value="<?php echo htmlspecialchars($_POST['quantity'] ?? $medicine['quantity']); ?>" required />
        </div>

        <div class="form-group">
          <label for="price">Price (ETB) *</label>
          <input type="number" id="price" name="price" min="0" step="0.01"
                 value="<?php echo htmlspecialchars($_POST['price'] ?? $medicine['price']); ?>" required />
        </div>

        <div class="form-group">
          <label for="expiry_date">Expiry Date</label>
          <input type="date" id="expiry_date" name="expiry_date"
                 value="<?php echo htmlspecialchars($_POST['expiry_date'] ?? $medicine['expiry_date'] ?? ''); ?>" />
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-warning">Update Medicine</button>
          <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
