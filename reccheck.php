<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'recruiter') { //$_SESSION['user_id']
    die("Access denied. Recruiter login required.");
}
?>
