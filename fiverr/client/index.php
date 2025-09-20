<?php
require_once 'classloader.php';
session_start();

// Initialize objects
$proposalObj = new Proposal();
$offerObj = new Offer();
$categoryObj = new Category();
$subcategoryObj = new Subcategory();

// Redirect if user is not logged in
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Fetch all proposals
$proposals = $proposalObj->getProposals();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

<title>Client Dashboard</title>
<style>
    body { font-family: Arial, sans-serif; }
    .offer { cursor: pointer; }
</style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container-fluid my-4">
    <div class="display-4 text-center mb-4">
        Hello, <span class="text-success"><?= htmlspecialchars($_SESSION['username']); ?></span>!
        Double-click your offers to edit them.
    </div>

    <!-- Flash messages -->
    <?php if (!empty($_SESSION['message']) && isset($_SESSION['status'])): ?>
        <div class="text-center mb-4">
            <h4 style="color: <?= $_SESSION['status'] === '200' ? 'green' : 'red'; ?>;">
                <?= htmlspecialchars($_SESSION['message']); ?>
            </h4>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['status']); ?>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-12">
            <?php foreach ($proposals as $proposal): 
                $offers = $offerObj->getOffersByProposalID($proposal['proposal_id']);
                $hasUserOffered = false;
                foreach ($offers as $offer) {
                    if ($offer['user_id'] === $_SESSION['user_id']) {
                        $hasUserOffered = true;
                        break;
                    }
                }

                // Get category & subcategory
                $categoryName = $subcategoryName = 'N/A';
                if (!empty($proposal['category_id'])) {
                    $category = $categoryObj->getCategory($proposal['category_id']);
                    if ($category) $categoryName = $category['category_name'];
                }
                if (!empty($proposal['subcategory_id'])) {
                    $subcategory = $subcategoryObj->getSubcategoryById($proposal['subcategory_id']);
                    if ($subcategory) $subcategoryName = $subcategory['subcategory_name'];
                }
            ?>
                <div class="card shadow mt-4 mb-4">
                    <div class="card-body">
                        <div class="row">
                            <!-- Proposal info -->
                            <div class="col-md-6">
                                <h2>
                                    <a href="other_profile_view.php?user_id=<?= $proposal['user_id']; ?>">
                                        <?= htmlspecialchars($proposal['username']); ?>
                                    </a>
                                </h2>
                                <img src="<?= '../images/' . htmlspecialchars($proposal['image']); ?>" class="img-fluid" alt="">
                                <p class="mt-3 mb-3"><?= htmlspecialchars($proposal['description']); ?></p>
                                <h5>Price: <?= number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</h5>
                                <p>
                                    <strong>Category:</strong> <?= htmlspecialchars($categoryName); ?> |
                                    <strong>Subcategory:</strong> <?= htmlspecialchars($subcategoryName); ?>
                                </p>
                            </div>

                            <!-- Offers -->
                            <div class="col-md-6">
                                <div class="card" style="height: 600px;">
                                    <div class="card-header"><h4>All Offers</h4></div>
                                    <div class="card-body overflow-auto">
                                        <?php foreach ($offers as $offer): ?>
                                            <div class="offer mb-3">
                                                <h5>
                                                    <?= htmlspecialchars($offer['username']); ?>
                                                    <span class="text-primary">(<?= htmlspecialchars($offer['contact_number']); ?>)</span>
                                                </h5>
                                                <small><i><?= $offer['offer_date_added']; ?></i></small>
                                                <p><?= htmlspecialchars($offer['description']); ?></p>

                                                <?php if ($offer['user_id'] === $_SESSION['user_id']): ?>
                                                    <!-- Delete offer -->
                                                    <form action="core/handleForms.php" method="POST" class="mb-2">
                                                        <input type="hidden" name="offer_id" value="<?= $offer['offer_id']; ?>">
                                                        <input type="submit" class="btn btn-danger btn-sm" name="deleteOfferBtn" value="Delete">
                                                    </form>

                                                    <!-- Edit offer -->
                                                    <form action="core/handleForms.php" method="POST" class="updateOfferForm d-none">
                                                        <div class="form-group">
                                                            <label>Description</label>
                                                            <input type="text" class="form-control" name="description" value="<?= htmlspecialchars($offer['description']); ?>">
                                                            <input type="hidden" name="offer_id" value="<?= $offer['offer_id']; ?>">
                                                            <input type="submit" class="btn btn-primary btn-sm mt-2" name="updateOfferBtn" value="Update">
                                                        </div>
                                                    </form>
                                                <?php endif; ?>
                                                <hr>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- Submit new offer -->
                                    <div class="card-footer">
                                        <?php if ($hasUserOffered): ?>
                                            <div class="alert alert-warning mb-0">
                                                You have already submitted an offer for this proposal.
                                            </div>
                                        <?php else: ?>
                                            <form action="core/handleForms.php" method="POST">
                                                <div class="form-group mb-0">
                                                    <label>Description</label>
                                                    <input type="text" class="form-control" name="description" required>
                                                    <input type="hidden" name="proposal_id" value="<?= $proposal['proposal_id']; ?>">
                                                    <input type="submit" class="btn btn-primary float-right mt-2" name="insertOfferBtn" value="Submit Offer">
                                                </div>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.offer').on('dblclick', function() {
        $(this).find('.updateOfferForm').toggleClass('d-none').find('input[type=text]').focus();
    });
});
</script>

</body>
</html>
