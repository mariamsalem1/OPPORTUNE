<?php

if (isset($_POST['post_internship'])) {
    echo "<script>alert('Internship posted successfully!');</script>";

} elseif (isset($_POST['delete_internship'])) {
    echo "<script>alert('Internship deleted successfully!');</script>";

} elseif (isset($_POST['view_applications'])) {
    header("Location: view_applications.php");
    exit;


} elseif (isset($_POST['delete_submission'])) {
    echo "<script>alert('Submission deleted successfully!');</script>";
}
?>
