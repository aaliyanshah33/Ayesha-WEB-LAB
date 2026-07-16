<?php
require 'config/db.php';
$page = 'index';

$bookCount = $conn->query("SELECT COUNT(*) c FROM books")->fetch_assoc()['c'];
$catCount  = $conn->query("SELECT COUNT(*) c FROM categories")->fetch_assoc()['c'];
$latest    = $conn->query("SELECT b.*, c.name cat FROM books b LEFT JOIN categories c ON c.id=b.category_id ORDER BY b.id DESC LIMIT 4");

include 'includes/header.php';
?>

<section class="hero">
    <div class="reveal">
        <h1>Quiet shelves,<br>open to everyone.</h1>
        <p>Inkwell is a small community library. Browse the catalogue, request a title we don't have yet, and pick a membership that fits how you read.</p>
        <p style="margin-top:18px">
            <a class="btn" href="books.php">Browse the catalogue</a>
            <a class="btn ghost" href="membership.php">Join Inkwell</a>
        </p>
    </div>
    <div class="hero-art reveal">
        <img src="https://picsum.photos/seed/inkwellshelf/640/480" alt="Library shelves">
    </div>
</section>

<div class="grid cols-3" style="margin-top:34px">
    <div class="card reveal"><h3><?php echo $bookCount; ?>+</h3><p class="muted">Titles on the shelf</p></div>
    <div class="card reveal"><h3><?php echo $catCount; ?></h3><p class="muted">Categories to wander</p></div>
    <div class="card reveal"><h3>Free</h3><p class="muted">Reading room for members</p></div>
</div>

<div class="section-head reveal">
    <h2>Recently added</h2>
    <p class="muted">Fresh arrivals on the catalogue.</p>
</div>
<div class="grid cols-4">
    <?php while ($b = $latest->fetch_assoc()): ?>
        <article class="book reveal">
            <div class="cover"><img src="<?php echo e($b['cover'] ?: 'https://picsum.photos/300/420'); ?>" alt=""></div>
            <div class="meta">
                <h3><?php echo e($b['title']); ?></h3>
                <span class="by">by <?php echo e($b['author']); ?></span>
                <?php if ($b['cat']): ?><span class="tag"><?php echo e($b['cat']); ?></span><?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>
