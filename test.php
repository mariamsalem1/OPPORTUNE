<?php
// DB connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "webproj";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT post_id, company_name, hr_name, job_description, qualifications FROM internships";
$result = $conn->query($sql);
?>

<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Opportune - Internships</title>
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
          <li><a href="test.php" class="nav-link is-active">Internships</a></li>
          <li><a href="checkstatus.php" class="nav-link">Apply status</a></li>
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
        <h1>Open internships</h1>
        <p class="muted">Browse roles and apply with your CV.</p>
      </div>
      <div class="search-bar">
        <input type="search" id="job-search" placeholder="Search company or role..." aria-label="Search internships">
      </div>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
      <div class="jobs-grid">
        <?php
          while($row = $result->fetch_assoc()) {
              $company = htmlspecialchars($row["company_name"]);
              $initial = strtoupper(substr($row["company_name"], 0, 1));
              $desc = htmlspecialchars($row["job_description"]);
              $qual = htmlspecialchars($row["qualifications"]);
              $hr = htmlspecialchars($row["hr_name"]);
              $postId = htmlspecialchars($row["post_id"]);
              $search = htmlspecialchars(strtolower($row["company_name"] . " " . $row["job_description"] . " " . $row["qualifications"]));
              echo "<article class='job-card' data-search='" . $search . "'>";
              echo "<div class='job-top'><div class='company-avatar'>" . $initial . "</div><div>";
              echo "<h3>" . $company . "</h3>";
              echo "<p class='job-meta'>HR: " . $hr . " · Post #" . $postId . "</p>";
              echo "</div></div>";
              echo "<p class='job-desc'>" . $desc . "</p>";
              echo "<p class='job-meta'>" . $qual . "</p>";
              echo "<div class='job-foot'><span class='chip'>Open role</span>";
              echo "<a href='job_offer.php?post_id=" . urlencode($row["post_id"]) . "' class='btn'>Apply now</a>";
              echo "</div></article>";
          }
        ?>
      </div>
    <?php else: ?>
      <div class="empty">
        <h3>No internships yet</h3>
        <p>Check back soon — new roles are posted by HR partners regularly.</p>
      </div>
    <?php endif; ?>
    <?php $conn->close(); ?>
  </main>
</body>
</html>
