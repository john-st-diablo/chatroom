<?php
 
try {
    session_start();
    require_once "dbh.inc.php";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $chat = $_POST["texts"];
        $namin = $_SESSION["usernames"];

        $query = "INSERT INTO chat (texts, name) VALUES (?, ?)";
       
        $send = $pdo -> prepare($query);
        $send->execute([$chat, $namin]);

        header("Location: ../index.php");


    }
    header("Location: ../index.php");

} catch (\Throwable $th) {
    //throw $th;
}