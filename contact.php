<?php
require 'config/db.php';
$page = 'contact';
$flash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subj  = trim($_POST['subject'] ?? '');
    $body  = trim($_POST['body'] ?? '');
    if ($name && $email && $body) {
        $stmt = $conn->prepare("INSERT INTO messages (name,email,subject,body) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $subj, $body);
        $stmt->execute();
        $flash = "Thanks " . e($name) . ", your message is on its way. We usually reply within a day.";
    } else {
        $flash = "Please fill in your name, email and a message.";
    }
}
include 'includes/header.php';
?>

<div class="section-head reveal" style="margin-top:8px">
    <h2>Contact us</h2>
    <p class="muted">Questions, ideas, or just want to say hi.</p>
</div>

<?php if ($flash): ?><div class="flash reveal in"><?php echo $flash; ?></div><?php endif; ?>

<div class="grid cols-2">
    <form class="form reveal" method="post">
        <div class="row-2">
            <div class="field"><label>Name</label><input name="name" required></div>
            <div class="field"><label>Email</label><input type="email" name="email" required></div>
        </div>
        <div class="field"><label>Subject</label><input name="subject"></div>
        <div class="field"><label>Message</label><textarea name="body" required></textarea></div>
        <button class="btn" type="submit">Send message</button>
    </form>

    <div class="card reveal">
        <h3>Find us</h3>
        <p class="muted">Reading Room, 2nd Floor<br>Main Street, Lahore</p>
        <h3 style="margin-top:16px">Hours</h3>
        <table>
            <tr><td>Mon – Fri</td><td>9:00 – 20:00</td></tr>
            <tr><td>Saturday</td><td>10:00 – 18:00</td></tr>
            <tr><td>Sunday</td><td>Closed</td></tr>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
