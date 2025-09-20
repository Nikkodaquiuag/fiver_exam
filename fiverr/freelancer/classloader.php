<?php
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Proposal.php';
require_once __DIR__ . '/classes/Offer.php';
require_once __DIR__ . '/classes/Category.php';     
require_once __DIR__ . '/classes/Subcategory.php'; 

// Initialize objects
$userObj = new User();
$proposalObj = new Proposal();
$offerObj = new Offer();
$categoryObj = new Category();       
$subcategoryObj = new Subcategory(); 
