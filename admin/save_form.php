<?php
include "../config/db.php";
include "../config/auth_check.php";

$form_name = $_POST['form_name'];
$conn->query("INSERT INTO forms (form_name) VALUES ('$form_name')");

$form_id = $conn->insert_id;
header("Location: add_fields.php?form_id=$form_id");
