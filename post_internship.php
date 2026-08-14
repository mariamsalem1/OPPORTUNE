<?php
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $post_id = $_POST["post_id"];
  $company_name = $_POST["company_name"];
  $hr_name = $_POST["hr_name"];
  $job_description = $_POST["job_description"];
  $qualifications = $_POST["qualifications"];


  
  
    $sql = ("INSERT INTO internships ( post_id,company_name, hr_name,  job_description, qualifications) VALUES ('$post_id', '$company_name', '$hr_name','$job_description', '$qualifications')");
      if ($conn->query($sql) === TRUE) {
        echo "New record created successfully!";
        header("Location: post_internship.php");
        $conn->close();
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post Internship</title>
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
          <li><a href="post_internship.php" class="nav-link is-active">Post</a></li>
          <li><a href="delete_internship.php" class="nav-link">Delete</a></li>
          <li><a href="view_applications.php" class="nav-link">View applications</a></li>
          <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="site-main">
    <div class="form-card">
      <h2>Post internship</h2>
      <p class="form-lead">Add a new listing to the internships board.</p>

      <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php elseif ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
      <?php endif; ?>

      <form action="post_internship.php" method="post" enctype="multipart/form-data">
        <label for="post_id">Post ID</label>
        <input type="text" id="post_id" name="post_id" required>

        <label for="company_name">Company name</label>
        <input type="text" id="company_name" name="company_name" required>

        <label for="hr_name">HR name</label>
        <input type="text" id="hr_name" name="hr_name" required>

        <label for="job_description">Job description</label>
        <textarea id="job_description" name="job_description" rows="4" required></textarea>

        <label for="qualifications">Qualifications</label>
        <textarea id="qualifications" name="qualifications" rows="4" required></textarea>

        <button type="submit" class="btn btn-block">Post internship</button>
      </form>

      <div class="btn-row">
        <a href="dashboard (1).php" class="btn btn-secondary">Back to dashboard</a>
      </div>
    </div>
  </main>
</body>
</html>
