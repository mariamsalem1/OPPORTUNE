<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "webproj";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT Id, fname, lname, pass, dob, gender, education, email, country, city, role, profile_img FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Registered Users</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/nav.js" defer></script>
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a href="dashboard (1).php" class="logo">
        <span class="logo-mark">O</span>
        Opportune
      </a>
      <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <nav class="main-nav">
        <ul>
          <li><a href="dashboard (1).php" class="nav-link">Dashboard</a></li>
          <li><a href="post_internship.php" class="nav-link">Post</a></li>
          <li><a href="delete_internship.php" class="nav-link">Delete</a></li>
          <li><a href="view_applications.php" class="nav-link is-active">View applications</a></li>
          <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="site-main">
    <div class="page-head">
      <div>
        <h1>Registered users</h1>
        <p class="muted">Everyone currently in the Opportune directory.</p>
      </div>
      <a href="dashboard (1).php" class="btn btn-secondary">Back to dashboard</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
      <div class="table-card">
        <table class="data-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>First name</th>
              <th>Last name</th>
              <th>Password</th>
              <th>Date of birth</th>
              <th>Gender</th>
              <th>Education</th>
              <th>Email</th>
              <th>Country</th>
              <th>City</th>
              <th>Role</th>
              <th>Profile</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['Id']); ?></td>
                <td><?php echo htmlspecialchars($row['fname']); ?></td>
                <td><?php echo htmlspecialchars($row['lname']); ?></td>
                <td>••••••••</td>
                <td><?php echo htmlspecialchars($row['dob']); ?></td>
                <td><?php echo htmlspecialchars($row['gender']); ?></td>
                <td><?php echo htmlspecialchars($row['education']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['country']); ?></td>
                <td><?php echo htmlspecialchars($row['city']); ?></td>
                <td><span class="chip"><?php echo htmlspecialchars($row['role']); ?></span></td>
                <td>
                  <?php if (!empty($row['profile_img'])): ?>
                    <img src="<?php echo htmlspecialchars($row['profile_img']); ?>" alt="Profile Image" class="profile-pic" style="width:48px;height:48px;margin:0">
                  <?php else: ?>
                    <span class="muted">No image</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty">
        <h3>No users found</h3>
        <p>The directory is empty.</p>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>

<?php
$conn->close();
?>
