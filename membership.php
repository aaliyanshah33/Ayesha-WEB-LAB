<?php
require 'config/db.php';
$page = 'membership';
$flash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $plan  = $_POST['plan'] ?? '';
    if ($name && $email && $plan) {
        $stmt = $conn->prepare("INSERT INTO members (name, email, plan) VALUES (?,?,?)");
        $stmt->bind_param('sss', $name, $email, $plan);
        $stmt->execute();
        $flash = "Welcome aboard, " . e($name) . "! Your " . e($plan) . " membership is registered.";
    } else {
        $flash = "Please fill in every field.";
    }
}

$plans = [
    ['Reader',  'Rs 0',    ['Access to the reading room', 'Borrow 1 book at a time', 'Community events']],
    ['Regular', 'Rs 500',  ['Borrow up to 4 books', 'Priority on requested titles', 'Bring a guest']],
    ['Patron',  'Rs 1200', ['Unlimited borrowing', 'Early access to arrivals', 'Support the collection']],
];
include 'includes/header.php';
?>

<div class="section-head reveal" style="margin-top:8px">
    <h2>Membership</h2>
    <p class="muted">Three simple plans. No fine print.</p>
</div>

<?php if ($flash): ?><div class="flash reveal in"><?php echo $flash; ?></div><?php endif; ?>

<div class="grid cols-3">
    <?php foreach ($plans as $p): ?>
        <div class="card reveal">
            <h3><?php echo $p[0]; ?></h3>
            <p style="font-size:1.5rem;color:var(--amber);margin:4px 0 12px;font-family:'Fraunces',serif"><?php echo $p[1]; ?><span class="muted" style="font-size:.8rem"> /mo</span></p>
            <ul class="muted" style="padding-left:18px;margin:0 0 8px">
                <?php foreach ($p[2] as $f): ?><li><?php echo $f; ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</div>

<div class="section-head reveal"><h2>Join in a minute</h2></div>
<form class="form reveal" method="post" style="max-width:520px">
    <div class="row-2">
        <div class="field"><label>Full name</label><input name="name" required></div>
        <div class="field"><label>Email</label><input type="email" name="email" required></div>
    </div>
    <div class="field">
        <label>Plan</label>
        <select name="plan" required>
            <option value="">Choose a plan…</option>
            <option>Reader</option><option>Regular</option><option>Patron</option>
        </select>
    </div>
    <button class="btn" type="submit">Become a member</button>
</form>

<?php include 'includes/footer.php'; ?>
