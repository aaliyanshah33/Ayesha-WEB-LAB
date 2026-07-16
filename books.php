<?php
require 'config/db.php';
$page = 'books';
$flash = '';

// ---------- DELETE ----------
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM books WHERE id=?");
    $id = (int)$_GET['delete'];
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: books.php?msg=deleted');
    exit;
}

// ---------- CREATE / UPDATE ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int)($_POST['id'] ?? 0);
    $title  = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $cat    = (int)($_POST['category_id'] ?? 0) ?: null;
    $year   = (int)($_POST['year'] ?? 0) ?: null;
    $copies = (int)($_POST['copies'] ?? 1);
    $cover  = trim($_POST['cover'] ?? '');
    $sum    = trim($_POST['summary'] ?? '');

    if ($title && $author) {
        if ($id) {
            $stmt = $conn->prepare("UPDATE books SET title=?,author=?,category_id=?,year=?,copies=?,cover=?,summary=? WHERE id=?");
            $stmt->bind_param('ssiiissi', $title, $author, $cat, $year, $copies, $cover, $sum, $id);
            $stmt->execute();
            header('Location: books.php?msg=updated');
        } else {
            $stmt = $conn->prepare("INSERT INTO books (title,author,category_id,year,copies,cover,summary) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param('ssiiiss', $title, $author, $cat, $year, $copies, $cover, $sum);
            $stmt->execute();
            header('Location: books.php?msg=added');
        }
        exit;
    }
    $flash = "Title and author are required.";
}

if (isset($_GET['msg'])) {
    $map = ['added' => 'Book added to the catalogue.', 'updated' => 'Book details updated.', 'deleted' => 'Book removed.'];
    $flash = $map[$_GET['msg']] ?? '';
}

// ---------- data for the form ----------
$cats = $conn->query("SELECT id,name FROM categories ORDER BY name");
$catList = [];
while ($c = $cats->fetch_assoc()) $catList[] = $c;

// book being edited?
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
    $eid = (int)$_GET['edit'];
    $stmt->bind_param('i', $eid);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

// ---------- READ (with optional category filter) ----------
$catFilter = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
if ($catFilter) {
    $stmt = $conn->prepare("SELECT b.*, c.name cat FROM books b LEFT JOIN categories c ON c.id=b.category_id WHERE b.category_id=? ORDER BY b.title");
    $stmt->bind_param('i', $catFilter);
    $stmt->execute();
    $books = $stmt->get_result();
} else {
    $books = $conn->query("SELECT b.*, c.name cat FROM books b LEFT JOIN categories c ON c.id=b.category_id ORDER BY b.title");
}
$rows = [];
while ($b = $books->fetch_assoc()) $rows[] = $b;

include 'includes/header.php';
?>

<div class="section-head reveal" style="margin-top:8px">
    <h2>The catalogue</h2>
    <p class="muted">Browse, search and manage the collection.</p>
</div>

<?php if ($flash): ?><div class="flash reveal in"><?php echo $flash; ?></div><?php endif; ?>

<!-- toolbar: search + add -->
<div class="toolbar reveal">
    <input id="cardSearch" class="search" type="text" placeholder="Search books by title, author or category…">
    <button id="toggleForm" class="btn"><?php echo $edit ? 'Edit book' : '+ Add a book'; ?></button>
</div>

<!-- add / edit form (slides) -->
<form id="bookForm" class="form reveal" method="post" style="margin-bottom:26px; <?php echo $edit ? '' : 'display:none;'; ?>">
    <input type="hidden" name="id" value="<?php echo $edit ? (int)$edit['id'] : ''; ?>">
    <div class="row-2">
        <div class="field"><label>Title</label><input name="title" value="<?php echo e($edit['title'] ?? ''); ?>" required></div>
        <div class="field"><label>Author</label><input name="author" value="<?php echo e($edit['author'] ?? ''); ?>" required></div>
    </div>
    <div class="row-2">
        <div class="field">
            <label>Category</label>
            <select name="category_id">
                <option value="">— none —</option>
                <?php foreach ($catList as $c): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo ($edit && $edit['category_id'] == $c['id']) ? 'selected' : ''; ?>><?php echo e($c['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field"><label>Year</label><input type="number" name="year" value="<?php echo e($edit['year'] ?? ''); ?>"></div>
    </div>
    <div class="row-2">
        <div class="field"><label>Copies</label><input type="number" name="copies" value="<?php echo e($edit['copies'] ?? 1); ?>"></div>
        <div class="field"><label>Cover image URL</label><input name="cover" value="<?php echo e($edit['cover'] ?? ''); ?>" placeholder="https://…"></div>
    </div>
    <div class="field"><label>Summary</label><textarea name="summary"><?php echo e($edit['summary'] ?? ''); ?></textarea></div>
    <button class="btn" type="submit"><?php echo $edit ? 'Save changes' : 'Add book'; ?></button>
    <?php if ($edit): ?><a class="btn ghost" href="books.php">Cancel</a><?php endif; ?>
</form>

<!-- gallery -->
<div class="grid cols-4">
    <?php foreach ($rows as $b): ?>
        <article class="book reveal" data-search="<?php echo e(strtolower($b['title'] . ' ' . $b['author'] . ' ' . $b['cat'])); ?>">
            <div class="cover"><img src="<?php echo e($b['cover'] ?: 'https://picsum.photos/300/420'); ?>" alt=""></div>
            <div class="meta">
                <h3><?php echo e($b['title']); ?></h3>
                <span class="by">by <?php echo e($b['author']); ?><?php echo $b['year'] ? ', ' . e($b['year']) : ''; ?></span>
                <?php if ($b['cat']): ?><span class="tag"><?php echo e($b['cat']); ?></span><?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<!-- admin table (View / Search / Update / Delete) -->
<div class="section-head reveal"><h2>Manage catalogue</h2><p class="muted">Search live, then edit or delete any row.</p></div>
<div class="toolbar reveal">
    <input id="bookSearch" class="search" type="text" placeholder="Filter the table…">
</div>
<div class="table-scroll reveal">
    <table id="bookTable">
        <thead>
            <tr><th>Title</th><th>Author</th><th>Category</th><th>Year</th><th>Copies</th><th style="width:130px">Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $b): ?>
                <tr>
                    <td><?php echo e($b['title']); ?></td>
                    <td><?php echo e($b['author']); ?></td>
                    <td><?php echo e($b['cat'] ?: '—'); ?></td>
                    <td><?php echo e($b['year'] ?: '—'); ?></td>
                    <td><?php echo (int)$b['copies']; ?></td>
                    <td>
                        <a class="btn small ghost" href="books.php?edit=<?php echo (int)$b['id']; ?>">Edit</a>
                        <a class="btn small danger js-del" href="books.php?delete=<?php echo (int)$b['id']; ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p id="noHits" class="muted" style="display:none;padding:14px">No books match that search.</p>
</div>

<?php include 'includes/footer.php'; ?>
