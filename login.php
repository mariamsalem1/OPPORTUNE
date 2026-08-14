<?php
require 'connection.php';

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    if (isset($_POST['login'])) {
        $Id = mysqli_real_escape_string($conn, $_POST['Id']);
        $pass = mysqli_real_escape_string($conn, $_POST['pass']);

        $sql = "SELECT * FROM users WHERE Id = '$Id'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($pass, $user['pass'])) {
                $_SESSION['Id'] = $user['Id'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'recruiter') {
                    header("Location: dashboard (1).php");
                } 
                if ($user['role'] === 'HR') {
                    header("Location: finalhomepage.php");
                } 
                else {
                    header("Location: finalhomepage (1).html");
                }
                exit();
            } else {
                $login_error = "Incorrect password!";
            }
        } else {
            $login_error = "No user found with this ID!";
        }
    }

    
    if (isset($_POST['register'])) {
        $Id = mysqli_real_escape_string($conn, $_POST['Id']);
        $fname = mysqli_real_escape_string($conn, $_POST['fname']);
        $lname = mysqli_real_escape_string($conn, $_POST['lname']);
        $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
        $dob = $_POST['dob'];
        $gender = $_POST['gender'];
        $education = $_POST['education'];
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $country = $_POST['country'];
        $city = $_POST['city'];
        $role = $_POST['role'];
        $note = mysqli_real_escape_string($conn, $_POST['note']);

        
        $profile_img = '';
        if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
            $upload_dir = 'uploads/';
            $profile_img = $upload_dir . basename($_FILES['profile_img']['name']);
            move_uploaded_file($_FILES['profile_img']['tmp_name'], $profile_img);
        }

        $checkSql = "SELECT * FROM users WHERE Id = '$Id'";
        $checkResult = $conn->query($checkSql);

        if ($checkResult->num_rows > 0) {
            $register_error = "User already exists!";
        } else {
            $sql = "INSERT INTO users (Id, fname, lname, pass, dob, gender, education, email, country, city, role, note, profile_img)
                    VALUES ('$Id', '$fname', '$lname', '$pass', '$dob', '$gender', '$education', '$email', '$country', '$city', '$role', '$note', '$profile_img')";
            if ($conn->query($sql) === TRUE) {
                $register_success = "Registration successful! Please log in.";
            } else {
                $register_error = "Registration failed: " . $conn->error;
            }
        }
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Welcome to Opportune</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
  <aside class="auth-brand">
    <div>
      <a href="login.php" class="logo" style="color:#fff">
        <span class="logo-mark">O</span>
        Opportune
      </a>
      <h1>Find internships that actually move your career.</h1>
      <p>Connect with companies, apply with your CV, and track every request in one place.</p>
      <ul class="auth-points">
        <li>Curated roles from partner companies</li>
        <li>Simple applications with CV upload</li>
        <li>Live status for every request you send</li>
      </ul>
    </div>
    <p>Built for students, HR teams, and recruiters.</p>
  </aside>

  <div class="auth-panel">
    <div class="auth-card" role="main">
      <div class="container" id="loginForm" role="form">
        <h2>Welcome back</h2>
        <p class="form-lead">Log in to continue to Opportune.</p>
        <?php if (isset($login_error)) echo "<p class='alert alert-error'>$login_error</p>"; ?>
        <form method="post" action="login.php">
          <label for="login-id">Student / staff ID</label>
          <input type="text" id="login-id" name="Id" placeholder="Enter your ID" required />

          <label for="login-pass">Password</label>
          <input type="password" id="login-pass" name="pass" placeholder="Enter password" required />

          <button type="submit" name="login" class="btn btn-block">Login</button>
        </form>
        <div class="switch-form">
          Don't have an account? <a onclick="toggleForms()">Register here</a>
        </div>
      </div>

      <div class="container hidden" id="registerForm" role="form">
        <h2>Create account</h2>
        <p class="form-lead">Join as a student, HR member, or recruiter.</p>
        <?php 
          if (isset($register_success)) echo "<p class='alert alert-success'>$register_success</p>"; 
          if (isset($register_error)) echo "<p class='alert alert-error'>$register_error</p>"; 
        ?>
        <form method="post" action="login.php" enctype="multipart/form-data">
          <label for="reg-id">National ID *</label>
          <input type="text" id="reg-id" name="Id" required>

          <label for="fname">First name *</label>
          <input type="text" id="fname" name="fname" required>

          <label for="lname">Last name *</label>
          <input type="text" id="lname" name="lname" required>

          <label for="reg-pass">Password *</label>
          <input type="password" id="reg-pass" name="pass" required>

          <label for="dob">Date of birth</label>
          <input type="date" id="dob" name="dob">

          <fieldset class="gender-group">
            <legend>Gender</legend>
            <label><input type="radio" name="gender" value="Male"> Male</label>
            <label><input type="radio" name="gender" value="Female"> Female</label>
            <label><input type="radio" name="gender" value="Other"> Other</label>
          </fieldset>

          <label for="education">Education</label>
          <select id="education" name="education">
            <option value="undergraduate">Undergraduate</option>
            <option value="gapyear">Gap Year</option>
            <option value="bachelor">Has Bachelor's Degree</option>
          </select>

          <label for="email">Email</label>
          <input type="email" id="email" name="email">

          <label for="country">Country</label>
          <select id="country" name="country">
            <option value="usa">United States</option>
            <option value="uk">United Kingdom</option>
            <option value="canada">Canada</option>
            <option value="nigeria">Nigeria</option>
            <option value="india">India</option>
            <option value="germany">Germany</option>
          </select>

          <label for="city">City</label>
          <select id="city" name="city">
            <option value="newyork">New York</option>
            <option value="london">London</option>
            <option value="toronto">Toronto</option>
            <option value="lagos">Lagos</option>
            <option value="mumbai">Mumbai</option>
            <option value="berlin">Berlin</option>
          </select>

          <label for="role">Role</label>
          <select id="role" name="role">
            <option value="student">Student</option>
            <option value="recruiter">Recruiter</option>
            <option value="HR">HR</option>
          </select>

          <label for="note">Note</label>
          <textarea id="note" name="note" rows="2" placeholder="Write something..."></textarea>

          <label for="profile_img">Profile image</label>
          <input type="file" id="profile_img" name="profile_img">

          <button type="submit" name="register" class="btn btn-block">Create account</button>
        </form>
        <div class="switch-form">
          Already have an account? <a onclick="toggleForms()">Login here</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    function toggleForms() {
      document.getElementById('loginForm').classList.toggle('hidden');
      document.getElementById('registerForm').classList.toggle('hidden');
    }
    <?php if (isset($register_success) || isset($register_error)): ?>
    toggleForms();
    <?php endif; ?>
  </script>
</body>
</html>
