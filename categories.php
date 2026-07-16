<?php
require 'config/db.php';
$page = 'categories';
$rows = $conn->query("SELECT c.*, COUNT(b.id) total
                      FROM categories c LEFT JOIN books b ON b.category_id=c.id
                      GROUP BY c.id ORDER BY c.name");
include 'includes/header.php';
?>

<div class="section-head reveal" style="margin-top:8px">
    <h2>Categories</h2>
    <p class="muted">Pick a shelf and start wandering.</p>
</div>

<div class="grid cols-3">
    <?php while ($c = $rows->fetch_assoc()): ?>
        <a class="card reveal" href="books.php?cat=<?php echo (int)$c['id']; ?>">
            <h3><?php echo e($c['name']); ?></h3>
            <p class="muted"><?php echo e($c['blurb']); ?></p>
            <span class="tag"><?php echo (int)$c['total']; ?> book<?php echo $c['total'] == 1 ? '' : 's'; ?></span>
        </a>
    <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>
