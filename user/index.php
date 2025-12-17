<?php
session_start(); // Start the session at the very top
include "../config/db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo '<div class="container mt-5">';
    echo '<div class="alert alert-warning text-center">Please <a href="../auth/login.php" class="alert-link">login</a> to access forms.</div>';
    echo '</div>';
    exit;
}

$user_id = $_SESSION['user_id'];

// if (isset($_GET['success'])) {
//     echo "<p style='color:green;'>Form submitted successfully!</p>";
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select a Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Select a Form</h2>

    <!-- <a href="../auth/logout.php" class="btn btn-danger btn-lg">Logout</a> -->
     <div class="d-flex justify-content-end mb-3">
    <a href="../auth/logout.php" class="btn btn-danger">
        Logout
    </a>
</div>

    
    <div class="list-group">
    <?php
    $result = $conn->query("SELECT * FROM forms");
    
    if ($result->num_rows == 0) {
        echo '<p class="text-center">No forms available at the moment.</p>';
    } else {
        while($row = $result->fetch_assoc()) {
            echo "<a href='form.php?form_id={$row['id']}' class='list-group-item list-group-item-action'>
                    {$row['form_name']}
                  </a>";
        }
    }
    ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
