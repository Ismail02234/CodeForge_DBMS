<?php 
session_start();
include 'config/db.php'; 

// 1. Session Protection: Redirect to login if no user is active
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Define the active user ID from the session
$uId = $_SESSION['user_id']; 

include 'includes/header.php'; 

// 3. Fetch User Summary (Direct Lookup using session ID)
$userQuery = $conn->query("SELECT * FROM Users WHERE id = '$uId'");
$user = $userQuery->fetch_assoc();

// 4. Identify Weakest Topic (Aggregation Logic)
// This identifies the category where the user has the fewest successful solves
$weakTopicSql = "SELECT p.topic, COUNT(s.id) as solved_count 
                 FROM Problems p 
                 LEFT JOIN Submissions s ON p.id = s.problemId AND s.userId = '$uId' AND s.verdict = 'AC'
                 GROUP BY p.topic 
                 ORDER BY solved_count ASC 
                 LIMIT 1";
$weakTopicResult = $conn->query($weakTopicSql)->fetch_assoc();
$weakestTopic = $weakTopicResult['topic'] ?? 'General';

// 5. Fetch Recommendations (Set Difference / Subquery Logic)
// Suggests 3 problems in the weakest topic that are NOT in the user's submission history
$recSql = "SELECT * FROM Problems 
           WHERE topic = '$weakestTopic' 
           AND id NOT IN (SELECT problemId FROM Submissions WHERE userId = '$uId' AND verdict = 'AC')
           LIMIT 3";
$recommendations = $conn->query($recSql);

// 6. Calculate Topic Mastery (Correlated Subquery Logic)
// Compares User Solves vs. Global Problems per category to generate percentage
$masterySql = "SELECT p.topic, 
               COUNT(p.id) as total_probs,
               (SELECT COUNT(DISTINCT s.problemId) 
                FROM Submissions s 
                WHERE s.userId = '$uId' 
                AND s.problemId IN (SELECT id FROM Problems WHERE topic = p.topic)
                AND s.verdict = 'AC') as solved_count
               FROM Problems p
               GROUP BY p.topic";
$masteryResults = $conn->query($masterySql);
?>

<div class="container mt-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="fw-bold">Welcome, <?= htmlspecialchars($user['username']) ?>!</h1>
            <p class="text-muted">Viewing live analytics for User ID: <span class="badge bg-secondary"><?= $uId ?></span></p>
        </div>
        <div class="col-md-4 text-end">
            <div class="p-3 bg-white shadow-sm rounded border-start border-4 border-primary">
                <small class="text-uppercase fw-bold text-muted d-block">Global Rating</small>
                <span class="h2 fw-bold text-primary"><?= $user['rating'] ?></span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="bi bi-rocket-takeoff text-warning"></i> Personalized Training
                    </h5>
                    <div class="alert alert-info border-0 bg-light mb-4">
                        Based on your history, you can improve by focusing on <strong><?= htmlspecialchars($weakestTopic) ?></strong>.
                    </div>
                    
                    <div class="list-group list-group-flush">
                        <?php if ($recommendations && $recommendations->num_rows > 0): ?>
                            <?php while($rec = $recommendations->fetch_assoc()): ?>
                                <a href="solve.php?id=<?= $rec['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center rounded mb-2 border shadow-sm">
                                    <div>
                                        <span class="fw-bold text-primary"><?= $rec['title'] ?></span>
                                        <div class="small text-muted">Topic: <?= $rec['topic'] ?></div>
                                    </div>
                                    <span class="btn btn-sm btn-outline-primary">Solve <i class="bi bi-chevron-right"></i></span>
                                </a>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="text-center p-3">
                                <i class="bi bi-stars text-success h1"></i>
                                <p class="text-muted mt-2">You've solved all recommended problems in this category!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pie-chart-fill text-info"></i> Skill Proficiency</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php while($m = $masteryResults->fetch_assoc()): 
                            $percentage = ($m['total_probs'] > 0) ? ($m['solved_count'] / $m['total_probs']) * 100 : 0;
                        ?>
                            <div class="col-md-6 mb-4">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="small fw-bold"><?= htmlspecialchars($m['topic']) ?></span>
                                    <span class="small text-muted"><?= $m['solved_count'] ?> / <?= $m['total_probs'] ?></span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-info progress-bar-striped" style="width: <?= $percentage ?>%"></div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-dark text-white mb-4">
                <div class="card-body text-center py-4">
                    <h6 class="text-uppercase opacity-50 small">Problems Solved</h6>
                    <h1 class="display-2 fw-bold mb-0"><?= $user['solvedCount'] ?></h1>
                    <div class="mt-3">
                        <span class="badge bg-primary px-3 py-2"><?= $user['rank'] ?></span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Academic Context</h6>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-mortarboard h2 text-muted me-3"></i>
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($user['university']) ?></div>
                            <a href="university.php" class="small text-primary text-decoration-none">University Rankings →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
