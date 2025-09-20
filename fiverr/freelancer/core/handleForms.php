<?php
require_once '../classloader.php';
session_start();

/* ---------------- Register User ---------------- */
if (isset($_POST['insertNewUserBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $contact_number = htmlspecialchars(trim($_POST['contact_number']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password === $confirm_password) {
            if (!$userObj->usernameExists($username)) {
                if ($userObj->registerUser($username, $email, $password, $contact_number, 'freelancer')) {
                    header("Location: ../login.php");
                    exit();
                } else {
                    $_SESSION['message'] = "An error occurred with the query!";
                    $_SESSION['status'] = '400';
                }
            } else {
                $_SESSION['message'] = "The username '{$username}' is already taken.";
                $_SESSION['status'] = '400';
            }
        } else {
            $_SESSION['message'] = "Passwords do not match.";
            $_SESSION['status'] = '400';
        }
    } else {
        $_SESSION['message'] = "Please fill in all required fields.";
        $_SESSION['status'] = '400';
    }

    header("Location: ../register.php");
    exit();
}

/* ---------------- Login User ---------------- */
if (isset($_POST['loginUserBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $user = $userObj->loginUser($email, $password); // return user array if success
        if ($user) {
            // Role-based redirect
            if ($user['role'] === 'freelancer') {
                header("Location: ../index.php"); // freelancer dashboard
                exit();
            } elseif ($user['role'] === 'client') {
                header("Location: ../client/index.php"); // redirect client users away
                exit();
            } else {
                header("Location: ../index.php"); // fallback
                exit();
            }
        } else {
            $_SESSION['message'] = "Invalid email or password.";
            $_SESSION['status'] = '400';
        }
    } else {
        $_SESSION['message'] = "Please fill in all required fields.";
        $_SESSION['status'] = '400';
    }

    header("Location: ../login.php");
    exit();
}

/* ---------------- Logout ---------------- */
if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    header("Location: ../index.php");
    exit();
}

/* ---------------- Update Profile ---------------- */
if (isset($_POST['updateUserBtn'])) {
    $contact_number = htmlspecialchars(trim($_POST['contact_number']));
    $bio_description = htmlspecialchars(trim($_POST['bio_description']));

    if ($userObj->updateUser($contact_number, $bio_description, $_SESSION['user_id'])) {
        $_SESSION['message'] = "Profile updated successfully!";
        $_SESSION['status'] = '200';
    } else {
        $_SESSION['message'] = "Failed to update profile.";
        $_SESSION['status'] = '400';
    }

    header("Location: ../profile.php");
    exit();
}

/* ---------------- Insert Proposal ---------------- */
if (isset($_POST['insertNewProposalBtn'])) {
    $user_id = $_SESSION['user_id'];
    $description = htmlspecialchars($_POST['description']);
    $min_price = htmlspecialchars($_POST['min_price']);
    $max_price = htmlspecialchars($_POST['max_price']);
    $category_id = (int) $_POST['category_id'];

    $fileName = $_FILES['image']['name'];
    $tempFileName = $_FILES['image']['tmp_name'];
    $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
    $uniqueID = sha1(md5(rand(1, 9999999)));
    $imageName = $uniqueID . "." . $fileExtension;
    $folder = "../../images/" . $imageName;

    if (move_uploaded_file($tempFileName, $folder)) {
        if ($proposalObj->createProposal($user_id, $description, $imageName, $min_price, $max_price, $category_id)) {
            http_response_code(200);
            exit;
        } else {
            http_response_code(400);
            exit;
        }
    }
}

/* ---------------- Update Proposal ---------------- */
if (isset($_POST['updateProposalBtn'])) {
    $proposal_id = $_POST['proposal_id'];
    $description = htmlspecialchars($_POST['description']);
    $min_price = $_POST['min_price'];
    $max_price = $_POST['max_price'];
    $category_id = (int) $_POST['category_id'];

    if ($proposalObj->updateProposal($description, $min_price, $max_price, $proposal_id, "", $category_id)) {
        $_SESSION['status'] = "200";
        $_SESSION['message'] = "Proposal updated successfully!";
        header("Location: ../your_proposals.php");
        exit;
    }
}

/* ---------------- Delete Proposal ---------------- */
if (isset($_POST['deleteProposalBtn'])) {
    $proposal_id = $_POST['proposal_id'];
    $image = $_POST['image'];

    if ($proposalObj->deleteProposal($proposal_id)) {
        @unlink("../../images/" . $image);
        $_SESSION['status'] = "200";
        $_SESSION['message'] = "Proposal deleted successfully!";
        header("Location: ../your_proposals.php");
        exit;
    }
}

/* ---------------- Fetch Proposals (AJAX) ---------------- */
if (isset($_POST['fetchProposals'])) {
    $proposals = $proposalObj->getProposals();
    if (!empty($proposals)) {
        foreach ($proposals as $proposal) {
            ?>
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5>
                        <a href="other_profile_view.php?user_id=<?= $proposal['user_id']; ?>">
                            <?= htmlspecialchars($proposal['username']); ?>
                        </a>
                    </h5>
                    <p class="text-muted mb-1">
                        <strong>Category:</strong> <?= htmlspecialchars($proposal['category_name'] ?? 'Uncategorized'); ?>
                    </p>
                    <img src="<?= '../images/' . htmlspecialchars($proposal['image']); ?>" class="proposal-img mb-3" />
                    <p class="text-muted"><small><?= htmlspecialchars($proposal['proposals_date_added']); ?></small></p>
                    <p><?= nl2br(htmlspecialchars($proposal['description'])); ?></p>
                    <h6 class="text-primary">
                        <?= number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP
                    </h6>
                    <div class="text-right">
                        <a href="#" class="btn btn-sm btn-outline-info">Check out services</a>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<p class="text-muted">No proposals found.</p>';
    }
    exit;
}
