<?php
require_once 'db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE name LIKE :search ORDER BY name ASC");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM medicines ORDER BY name ASC");
}

$medicines = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard - Ethiopharma</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <h1>Ethiopharma</h1>
    <div>
      <a href="index.php">Dashboard</a>
      <a href="add.php">Add Medicine</a>
      <a href="../index.html">Logout</a>
    </div>
  </nav>

  <div class="container">
    <h2 class="page-title">Medicine Inventory</h2>

    <!-- Action bar -->
    <div class="action-bar">
      <a href="add.php" class="btn btn-success">+ Add Medicine</a>

      <form method="get" action="index.php" style="display:flex;gap:.5rem;">
        <input type="text" name="search" placeholder="Search medicines…"
               value="<?php echo htmlspecialchars($search); ?>"
               style="padding:.5rem .75rem;border:1px solid #ccc;border-radius:6px;font-size:.9rem;" />
        <button type="submit" class="btn btn-primary">Search</button>
      </form>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
      <div class="alert alert-success">Medicine deleted successfully.</div>
    <?php endif; ?>

    <?php if (count($medicines) > 0): ?>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Category</th>
              <th>Qty</th>
              <th>Price (ETB)</th>
              <th>Expiry Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($medicines as $i => $med): ?>
              <tr>
                <td><?php echo $i + 1; ?></td>
                <td><?php echo htmlspecialchars($med['name']); ?></td>
                <td><?php echo htmlspecialchars($med['category'] ?? '—'); ?></td>
                <td><?php echo (int)$med['quantity']; ?></td>
                <td><?php echo number_format((float)$med['price'], 2); ?></td>
                <td><?php echo $med['expiry_date'] ? htmlspecialchars($med['expiry_date']) : '—'; ?></td>
                <td class="actions">
                  <a href="edit.php?id=<?php echo $med['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                  <form method="post" action="delete.php" style="display:inline;"
                        onsubmit="return confirm('Delete this medicine?');">
                    <input type="hidden" name="id" value="<?php echo $med['id']; ?>" />
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <p>No medicines found.</p>
        <a href="add.php" class="btn btn-success">Add Your First Medicine</a>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
