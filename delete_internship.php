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

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $post_id = $_POST['post_id'];

    if (empty($post_id)) {
        $error = "Please provide a post ID.";
    } else {
        $stmt = $conn->prepare("DELETE FROM internships WHERE post_id = ?");
        $stmt->bind_param("i", $post_id); 

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $success = "internship with Post ID $post_id deleted successfully.";
            } else {
                $error = "No matching submission found for Post ID $post_id.";
            }
        } else {
            $error = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete internship</title>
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
          <li><a href="delete_internship.php" class="nav-link is-active">Delete</a></li>
          <li><a href="view_applications.php" class="nav-link">View applications</a></li>
          <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="site-main">
    <div class="form-card">
      <h2>Delete an internship</h2>
      <p class="form-lead">Enter the post ID of the listing you want to remove.</p>

      <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php elseif ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST" action="delete_internship.php">
        <label for="post_id">Post ID</label>
        <input type="number" id="post_id" name="post_id" required>

        <button type="submit" name="delete" class="btn btn-danger btn-block">Delete internship</button>
      </form>

      <div class="btn-row">
        <a href="dashboard (1).php" class="btn btn-secondary">Back to dashboard</a>
      </div>
    </div>
  </main>
</body>
</html>

<?php
$conn->close();
?>
