<?php

$usersname = '';
$userid = '';
function getuser ($username) {
    try {
        require_once "../includes/dbh.inc.php";
        require_once "acct.php";

    } 
    catch (Exception $e) {
        echo "hey buddy: " . $e->getMessage();
    }

    return $username;
}