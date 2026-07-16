<?php
require 'config/db.php';
$page = 'book_request';
$flash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $title = trim($_POST['book_title'] ?? '');
    $auth  = trim($_POST['author'] ?? '');
    $note  = trim($_POST['note'] ?? '');
    if ($name && $email && $title) {
        $stmt = $conn->prepare("INSERT INTO book_requests (name,email,book_title,author,note) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssss', $name, $email, $title, $auth, $note);
        $stmt->execute();
        $flash = "Thanks! We've logged your request for \"" . e($title) . "\" and will hunt it down.";
    } else {
        $flash = "Please give us at least your name, email and the book title.";
    }
}

$recent = $conn->query("SELECT book_title, author FROM book_requests ORDER BY id DESC LIMIT 5");
include 'includes/header.php';
?>

<div class="section-head reveal" style="margin-top:8px">
    <h2>Request a book</h2>
    <p class="muted">Can't find it on the shelf? Tell us and we'll try to add it.</p>
</div>

<?php if ($flash): ?><div class="flash reveal in"><?php echo $flash; ?></div><?php endif; ?>

<div class="grid cols-2">
    <form class="form reveal" method="post">
        <div class="row-2">
            <div class="field"><label>Your name</label><input name="name" required></div>
            <div class="field"><label>Email</label><input type="email" name="email" required></div>
        </div>
        <div class="row-2">
            <div class="field"><label>Book title</label><input name="book_title" required></div>
            <div class="field"><label>Author (if known)</label><input name="author"></div>
        </div>
        <div class="field"><label>Anything else?</label><textarea name="note" placeholder="Edition, why you'd love it, etc."></textarea></div>
        <button class="btn" type="submit">Send request</button>
    </form>

    <div class="card reveal">
        <h3>Recently requested</h3>
        <?php if ($recent->num_rows): ?>
            <ul class="muted" style="padding-left:18px">
                <?php while ($r = $recent->fetch_assoc()): ?>
                    <li><strong style="color:var(--text)"><?php echo e($r['book_title']); ?></strong><?php echo $r['author'] ? ' — ' . e($r['author']) : ''; ?></li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p class="muted">No requests yet. Be the first!</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
