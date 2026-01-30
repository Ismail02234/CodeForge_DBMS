<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

$query = $_GET['q'] ?? '';
$query = $conn->real_escape_string($query); // Security: Prevent SQL injection

if (empty($query)) {
    echo "<div class='container mt-5'><div class='alert alert-warning'>Please enter a search term.</div></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container mt-5">
    <h3 class="mb-4">Search Results for: <span class="text-primary">"<?= htmlspecialchars($query) ?>"</span></h3>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white"><i class="bi bi-people"></i> Users</div>
                <div class="list-group list-group-flush">
                    <?php
                    $userRes = $conn->query("SELECT id, username, rating FROM Users WHERE username LIKE '%$query%' LIMIT 5");
                    if ($userRes->num_rows > 0):
                        while($u = $userRes->fetch_assoc()): ?>
                            <a href="profile.php?id=<?= $u['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <?= $u['username'] ?> <span class="badge bg-light text-dark border"><?= $u['rating'] ?></span>
                            </a>
                        <?php endwhile;
                    else: echo "<div class='p-3 text-muted small'>No users found.</div>"; endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white"><i class="bi bi-code-slash"></i> Problems</div>
                <div class="list-group list-group-flush">
                    <?php
                    $probRes = $conn->query("SELECT id, title, difficulty FROM Problems WHERE title LIKE '%$query%' OR topic LIKE '%$query%' LIMIT 5");
                    if ($probRes->num_rows > 0):
                        while($p = $probRes->fetch_assoc()): ?>
                            <a href="solve.php?id=<?= $p['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between">
                                <?= $p['title'] ?> <small class="text-muted"><?= $p['difficulty'] ?></small>
                            </a>
                        <?php endwhile;
                    else: echo "<div class='p-3 text-muted small'>No problems found.</div>"; endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white"><i class="bi bi-bank"></i> Universities</div>
                <div class="list-group list-group-flush">
                    <?php
                    $univRes = $conn->query("SELECT name FROM Universities WHERE name LIKE '%$query%' LIMIT 5");
                    if ($univRes->num_rows > 0):
                        while($un = $univRes->fetch_assoc()): ?>
                            <a href="university_compare.php?u1=<?= urlencode($un['name']) ?>" class="list-group-item list-group-item-action">
                                <?= $un['name'] ?>
                            </a>
                        <?php endwhile;
                    else: echo "<div class='p-3 text-muted small'>No universities found.</div>"; endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>