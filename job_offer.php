<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['Id'])) {
    die("You must be logged in to apply.");
}

if (!isset($_GET['post_id'])) {
    die("No internship selected.");
}

$post_id = intval($_GET['post_id']);

$stmt = $conn->prepare("SELECT * FROM internships WHERE post_id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    die("Internship not found.");
}
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["cv_file"])) {
    $Id = $_SESSION['Id'];
    $cv = $_FILES["cv_file"];
    $file_name = basename($cv["name"]);
    $target_dir = "cv_uploads/";
    $new_file_name = uniqid("cv_") . "_" . $file_name;
    $target_file = $target_dir . $new_file_name;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed = ["pdf", "doc", "docx", "jpg", "jpeg", "png"];

    if (!in_array($file_type, $allowed)) {
        echo "<script>alert('Invalid file type.');</script>";
    } else {
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($cv["tmp_name"], $target_file)) {
            $stmt2 = $conn->prepare("INSERT INTO upload_cv (Id, cv) VALUES (?, ?) 
                                     ON DUPLICATE KEY UPDATE cv = VALUES(cv)");
            $stmt2->bind_param("is", $Id, $new_file_name);
            if ($stmt2->execute()) {
                $cv_id = $conn->insert_id;
                if ($cv_id == 0) {
                    $cvCheck = $conn->prepare("SELECT cv_id FROM upload_cv WHERE Id = ?");
                    $cvCheck->bind_param("i", $Id);
                    $cvCheck->execute();
                    $cvResult = $cvCheck->get_result();
                    $cvRow = $cvResult->fetch_assoc();
                    $cv_id = $cvRow['cv_id'];
                    $cvCheck->close();
                }

                $stmt3 = $conn->prepare("INSERT INTO requests (stud_id, post_id, cv_id, status) 
                                         VALUES (?, ?, ?, 'Pending')");
                $stmt3->bind_param("iii", $Id, $post_id, $cv_id);
                if ($stmt3->execute()) {
                    echo "<script>alert('Application submitted successfully!');</script>";
                } else {
                    echo "<script>alert('Failed to submit request.');</script>";
                }

            } else {
                echo "<script>alert('Database error during CV upload.');</script>";
            }
        } else {
            echo "<script>alert('Error uploading file.');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Apply for Internship</title>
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
          <li><a href="test.php" class="nav-link">Internships</a></li>
          <li><a href="checkstatus.php" class="nav-link">Apply status</a></li>
          <li><a href="myaccount.php" class="nav-link">My Account</a></li>
          <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="site-main">
    <div class="detail-grid">
      <article class="card">
        <span class="eyebrow">Internship</span>
        <h1 class="display" style="font-size:2rem"><?= htmlspecialchars($row['company_name']) ?></h1>
        <p class="muted">HR contact: <?= htmlspecialchars($row['hr_name']) ?></p>

        <div class="mt-2">
          <h3>Job description</h3>
          <p><?= htmlspecialchars($row['job_description']) ?></p>
        </div>

        <div class="mt-2">
          <h3>Qualifications</h3>
          <p><?= htmlspecialchars($row['qualifications']) ?></p>
        </div>
      </article>

      <aside class="card">
        <h2>Submit your CV</h2>
        <p class="muted">PDF, DOC, DOCX, or image files.</p>
        <form method="post" enctype="multipart/form-data">
          <div class="dropzone">
            <strong>Upload your CV</strong>
            <p class="muted">Select a file to attach to this application.</p>
            <input type="file" name="cv_file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg" required>
          </div>
          <button type="submit" class="btn btn-block">Submit application</button>
        </form>
        <div class="btn-row">
          <a href="test.php" class="btn btn-secondary btn-block">Back to internships</a>
        </div>
      </aside>
    </div>
  </main>
</body>
</html>
