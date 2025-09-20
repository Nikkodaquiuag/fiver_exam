<?php
require_once '../classloader.php';
session_start();

/* ---------------- Helper: Redirect with message ---------------- */
function redirectWithMessage(string $location, string $message, string $status = '400') {
    $_SESSION['message'] = $message;
    $_SESSION['status']  = $status;
    header("Location: $location");
    exit;
}

/* ---------------- Register New User ---------------- */
if (isset($_POST['insertNewUserBtn'])) {
    $username         = htmlspecialchars(trim($_POST['username']));
    $email            = htmlspecialchars(trim($_POST['email']));
    $contact_number   = htmlspecialchars(trim($_POST['contact_number']));
    $password         = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        redirectWithMessage('../register.php', 'All fields are required.');
    }

    if ($password !== $confirm_password) {
        redirectWithMessage('../register.php', 'Passwords do not match.');
    }

    if ($userObj->usernameExists($username)) {
        redirectWithMessage('../register.php', "Username '$username' is already taken.");
    }

    if ($userObj->registerUser($username, $email, $password, $contact_number, 'client')) {
        redirectWithMessage('../login.php', 'Registration successful! Please login.', '200');
    } else {
        redirectWithMessage('../register.php', 'An error occurred. Please try again.');
    }
}

/* ---------------- Login User ---------------- */
if (isset($_POST['loginUserBtn'])) {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        redirectWithMessage('../login.php', 'All fields are required.');
    }

    $user = $userObj->loginUserReturn($email, $password);

    if (!$user) {
        redirectWithMessage('../login.php', 'Invalid email or password.');
    }

    // Ensure client login always goes to client index
    if ($user['role'] === 'client') {
        header("Location: ../index.php"); // client dashboard
        exit;
    } else {
        redirectWithMessage('../login.php', 'You are not a client account.');
    }
}

/* ---------------- Logout User ---------------- */
if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    header("Location: ../login.php");
    exit;
}

/* ---------------- Update User Profile ---------------- */
if (isset($_POST['updateUserBtn'])) {
    $contact_number  = htmlspecialchars(trim($_POST['contact_number']));
    $bio_description = htmlspecialchars(trim($_POST['bio_description']));

    if ($userObj->updateUser($contact_number, $bio_description, $_SESSION['user_id'])) {
        redirectWithMessage('../profile.php', 'Profile updated successfully!', '200');
    } else {
        redirectWithMessage('../profile.php', 'Failed to update profile.');
    }
}

/* ---------------- Insert Offer ---------------- */
if (isset($_POST['insertOfferBtn'])) {
    $user_id     = $_SESSION['user_id'];
    $proposal_id = $_POST['proposal_id'];
    $description = htmlspecialchars(trim($_POST['description']));

    if ($offerObj->hasUserOfferedForProposal($user_id, $proposal_id)) {
        redirectWithMessage('../index.php', 'You have already submitted an offer for this proposal!');
    }

    if ($offerObj->createOffer($user_id, $description, $proposal_id)) {
        redirectWithMessage('../index.php', 'Offer submitted successfully!', '200');
    } else {
        redirectWithMessage('../index.php', 'Failed to submit offer. Try again.');
    }
}

/* ---------------- Update Offer ---------------- */
if (isset($_POST['updateOfferBtn'])) {
    $offer_id    = $_POST['offer_id'];
    $description = htmlspecialchars(trim($_POST['description']));

    if ($offerObj->updateOffer($description, $offer_id)) {
        redirectWithMessage('../index.php', 'Offer updated successfully!', '200');
    } else {
        redirectWithMessage('../index.php', 'Failed to update offer.');
    }
}

/* ---------------- Delete Offer ---------------- */
if (isset($_POST['deleteOfferBtn'])) {
    $offer_id = $_POST['offer_id'];

    if ($offerObj->deleteOffer($offer_id)) {
        redirectWithMessage('../index.php', 'Offer deleted successfully!', '200');
    } else {
        redirectWithMessage('../index.php', 'Failed to delete offer.');
    }
}
?>
