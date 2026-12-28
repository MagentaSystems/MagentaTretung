<?php
// MagentaTretung INDEX-PHP
// MagentaTretung BSD 2-Clause & CC-BY 4.0 International
// In Development

// REQUIRED shit
require_once __DIR__ . "/../functions/setenv.php";

// Setup yes or no?
if (is_file(__DIR__ . "/setup.php")) {
    header("Location: setup.php");
    exit;
}

// I think we might need the database
require __DIR__ . "/../dpo/database.php";
?>
