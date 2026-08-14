<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "webproj";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['Id'])) {
  die("You must be logged in to view your internships.");
}

$user_id = $_SESSION['Id'];

$sql = "SELECT * FROM internships WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Posted Internships</title>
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
          <li><a href="viewrequests.php" class="nav-link">View requests</a></li>
          <li><a href="veiwpostedinternships.php" class="nav-link is-active">Posted roles</a></li>
          <li><a href="myaccount.php" class="nav-link">My Account</a></li>
          <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="site-main">
    <div class="page-head">
      <div>
        <h1>Internships you have posted</h1>
        <p class="muted">Every role attached to your HR account.</p>
      </div>
      <a href="postinternship.php" class="btn">Post another</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
      <div class="table-card">
      <table class="data-table">
        <tr>
          <th>Post ID</th>
          <th>Company</th>
          <th>HR name</th>
          <th>Job description</th>
          <th>Qualifications</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['post_id']); ?></td>
            <td><?php echo htmlspecialchars($row['company_name']); ?></td>
            <td><?php echo htmlspecialchars($row['hr_name']); ?></td>
            <td><?php echo htmlspecialchars($row['job_description']); ?></td>
            <td><?php echo htmlspecialchars($row['qualifications']); ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
      </div>
      <div class="btn-row">
        <a href="finalhomepage.php" class="btn btn-secondary">Back to homepage</a>
        <a href="viewrequests.php" class="btn">View requests</a>
      </div>
    <?php else: ?>
      <div class="empty">
        <h3>No internships yet</h3>
        <p>You haven't posted any internships yet.</p>
        <div class="btn-row" style="justify-content:center">
          <a href="postinternship.php" class="btn">Post internship</a>
        </div>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
