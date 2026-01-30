<?php 
include 'config/db.php'; 
include 'includes/header.php'; 
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-list-check"></i> Practice Arena</h2>
        <?php if(isset($_GET['status'])): ?>
            <div class="alert alert-success py-1">Submission Successful!</div>
        <?php endif; ?>
    </div>

    <div class="row">
        <?php
        $result = $conn->query("SELECT * FROM Problems ORDER BY id ASC");
        while($row = $result->fetch_assoc()):
        ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $row['title']; ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted"><?php echo $row['topic']; ?></h6>
                    <span class="badge bg-success mb-3">Easy</span>
                    <p class="card-text">Solved by: <strong><?php echo $row['solvedBy']; ?></strong> users</p>
                    <a href="solve.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100">Attempt Problem</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>