<?php
require_once 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Submission Successful</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="success-page">
    <div class="success-box">
      <div class="success-icon">✓</div>
      <h1>Application received</h1>
      <p class="muted">Your CV has been submitted. We’ll review your application and update your status soon.</p>
      <div class="btn-row" style="justify-content:center">
        <a href="test.php" class="btn">Browse internships</a>
        <a href="checkstatus.php" class="btn btn-secondary">View status</a>
      </div>
    </div>
  </main>
</body>
</html>
