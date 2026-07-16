<?php
// $page is set by each page before including this file
if (!isset($page)) { $page = ''; }
$nav = [
    'index'        => 'Home',
    'about'        => 'About',
    'books'        => 'Books',
    'categories'   => 'Categories',
    'membership'   => 'Membership',
    'book_request' => 'Request',
    'contact'      => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inkwell Library<?php echo $page && $page !== 'index' ? ' &middot; ' . e(ucfirst($page)) : ''; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<header class="topbar">
    <div class="wrap topbar-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark">&#9998;</span>
            <span>Inkwell<span class="brand-thin">Library</span></span>
        </a>
        <button class="nav-toggle" aria-label="Menu">&#9776;</button>
        <nav class="nav">
            <?php foreach ($nav as $slug => $label): ?>
                <a href="<?php echo $slug; ?>.php"
                   class="<?php echo $page === $slug ? 'active' : ''; ?>"><?php echo $label; ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main class="wrap page">
