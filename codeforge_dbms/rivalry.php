<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

// 1. Fetch all users for the selection dropdowns
$userList = $conn->query("SELECT id, username FROM Users ORDER BY username ASC");
$users = [];
while($row = $userList->fetch_assoc()) {
    $users[] = $row;
}

// 2. Get selected IDs from GET request or default to the first two users in the DB
$u1_id = $_GET['u1'] ?? ($users[0]['id'] ?? '');
$u2_id = $_GET['u2'] ?? ($users[1]['id'] ?? '');

// 3. Fetch full data for both selected users directly from the database
$u1_data = $conn->query("SELECT * FROM Users WHERE id = '$u1_id'")->fetch_assoc();
$u2_data = $conn->query("SELECT * FROM Users WHERE id = '$u2_id'")->fetch_assoc();
?>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold"><i class="bi bi-fire text-danger"></i> Rivalry Comparison</h2>
        <p class="text-muted">Comparing live stats from the <code>Users</code> and <code>Universities</code> tables.</p>
    </div>
    
    <form class="row g-3 mb-5 justify-content-center" method="GET">
        <div class="col-md-4">
            <label class="form-label fw-bold">User 1</label>
            <select name="u1" class="form-select border-primary" onchange="this.form.submit()">
                <?php foreach($users as $user): ?>
                    <option value="<?= $user['id'] ?>" <?= ($u1_id == $user['id']) ? 'selected' : '' ?>>
                        <?= $user['username'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-1 text-center d-none d-md-block" style="margin-top: 45px;">
            <span class="badge bg-dark rounded-circle p-2">VS</span>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold">User 2</label>
            <select name="u2" class="form-select border-danger" onchange="this.form.submit()">
                <?php foreach($users as $user): ?>
                    <option value="<?= $user['id'] ?>" <?= ($u2_id == $user['id']) ? 'selected' : '' ?>>
                        <?= $user['username'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <?php if ($u1_data && $u2_data): ?>
    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0"><?= $u1_data['username'] ?></h4>
                    <small><?= $u1_data['university'] ?></small>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="text-muted d-block">Current Rating</span>
                        <h1 class="display-4 fw-bold text-primary"><?= $u1_data['rating'] ?></h1>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Solved Problems</span>
                        <span class="fw-bold"><?= $u1_data['solvedCount'] ?></span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-primary" style="width: <?= min(($u1_data['solvedCount']/500)*100, 100) ?>%"></div>
                    </div>
                    <p class="mt-3 badge bg-light text-dark border"><?= $u1_data['rank'] ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-2 d-flex align-items-center justify-content-center my-4 my-md-0">
            <div class="vr d-none d-md-block h-100"></div>
            <h1 class="display-3 text-muted opacity-25">⚔️</h1>
            <div class="vr d-none d-md-block h-100"></div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header bg-danger text-white text-center py-3">
                    <h4 class="mb-0"><?= $u2_data['username'] ?></h4>
                    <small><?= $u2_data['university'] ?></small>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <span class="text-muted d-block">Current Rating</span>
                        <h1 class="display-4 fw-bold text-danger"><?= $u2_data['rating'] ?></h1>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Solved Problems</span>
                        <span class="fw-bold"><?= $u2_data['solvedCount'] ?></span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-danger" style="width: <?= min(($u2_data['solvedCount']/500)*100, 100) ?>%"></div>
                    </div>
                    <p class="mt-3 badge bg-light text-dark border"><?= $u2_data['rank'] ?></p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>