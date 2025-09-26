<?php
include 'common/db.php'; // $conn = new PDO(...);
include 'common/header.php';
include 'common/side_nav.php';

// Number of results per page
$results_per_page = 10;

// Determine the total number of records
$total_results_query = "SELECT COUNT(*) AS total FROM feedback";
$stmt_total = $conn->query($total_results_query);
$total_results = (int) $stmt_total->fetch(PDO::FETCH_ASSOC)['total'];

// Determine the total number of pages
$total_pages = $total_results > 0 ? ceil($total_results / $results_per_page) : 1;

// Get the current page or default to 1
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) {
    $current_page = 1;
} elseif ($current_page > $total_pages) {
    $current_page = $total_pages;
}

// Calculate the starting record for the current page
$start_from = ($current_page - 1) * $results_per_page;

// Fetch the records for the current page (PostgreSQL uses OFFSET/LIMIT)
$sql = "SELECT * FROM feedback ORDER BY submission_date DESC LIMIT :limit OFFSET :offset";
$stmt = $conn->prepare($sql);
$stmt->bindValue(':limit', $results_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $start_from, PDO::PARAM_INT);
$stmt->execute();
$feedback_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Feedback - Beta-Testers Analytics Overview</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="assets/css/dashboard-styles.css">
</head>
<body>
    <div class="admin-layout">
        <div class="main-content">
            <div class="container py-4">
                <div class="card pd-20" style="padding: 20px;">
                    <h1 style="color: #fff;" class="mt-4 mb-4">Feedback Submissions</h1>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Rating</th>
                                    <th>Message</th>
                                    <th>Reward</th>
                                    <th>Testing Team</th>
                                    <th>Updates</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($feedback_list)): ?>
                                    <?php foreach ($feedback_list as $row): ?>
                                        <tr>
                                            <td data-label="ID"><?= htmlspecialchars($row['id']) ?></td>
                                            <td data-label="First Name"><?= htmlspecialchars($row['first_name']) ?></td>
                                            <td data-label="Last Name"><?= htmlspecialchars($row['last_name']) ?></td>
                                            <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
                                            <td data-label="Rating"><?= htmlspecialchars($row['experience']) ?></td>
                                            <td data-label="Message" style="word-wrap: break-word;" width="20%">
                                                <?= htmlspecialchars($row['message']) ?>
                                            </td>
                                            <td data-label="Reward"><?= htmlspecialchars($row['reward']) ?></td>
                                            <td data-label="Testing Team"><?= $row['testing_team'] ? 'Yes' : 'No' ?></td>
                                            <td data-label="Updates"><?= $row['updates'] ? 'Yes' : 'No' ?></td>
                                            <td data-label="Date"><?= htmlspecialchars($row['submission_date']) ?></td>
                                            <td data-label="Action">
                                                <a href="function.php?delete_feedback_id=<?= urlencode($row['id']) ?>"> 
                                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan='11'>No feedback submitted yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <nav>
                        <ul class="pagination justify-content-center">
                            <?php if ($current_page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $current_page - 1 ?>">Previous</a>
                                </li>
                            <?php endif; ?>
                            <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                                <li class="page-item <?= ($page == $current_page) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page ?>"><?= $page ?></a>
                                </li>
                            <?php endfor; ?>
                            <?php if ($current_page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $current_page + 1 ?>">Next</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

<?php include 'common/footer.php'; ?>
</body>
</html>
