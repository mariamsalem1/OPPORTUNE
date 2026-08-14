<?php
session_start();
$user_id = $_SESSION['Id']; 

$conn = new mysqli("localhost", "root", "", "webproj");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $request_id = intval($_POST['request_id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE requests SET status = ? WHERE req_id = ?");
    $stmt->bind_param("si", $status, $request_id);
    if ($stmt->execute()) {
        echo "<script>alert('Status updated!'); window.location.href='viewrequests.php';</script>";
        exit;
    } else {
        echo "<script>alert('Failed to update status.');</script>";
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['req_id'], $_POST['action'])) {
    $req_id = intval($_POST['req_id']);
    $status = ($_POST['action'] === "accept") ? "Accepted" : "Rejected";
    $stmt = $conn->prepare("UPDATE requests SET status = ? WHERE req_id = ?");
    $stmt->bind_param("si", $status, $req_id);
    $stmt->execute();
    $stmt->close();
}

$sql = "SELECT * FROM internships WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$internships = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Submissions - Opportune</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/nav.js" defer></script>
</head>
<body>
<header class="site-header">
  <div class="header-inner">
    <a href="finalhomepage.php" class="logo">
      <span class="logo-mark">O</span>
      Opportune
    </a>
    <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    <nav class="main-nav">
      <ul>
        <li><a href="finalhomepage.php" class="nav-link">Home</a></li>
        <li><a href="postinternship.php" class="nav-link">Post internship</a></li>
        <li><a href="viewrequests.php" class="nav-link is-active">View requests</a></li>
        <li><a href="veiwpostedinternships.php" class="nav-link">Posted roles</a></li>
        <li><a href="myaccount.php" class="nav-link">My Account</a></li>
        <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
      </ul>
    </nav>
  </div>
</header>

<main class="site-main">
  <div class="page-head">
    <div>
      <h1>Internship submissions</h1>
      <p class="muted">Accept, reject, or update status for each applicant.</p>
    </div>
    <a href="finalhomepage.php" class="btn btn-secondary">Home</a>
  </div>

  <?php
  $hasPosts = false;
  while ($post = $internships->fetch_assoc()) {
      $hasPosts = true;
      echo "<div class='request-card'>";
      echo "<h2>" . htmlspecialchars($post['company_name']) . " — " . htmlspecialchars($post['job_description']) . "</h2>";

      $post_id = $post['post_id'];
      $sqlReq = "SELECT r.req_id, r.status, u.fname, u.lname, cv.cv
                 FROM requests r
                 JOIN users u ON r.stud_id = u.id
                 JOIN upload_cv cv ON r.cv_id = cv.cv_id
                 WHERE r.post_id = ?";
      $stmtReq = $conn->prepare($sqlReq);
      $stmtReq->bind_param("i", $post_id);
      $stmtReq->execute();
      $submissions = $stmtReq->get_result();

      if ($submissions->num_rows > 0) {
          echo "<div class='table-card'><table class='data-table'><tr><th>Student name</th><th>CV</th><th>Status</th><th>Action</th></tr>";
          while ($row = $submissions->fetch_assoc()) {
              $statusClass = 'badge-pending';
              $st = strtolower($row['status']);
              if ($st === 'accepted') $statusClass = 'badge-accepted';
              if ($st === 'rejected') $statusClass = 'badge-rejected';
              echo "<tr>";
              echo "<td>" . htmlspecialchars($row['fname']) . " " . htmlspecialchars($row['lname']) . "</td>";
              echo "<td><a href='uploads/" . htmlspecialchars($row['cv']) . "' target='_blank' rel='noopener noreferrer'>View CV</a></td>";
echo "<td>";
echo "<span class='badge $statusClass'>" . htmlspecialchars($row['status']) . "</span> ";
echo "<form method='post' class='inline-form'>
<input type='hidden' name='request_id' value='" . $row['req_id'] . "'>
<select name='status'>
<option value='Pending'" . ($row['status'] == 'Pending' ? ' selected' : '') . ">Pending</option>
<option value='Accepted'" . ($row['status'] == 'Accepted' ? ' selected' : '') . ">Accepted</option>
<option value='Rejected'" . ($row['status'] == 'Rejected' ? ' selected' : '') . ">Rejected</option>
</select>
<button type='submit' name='update_status' class='btn'>Update</button>
</form>";
echo "</td>";
echo "<td>";
if (!$row['status'] || $row['status'] === 'Pending') {
echo "<form method='post' class='inline-form'>
<input type='hidden' name='req_id' value='" . $row['req_id'] . "'>
<button class='btn btn-success' name='action' value='accept'>Accept</button>
</form>
<form method='post' class='inline-form'>
<input type='hidden' name='req_id' value='" . $row['req_id'] . "'>
<button class='btn btn-danger' name='action' value='reject'>Reject</button>
</form>";

} else {
echo "—";
}
echo "</td></tr>";
}
echo "</table></div>";
} else {
echo "<p class='muted'>No student submissions for this post.</p>";
}
  echo "</div>";
}
if (!$hasPosts) {
    echo "<div class='empty'><h3>No internships posted</h3><p>Post a role first, then applicant CVs will appear here.</p><div class='btn-row' style='justify-content:center'><a href='postinternship.php' class='btn'>Post internship</a></div></div>";
}
?>

</main>
</body>
</html>
