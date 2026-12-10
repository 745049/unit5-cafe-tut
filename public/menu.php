<?php include 'partials/header.php'; ?>

<?php
require __DIR__ . '/../src/db.php';
$db = getDB();
$drinks = $db->query('SELECT * FROM drinks ORDER BY price')->fetchALL();
?>

<div class="container my-4">
    <h1>Today's Menu</h1>
    <p>Fresh coffee and tea, made to order!! (ignore the last drink... please...)</p>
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