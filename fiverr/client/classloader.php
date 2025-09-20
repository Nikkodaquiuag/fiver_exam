<?php
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Proposal.php';
require_once __DIR__ . '/classes/Offer.php';
require_once __DIR__ . '/classes/Category.php';   // ← add this
require_once __DIR__ . '/classes/Subcategory.php'; // if you use it

// Initialize objects
$userObj = new User();
$proposalObj = new Proposal();
$offerObj = new Offer();
$categoryObj = new Category();       // ← add this
$subcategoryObj = new Subcategory(); // if you use it
