<?php
include "../config/db.php";
// include "../config/auth_check.php";

$response_id = $_GET['response_id'];

// Get form name
$formQuery = "
SELECT f.form_name
FROM form_responses r
JOIN forms f ON f.id = r.form_id
WHERE r.id = $response_id
";
$form = $conn->query($formQuery)->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Response Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2>Response Details</h2>
            <h5 class="text-muted">Form: <?= htmlspecialchars($form['form_name']) ?></h5>
        </div>
        <a href="javascript:history.back()" class="btn btn-secondary">⬅ Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Field Name</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $query = "
                    SELECT ff.label, frv.value
                    FROM form_response_values frv
                    JOIN form_fields ff ON ff.id = frv.field_id
                    WHERE frv.response_id = $response_id
                    ";

                    $result = $conn->query($query);

                    if ($result->num_rows == 0) {
                        echo "<tr><td colspan='2' class='text-center'>No data found</td></tr>";
                    }

                    while ($row = $result->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($row['label']) ?></td>
                            <td><?= htmlspecialchars($row['value']) ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
