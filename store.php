<?php
require_once('functions.php');

// createData($_POST);
// var_dump($_POST);
// exit;
// →array(1) { ["content"]=> string(12) "雨でした" }
savePostedData($_POST);

header('Location: ./index.php');
