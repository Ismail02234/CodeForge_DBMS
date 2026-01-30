<?php 
session_start();
include 'config/db.php'; 

// 🔒 ROLE CHECK: Only admins allowed
$uId = $_SESSION['user_id'] ?? '';
$user = $conn->query("SELECT role FROM Users WHERE id = '$uId'")->fetch_assoc();
if (!$user || $user['role'] !== 'admin') {
    header("Location: index.php?error=unauthorized");
    exit();
}

include 'includes/header.php'; 

$query = $_POST['query'] ?? "";
$result = null;
$error = null;

if (!empty($query)) {
    try {
        $result = $conn->query($query);
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<div class="container mt-5">
    <h3 class="fw-bold mb-4 text-danger font-monospace"><i class="bi bi-terminal"></i> Root SQL Console</h3>
    
    <div class="card shadow-sm bg-dark text-white p-4 mb-4">
        <form method="POST">
            <label class="form-label text-info">Execute Raw Query:</label>
            <textarea name="query" class="form-control bg-black text-success font-monospace mb-3" rows="5"><?= htmlspecialchars($query) ?></textarea>
            <button type="submit" class="btn btn-info w-100 fw-bold">Run Query</button>
        </form>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><strong>Error:</strong> <?= $error ?></div>
    <?php elseif ($result): ?>
        <div class="table-responsive">
            <table class="table table-bordered bg-white shadow-sm">
                <thead class="table-light">
                    <tr>
                        <?php if(is_object($result)){
                            $fields = $result->fetch_fields();
                            foreach($fields as $f) echo "<th>{$f->name}</th>";
                        } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(is_object($result)): while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <?php foreach($row as $val) echo "<td>".htmlspecialchars($val)."</td>"; ?>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td class="text-center py-4">Query Successful. Affected rows: <?= $conn->affected_rows ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>