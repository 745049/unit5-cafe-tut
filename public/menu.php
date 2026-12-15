<?php include 'partials/header.php'; ?>

<?php
require __DIR__ . '/../src/db.php';
$db = getDb();

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $db->prepare('SELECT * FROM drinks WHERE name LIKE ? OR description LIKE ? ORDER BY name');
    $stmt->execute(['%' . $q . '%' , '%' . $q . '%']);
} else {
    $stmt = $db->query('SELECT * FROM drinks ORDER BY name');
}
$drinks = $stmt->fetchAll();
?>

<div class="container my-4">
    <h1>Today's Menu</h1>
    <p>Fresh coffee and tea, made to order!! (ignore the last drink... please...)</p>
    <form method="get" action="menu.php" class="row g-2 mb-4">
    <div class="col-sm-8">
      <input type="text" class="form-control" name="q" placeholder="Search drinks"
             value="<?= htmlspecialchars($q) ?>">
    </div>
    <div class="col-sm-4">
      <button type="submit" class="btn btn-primary">Search</button>
    </div>
  </form>
  <?php if (count($drinks) === 0): ?>
  <div class="alert alert-warning">No drinks match &ldquo;<?= htmlspecialchars($q) ?>&rdquo;.</div>
  <?php endif; ?>
  
    <div class="row">
        <?php foreach ($drinks as $drink): ?>
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($drink['name']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($drink['description']) ?></p>
                    <p class="fw-bold">&pound;<?= number_format($drink['price'], 2) ?></p>
                    <a href="drink.php?id=<?= (int) $drink['id'] ?>" class="btn btn-primary">View</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div> 
</div>

<?php include 'partials/footer.php'; ?>