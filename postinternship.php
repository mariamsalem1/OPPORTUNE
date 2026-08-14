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

$success = "";
$error = "";


function generateUniquePostID($conn) {
    do {
        $post_id = rand(10000, 99999);
        $check_sql = "SELECT post_id FROM internships WHERE post_id = '$post_id'";
        $result = $conn->query($check_sql);
    } while ($result && $result->num_rows > 0);
    return $post_id;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['Id'])) {
        $error = "Error: HR user not logged in.";
    } else {
        $user_id = $_SESSION['Id']; 

        $post_id = generateUniquePostID($conn);
        $company_name = $_POST["company_name"];
        $hr_name = $_POST["hr_name"];
        $job_description = $_POST["job_description"];
        $qualifications = $_POST["qualifications"];

        $sql = "INSERT INTO internships (post_id, company_name, hr_name, job_description, qualifications, user_id)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("issssi", $post_id, $company_name, $hr_name, $job_description, $qualifications, $user_id);

            if ($stmt->execute()) {
                $success = "New internship posted successfully! Post ID: $post_id";
                header("Location: postinternship.php");
                exit();
            } else {
                $error = "Error executing statement: " . $stmt->error;
            }
        } else {
            $error = "Error preparing SQL: " . $conn->error;
        }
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
          <li><a href="postinternship.php" class="nav-link is-active">Post internship</a></li>
          <li><a href="viewrequests.php" class="nav-link">View requests</a></li>
          <li><a href="veiwpostedinternships.php" class="nav-link">Posted roles</a></li>
          <li><a href="myaccount.php" class="nav-link">My Account</a></li>
          <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="site-main">
    <div class="form-card">
      <h2>Post a new internship</h2>
      <p class="form-lead">Students will see this role on the internships board.</p>

      <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php elseif ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
      <?php endif; ?>

      <form action="postinternship.php" method="post" enctype="multipart/form-data">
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
        <a href="finalhomepage.php" class="btn btn-secondary">Home</a>
        <a href="veiwpostedinternships.php" class="btn btn-secondary">View your internships</a>
      </div>
    </div>
  </main>
</body>
</html>
