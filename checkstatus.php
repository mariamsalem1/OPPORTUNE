<?php
session_start();
include("connection.php"); 


if (!isset($_SESSION['Id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$stud_id = $_SESSION['Id'];

$sql = "SELECT r.req_id, r.status, i.company_name, i.job_description, u.cv
        FROM requests r
        JOIN internships i ON r.post_id = i.post_id
        JOIN upload_cv u ON r.cv_id = u.cv_id
        WHERE r.stud_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $stud_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Internship Requests</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/nav.js" defer></script>
</head>
<body>
<header class="site-header">
     <div class="header-inner">
      <a href="finalhomepage (1).html" class="logo">
        <span class="logo-mark">O</span>
        Opportune
      </a>
      <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <nav class="main-nav">
        <ul>
          <li><a href="finalhomepage (1).html" class="nav-link">Home</a></li>
          <li><a href="finalhomepage (1).html#why-opportune" class="nav-link">Why Opportune</a></li>
          <li><a href="test.php" class="nav-link">Internships</a></li>
          <li><a href="checkstatus.php" class="nav-link is-active">Apply status</a></li>
          <li><a href="finalhomepage (1).html#contact-section" class="nav-link">Contact</a></li>
          <li><a href="myaccount.php" class="nav-link">My Account</a></li>
          <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
        </ul>
      </nav>
    </div>
</header>

<main class="site-main">
    <div class="page-head">
      <div>
        <h1>Application status</h1>
        <p class="muted">Track every internship request you have submitted.</p>
      </div>
      <a href="test.php" class="btn">Find internships</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
    <div class="table-card">
    <table class="data-table">
        <tr>
            <th>Company</th>
            <th>Job Description</th>
            <th>Uploaded CV</th>
            <th>Status</th>
        </tr>
        <?php
            while ($row = $result->fetch_assoc()) {
                $statusClass = 'badge-pending';
                switch (strtolower($row['status'])) {
                    case 'pending':
                        $statusClass = 'badge-pending';
                        break;
                    case 'accepted':
                        $statusClass = 'badge-accepted';
                        break;
                    case 'rejected':
                        $statusClass = 'badge-rejected';
                        break;
                }
                echo "<tr>
                        <td>" . htmlspecialchars($row['company_name']) . "</td>
                        <td>" . htmlspecialchars($row['job_description']) . "</td>
                        <td><a href='cv_uploads/" . urlencode($row['cv']) . "' target='_blank'>View CV</a></td>
                        <td><span class='badge $statusClass'>" . ucfirst($row['status']) . "</span></td>
                    </tr>";
            }
        ?>
    </table>
    </div>
    <?php else: ?>
      <div class="empty">
        <h3>No applications yet</h3>
        <p>You have not applied to any internships yet.</p>
        <div class="btn-row" style="justify-content:center">
          <a href="test.php" class="btn">Browse internships</a>
        </div>
      </div>
    <?php endif; ?>
</main>
</body>
</html>
