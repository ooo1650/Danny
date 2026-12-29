<?php
// This file stays the same for every question
require "config.php";

// connect (the database name is the same as your username)
$pdo = new PDO("mysql:host=localhost;dbname=$username", $username, $password);

// show an error if something goes wrong
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
