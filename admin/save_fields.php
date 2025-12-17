<?php
include "../config/db.php";
// include "../config/auth_check.php";

$form_id  = (int)$_POST['form_id'];
$label    = $conn->real_escape_string($_POST['label']);
$type     = $_POST['type'];
$required = isset($_POST['required']) ? 1 : 0;

// Insert field
$conn->query("
    INSERT INTO form_fields (form_id, label, type, required)
    VALUES ($form_id, '$label', '$type', $required)
");

$field_id = $conn->insert_id;

// Insert options (if any)
if (!empty($_POST['options'])) {
    $options = explode(",", $_POST['options']);
    foreach ($options as $opt) {
        $opt = trim($conn->real_escape_string($opt));
        $conn->query("
            INSERT INTO field_options (field_id, option_text)
            VALUES ($field_id, '$opt')
        ");
    }
}

// ✅ Redirect back to add_fields.php
header("Location: add_fields.php?form_id=$form_id&success=1");
exit;
