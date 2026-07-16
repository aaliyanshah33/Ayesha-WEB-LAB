<?php
require 'config/db.php';
$page = 'about';
include 'includes/header.php';
?>

<div class="section-head reveal" style="margin-top:8px">
    <h2>About Inkwell</h2>
    <p class="muted">A short story about a small library.</p>
</div>

<div class="grid cols-2">
    <div class="card reveal">
        <p>Inkwell started as a single shelf in a shared study room. People kept leaving books behind for others, and somewhere along the way it turned into a proper little library with a sign-out sheet and far too many bookmarks.</p>
        <p class="muted">Today it runs on volunteers, donations, and a stubborn belief that a good book should never be hard to find.</p>
    </div>
    <div class="hero-art reveal"><img src="https://picsum.photos/seed/inkwellabout/640/480" alt="Reading corner"></div>
</div>

<div class="section-head reveal"><h2>What we care about</h2></div>
<div class="grid cols-3">
    <div class="card reveal"><h3>Access</h3><p class="muted">Membership stays affordable so cost never gets in the way of reading.</p></div>
    <div class="card reveal"><h3>Curation</h3><p class="muted">Every title is chosen by a real person, not an algorithm.</p></div>
    <div class="card reveal"><h3>Community</h3><p class="muted">Request a book, suggest a category, or just come read. You belong here.</p></div>
</div>

<?php include 'includes/footer.php'; ?>
