<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

$pId = $_GET['id'] ?? 'p1';
$problem = $conn->query("SELECT * FROM Problems WHERE id = '$pId'")->fetch_assoc();

// LOGIC: Handle Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uId = 'u1'; // Default dummy user for demo
    $subId = 'sub_' . date('His');
    
    // 1. Record the submission
    $sqlSub = "INSERT INTO Submissions (id, problemId, userId, verdict, language) 
               VALUES ('$subId', '$pId', '$uId', 'AC', 'C++')";
    
    if ($conn->query($sqlSub)) {
        // 2. Update User's Solved Count
        $conn->query("UPDATE Users SET solvedCount = solvedCount + 1 WHERE id = '$uId'");
        
        // 3. Update Problem's Solve Count
        $conn->query("UPDATE Problems SET solvedBy = solvedBy + 1 WHERE id = '$pId'");
        
        echo "<script>window.location.href='problems.php?status=success';</script>";
    }
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-5">
            <div class="card border-0 bg-light p-3 shadow-sm">
                <h3><?php echo $problem['title']; ?></h3>
                <p class="badge bg-info text-dark w-25"><?php echo $problem['topic']; ?></p>
                <hr>
                <h5>Task:</h5>
                <p>Implement the logic for <strong><?php echo $problem['title']; ?></strong>. 
                Ensure your code handles all edge cases mentioned in the problem set.</p>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted">Submit Your Solution</label>
                            <textarea class="form-control" rows="10" placeholder="Enter your code here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100 shadow-sm">
                            <i class="bi bi-cloud-arrow-up"></i> Submit and Update Stats
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>