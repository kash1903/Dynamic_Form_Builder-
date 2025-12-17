<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="text-center mb-4">Create New Form</h3>

                    <!-- LOGIC NOT TOUCHED -->
                    <form action="save_form.php" method="post">
                        <div class="mb-3">
                            <label class="form-label">Form Name</label>
                            <input 
                                type="text" 
                                name="form_name" 
                                class="form-control"
                                placeholder="Enter form name"
                                required
                            >
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Create Form
                            </button>
                        </div>
                    </form>
                    <!-- LOGIC NOT TOUCHED -->

                    <div class="text-center mt-3">
                        <a href="dashboard.php" class="text-decoration-none">
                            ← Back to Dashboard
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
