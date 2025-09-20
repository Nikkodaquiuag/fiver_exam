<?php
require_once 'classloader.php';

// Redirects
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}
if ($userObj->isAdmin()) {
    header("Location: ../client/index.php");
    exit;
}

// Fetch categories
$categories = $categoryObj->getCategories();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Freelancer Panel</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body { font-family: Arial, sans-serif; }
    .proposal-img { max-width: 100%; height: auto; border-radius: 6px; }
  </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container-fluid mt-4">
    <h2 class="display-4 text-center">
        Welcome, <span class="text-success"><?= htmlspecialchars($_SESSION['username']); ?></span>!
    </h2>
    <p class="text-center">Add your proposal below or browse others.</p>

    <div class="row">
        <!-- Add Proposal Form -->
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div id="alertBox"></div>

                    <h4 class="mb-4">Add Proposal</h4>
                    <form id="proposalForm" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" name="description" required>
                        </div>

                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['category_id']; ?>"><?= htmlspecialchars($cat['category_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Minimum Price</label>
                            <input type="number" class="form-control" name="min_price" required>
                        </div>
                        <div class="form-group">
                            <label>Maximum Price</label>
                            <input type="number" class="form-control" name="max_price" required>
                        </div>
                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" class="form-control-file" name="image" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Proposal</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Display Proposals -->
        <div class="col-md-7">
            <div id="proposalsContainer"></div>
        </div>
    </div>
</div>

<!-- jQuery & Bootstrap -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    // Fetch all proposals initially
    fetchProposals();

    function fetchProposals() {
        $.post('core/handleForms.php', { fetchProposals: true }, function(data) {
            $('#proposalsContainer').html(data);
        });
    }

    // Submit new proposal via AJAX
    $('#proposalForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        formData.append('insertNewProposalBtn', true);

        $.ajax({
            url: 'core/handleForms.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function() {
                $('#alertBox').html('<div class="alert alert-success">Proposal submitted successfully!</div>');
                $('#proposalForm')[0].reset();
                fetchProposals();
            },
            error: function() {
                $('#alertBox').html('<div class="alert alert-danger">Error submitting proposal.</div>');
            }
        });
    });
});
</script>
</body>
</html>
