<?php

session_start();

try{
    
    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $roomName = filter_input(INPUT_POST, "room_name", FILTER_SANITIZE_SPECIAL_CHARS);
        //createChat(addToChatList($roomName), $roomName);

        addToChatList($roomName);
        
    }
} 

catch (PDOException $e){
            echo "Wowza:   " . $e->getMessage();
}


// separate userIDs 
function createChat ($roomid, $roomName) {
    require_once "../includes/dbh.inc.php";


    // create the actual chat
    $query = "CREATE TABLE ?" . "?users ( userid TEXT, role TEXT, dateadded DATE );";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$roomid], [$roomName]);

    // insert chat creater's userID into {room #}users
    $addition = "INSERT INTO ?" . "?users (userid) VALUES (" . $_SESSION["userID"]. ");";

    $query2 = "CREATE TABLE ?" . "? ( chat TEXT, user TEXT, time DATE);";
    $stmt = $pdo->prepare($query2);
    $stmt->execute([$roomid], [$roomName]);

    



}


// this is where we'll have the long concatenated string of userIDs as one entry
function addToChatList($roomName){
    require_once "../includes/dbh.inc.php";
    $addition = "INSERT INTO chatrooms (roomname, userids) VALUES (?, " . $_SESSION["userID"]. ");";
    $stmt = $pdo->prepare($addition);
    $stmt->execute([$roomName]);

    $query = "SELECT MAX(roomid) FROM chatrooms WHERE roomname =" . $roomName . ";";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
    {
        createChat($row["roomid"], $roomName); 
    }


}





