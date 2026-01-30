<?php 
include 'config/db.php'; 
include 'includes/header.php'; 
?>

<div class="container mt-5">
    <h2 class="mb-4 text-center fw-bold">University Leaderboard</h2>
    
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>University Name</th>
                    <th class="text-center">Active Students</th>
                    <th class="text-center">Total Solved</th>
                    <th>Top Performer (Dynamic)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // 1. Fetch all universities
                $univQuery = $conn->query("SELECT * FROM Universities ORDER BY name ASC");

                while($univ = $univQuery->fetch_assoc()):
                    $univName = $univ['name'];

                    // 2. DYNAMICALLY find the top student for this university
                    $topUserQuery = $conn->query("SELECT id, username, solvedCount 
                                                 FROM Users 
                                                 WHERE university = '$univName' 
                                                 ORDER BY solvedCount DESC LIMIT 1");
                    $topUser = $topUserQuery->fetch_assoc();
                    
                    // 3. Count total students in this university
                    $countQuery = $conn->query("SELECT COUNT(*) as total, SUM(solvedCount) as sum_solves 
                                                FROM Users WHERE university = '$univName'");
                    $stats = $countQuery->fetch_assoc();
                ?>
                <tr>
                    <td class="fw-bold text-primary"><?= htmlspecialchars($univName) ?></td>
                    <td class="text-center"><?= $stats['total'] ?></td>
                    <td class="text-center">
                        <span class="badge bg-success"><?= $stats['sum_solves'] ?? 0 ?></span>
                    </td>
                    <td>
                        <?php if($topUser): ?>
                            <a href="profile.php?id=<?= $topUser['id'] ?>" class="text-decoration-none">
                                <i class="bi bi-person-circle"></i> <?= htmlspecialchars($topUser['username']) ?>
                                <small class="text-muted">(<?= $topUser['solvedCount'] ?>)</small>
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">No students yet</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="university_compare.php?u1=<?= urlencode($univName) ?>" class="btn btn-sm btn-outline-dark">Compare</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>