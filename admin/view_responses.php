<?php
include "../config/db.php";
// include "../config/auth_check.php";

$form_id = $_GET['form_id'];

// Get form name
$form = $conn->query("SELECT form_name FROM forms WHERE id=$form_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Responses</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Responses for: <?= htmlspecialchars($form['form_name']) ?></h2>
        <a href="view_forms.php" class="btn btn-secondary">Back to Forms</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Response ID</th>
                            <th>Submitted At</th>
                            <th>View Details</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $responses = $conn->query(
                        "SELECT * FROM form_responses 
                         WHERE form_id=$form_id 
                         ORDER BY submitted_at DESC"
                    );

                    if ($responses->num_rows == 0) {
                        echo "<tr><td colspan='3' class='text-center'>No Responses Yet</td></tr>";
                    }

                    while ($r = $responses->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><?= $r['submitted_at'] ?></td>
                            <td>
                                <a href="view_form_response_values.php?response_id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
