<?php
session_start();
require 'connection.php'; 

header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");


if (!isset($_SESSION['Id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['Id'];

$query = "SELECT * FROM USERS WHERE Id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();


if (!$user) {
    die("Sorry, user details could not be loaded.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Account</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
          <li><a href="myaccount.php" class="nav-link is-active">My Account</a></li>
          <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="site-main">
    <div class="account-layout">
      <div class="profile-card">
        <img src="<?= htmlspecialchars($user['profile_img']) ?>" alt="Profile Picture" class="profile-pic">
        <h1><?= htmlspecialchars($user['fname'] . ' ' . $user['lname']) ?></h1>
        <p class="muted">Welcome back — this is your Opportune profile.</p>
        <span class="badge badge-pending" style="margin-top:0.75rem"><?= htmlspecialchars($user['role']) ?></span>

        <div class="profile-fields">
          <div class="field"><span>ID</span><?= htmlspecialchars($user['Id']) ?></div>
          <div class="field"><span>Email</span><?= htmlspecialchars($user['email']) ?></div>
          <div class="field"><span>Gender</span><?= htmlspecialchars($user['gender']) ?></div>
          <div class="field"><span>Education</span><?= htmlspecialchars($user['education']) ?></div>
          <div class="field"><span>Country</span><?= htmlspecialchars($user['country']) ?></div>
          <div class="field"><span>City</span><?= htmlspecialchars($user['city']) ?></div>
        </div>

        <div class="btn-row" style="justify-content:center">
          <a href="edit_account.php" class="btn"><i class="fas fa-user"></i> Edit profile</a>
          <a href="logout.php" class="btn btn-secondary"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
