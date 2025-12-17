<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Field</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4 text-center">Add Field to Form</h3>
                     
                    <?php if (isset($_GET['success']) && $_GET['success'] == 1) { ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Field added successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php } ?>

                    <form method="post" action="save_fields.php">
                        <input type="hidden" name="form_id" value="<?= $_GET['form_id'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Field Label</label>
                            <input type="text" name="label" class="form-control" placeholder="Enter field label" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Field Type</label>
                            <select name="type" class="form-select" required>
                                <option value="text">Text</option>
                                <option value="textarea">Textarea</option>
                                <option value="dropdown">Dropdown</option>
                                <option value="radio">Radio</option>
                            </select>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="required" value="1" id="required">
                            <label class="form-check-label" for="required">
                                Required Field
                            </label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Options <small class="text-muted">(comma separated, for dropdown/radio)</small>
                            </label>
                            <input type="text" name="options" class="form-control" placeholder="Option 1, Option 2, Option 3">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Add Field
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <a href="javascript:history.back()" class="text-decoration-none">
                            ← Back
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
