<?php
include "../config/db.php";

if (!isset($_GET['form_id']) || !is_numeric($_GET['form_id'])) {
    die("Invalid form ID.");
}
$form_id = (int)$_GET['form_id'];

// Fetch fields for the form
$fields = $conn->query("SELECT * FROM form_fields WHERE form_id=$form_id ORDER BY sort_order");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fill Form</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Fill Form</h2>

    <form method="post" action="submit_form.php">
        <input type="hidden" name="form_id" value="<?= $form_id ?>">

       <?php while ($f = $fields->fetch_assoc()) { ?>
    <div class="mb-3">
        <label class="form-label"><?= htmlspecialchars($f['label']) ?></label>

        <?php if ($f['type'] == 'text') { ?>

            <input type="text"
                   name="fields[<?= $f['id'] ?>]"
                   class="form-control"
                   <?= $f['required'] ? 'required' : '' ?>>

        <?php } elseif ($f['type'] == 'textarea') { ?>

            <textarea
                name="fields[<?= $f['id'] ?>]"
                class="form-control"
                rows="4"
                <?= $f['required'] ? 'required' : '' ?>></textarea>

        <?php } elseif ($f['type'] == 'dropdown') {
            $opts = $conn->query("SELECT * FROM field_options WHERE field_id=".$f['id']);
        ?>

            <select name="fields[<?= $f['id'] ?>]"
                    class="form-select"
                    <?= $f['required'] ? 'required' : '' ?>>
                <option value="">-- Select --</option>
                <?php while ($o = $opts->fetch_assoc()) { ?>
                    <option value="<?= htmlspecialchars($o['option_text']) ?>">
                        <?= htmlspecialchars($o['option_text']) ?>
                    </option>
                <?php } ?>
            </select>

        <?php } elseif ($f['type'] == 'radio') {
            $opts = $conn->query("SELECT * FROM field_options WHERE field_id=".$f['id']);
        ?>

            <?php while ($o = $opts->fetch_assoc()) { ?>
                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="fields[<?= $f['id'] ?>]"
                           value="<?= htmlspecialchars($o['option_text']) ?>"
                           <?= $f['required'] ? 'required' : '' ?>>

                    <label class="form-check-label">
                        <?= htmlspecialchars($o['option_text']) ?>
                    </label>
                </div>
            <?php } ?>

        <?php } ?>
    </div>
<?php } ?>


        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
