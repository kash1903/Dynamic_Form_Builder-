<?php
session_start(); // MUST be at the very top
include "../config/db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to submit a form.");
}

$user_id = $_SESSION['user_id'];
$form_id = $_POST['form_id'] ?? null;

if (!$form_id) {
    die("Invalid form submission.");
}

// Insert into form_responses
$stmt = $conn->prepare("INSERT INTO form_responses (form_id, user_id, submitted_at) VALUES (?, ?, NOW())");
$stmt->bind_param("ii", $form_id, $user_id);

if ($stmt->execute()) {
    // Get the last inserted response_id
    $response_id = $conn->insert_id;

    // Loop through submitted fields safely
    if (isset($_POST['fields']) && is_array($_POST['fields'])) {
        foreach ($_POST['fields'] as $field_id => $value) {
            $stmt2 = $conn->prepare("INSERT INTO form_response_values (response_id, field_id, value) VALUES (?, ?, ?)");
            $stmt2->bind_param("iis", $response_id, $field_id, $value);
            $stmt2->execute();
        }
    }

echo '
<div class="container-fluid vh-100 d-flex align-items-center justify-content-center bg-light">
    <div class="col-md-6 col-lg-5">
        <div class="alert alert-success alert-dismissible fade show text-center shadow-lg p-4" role="alert">
            <h3 class="mb-3">✅ Form Submitted Successfully</h3>
            <p class="fs-5 mb-4">
                Thank you for your response. Your data has been recorded.
            </p>
            <button type="button" class="btn btn-outline-success btn-lg" data-bs-dismiss="alert">
                Close
            </button>
        </div>
    </div>
</div>
';


echo "<script>
        setTimeout(function() {
            window.location.href = 'index.php';
        }, 3000);
      </script>";
} else {
    die("Error submitting form: " . $conn->error);
}
?>
