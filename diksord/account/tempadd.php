<?php
session_start();





if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    require_once "../includes/dbh.inc.php";
    $friendid = $_POST["friendid"];
    echo $friendid;

    $oldflist = "SELECT friends FROM users WHERE id = " . $_SESSION["userID"] . ";"; 
    $getlist = $pdo->prepare($oldflist);
    $getlist->execute();
    
    while($friends = $getlist->fetch(PDO::FETCH_ASSOC))
    {
        if (strlen($friends["friends"]) < 1)
        {
            echo "noooo";
            addToFList($friendid, $pdo);
        }

        else 
        {
            $updatedflist = $friends["friends"] . $_SESSION["separator"] . $friendid;
            addToFList($updatedflist, $pdo);
        }
    }

    



    /*if ()
    

    header("Locatin: ../index.php");*/
}


function addToFList($newList, $pdo)
    {
        //require_once "../includes/dbh.inc.php";
        $queery = "UPDATE users SET friends = ? WHERE id = ". $_SESSION["userID"] . ";";
        $stmt = $pdo->prepare($queery);
        $stmt->execute([$newList]);
    }